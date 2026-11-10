<?php

namespace App\Http\Controllers\Voluntario;
use App\Http\Controllers\Controller;
use App\Models\Convocatoria;
use App\Models\Postulacion;
use App\Models\Voluntario;
use Illuminate\Http\Request;

class PostulacionController extends Controller
{
    public function index()
    {
        $postulaciones = [
            ['id'=> 1,'convocatoria'=> 'Campaña de donación de sangre', 'organizacion'=> 'Cruz Roja Huánuco', 'fecha' => '2026-11-02', 'estado' => 'pendiente'],
            ['id'=> 2,'convocatoria' => 'Reforzamiento escolar', 'organizacion'=> 'ONG Manos Unidas', 'fecha' => '2026-10-28','estado' => 'aprobada'],
            ['id'=> 3,'convocatoria'=> 'Siembra de árboles', 'organizacion' => 'Fundación Amazonía Verde', 'fecha' => '2026-10-20', 'estado' => 'rechazada'],
        ];
        return view('voluntario.postulaciones.index', compact('postulaciones'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'convocatoria_id' => 'required|exists:convocatorias,id',
        ], [
            'convocatoria_id.required' => 'Debes elegir una convocatoria.',
            'convocatoria_id.exists' => 'La convocatoria elegida no existe.',
        ]);

        $voluntario = Voluntario::firstOrCreate(['user_id' => $request->user()->id]);
        $convocatoria = Convocatoria::find($request->convocatoria_id);

        // no se puede postular si no esta publicada o si ya paso el plazo
        if ($convocatoria->estado != 'publicada' || $convocatoria->plazo_postulacion < today()) {
            return back()->withErrors(['convocatoria_id' => 'Esta convocatoria ya no recibe postulantes.']);
        }

        $yaPostulo = Postulacion::where('voluntario_id', $voluntario->id)
            ->where('convocatoria_id', $convocatoria->id)
            ->exists();

        if ($yaPostulo) {
            return back()->withErrors(['convocatoria_id' => 'Ya postulaste a esta convocatoria.']);
        }
        Postulacion::create([
            'voluntario_id' => $voluntario->id,
            'convocatoria_id' => $convocatoria->id,
            'estado' => 'pendiente',
            'fecha_postulacion' => now(),
        ]);
        return redirect()->route('voluntario.convocatorias.index')
            ->with('ok', 'Postulaste correctamente a: '.$convocatoria->actividad);
    }
}