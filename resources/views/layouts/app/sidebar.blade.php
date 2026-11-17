<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-fondo text-texto">
        <flux:sidebar sticky collapsible="mobile" class="border-e-4 border-primario bg-white">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group heading="Principal" class="grid">
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>

                @if (auth()->user()->rol == 'administrador')
                    <flux:sidebar.group heading="Administración" class="grid">
                        <flux:sidebar.item icon="building-office" :href="route('admin.organizaciones.index')" :current="request()->routeIs('admin.organizaciones.*')" wire:navigate>
                            Organizaciones
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="users" :href="route('admin.coordinadores.index')" :current="request()->routeIs('admin.coordinadores.*')" wire:navigate>
                            Coordinadores
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="user-group" :href="route('admin.voluntarios.index')" :current="request()->routeIs('admin.voluntarios.*')" wire:navigate>
                            Voluntarios
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="wrench-screwdriver" :href="route('admin.habilidades.index')" :current="request()->routeIs('admin.habilidades.*')" wire:navigate>
                            Habilidades
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="heart" :href="route('admin.intereses.index')" :current="request()->routeIs('admin.intereses.*')" wire:navigate>
                            Intereses
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endif

                @if (auth()->user()->rol == 'coordinador')
                    <flux:sidebar.group heading="Coordinación" class="grid">
                        <flux:sidebar.item icon="megaphone" :href="route('coordinador.convocatorias.index')" :current="request()->routeIs('coordinador.convocatorias.*')" wire:navigate>
                            Convocatorias
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="clipboard-document-list" :href="route('coordinador.postulaciones.index')" :current="request()->routeIs('coordinador.postulaciones.*')" wire:navigate>
                            Postulaciones
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="check-circle" :href="route('coordinador.asistencias.index')" :current="request()->routeIs('coordinador.asistencias.*')" wire:navigate>
                            Asistencia
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endif

                @if (auth()->user()->rol == 'voluntario')
                    <flux:sidebar.group heading="Voluntariado" class="grid">
                        <flux:sidebar.item icon="user-circle" :href="route('voluntario.perfil.edit')" :current="request()->routeIs('voluntario.perfil.*')" wire:navigate>
                            Mi perfil
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="magnifying-glass" :href="route('voluntario.convocatorias.index')" :current="request()->routeIs('voluntario.convocatorias.*')" wire:navigate>
                            Convocatorias
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="inbox-stack" :href="route('voluntario.postulaciones.index')" :current="request()->routeIs('voluntario.postulaciones.*')" wire:navigate>
                            Mis postulaciones
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="document-check" :href="route('voluntario.constancias.index')" :current="request()->routeIs('voluntario.constancias.*')" wire:navigate>
                            Mis constancias
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endif
            </flux:sidebar.nav>

            <flux:spacer />

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
