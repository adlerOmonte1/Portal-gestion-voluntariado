# Branding - Paleta de colores

En este hito solo se definen los colores del sistema. Elegimos el verde porque se asocia con la ayuda y la solidaridad. El azul da seriedad a los textos y a las tablas, y el ámbar se usa para resaltar.

## Paleta

| Tipo | Color | HEX | Dónde se usa |
| --- | --- | --- | --- |
| Primario | Verde | `#2E7D32` | Botones, opción activa del menú, logo, borde del menú |
| Secundario | Azul marino | `#1E3A5F` | Títulos, encabezado de tablas, enlaces, pie de página |
| Acento | Ámbar | `#F59E0B` | Línea debajo del encabezado de cada página |
| Fondo | Gris verdoso claro | `#F5F7F5` | Fondo general de las páginas |
| Texto | Gris oscuro | `#1F2937` | Texto general |

Colores de apoyo:

| Nombre | HEX | Uso |
| --- | --- | --- |
| Primario oscuro | `#1B5E20` | Botones al pasar el mouse, texto de mensajes de éxito |
| Primario claro | `#E8F5E9` | Fondo de mensajes de éxito |
| Peligro | `#C62828` | Errores de validación, botón Rechazar, enlaces Desactivar y Cancelar |

## Cómo se aplica

Los colores están definidos una sola vez como variables en `resources/css/app.css`, dentro de `@theme` (Tailwind 4):

```css
--color-primario: #2E7D32;
--color-secundario: #1E3A5F;
--color-acento: #F59E0B;
--color-fondo: #F5F7F5;
--color-texto: #1F2937;
```

Con esto Tailwind genera clases como `bg-primario` o `text-secundario`. En las vistas no se escriben códigos HEX. Se usan las clases del mismo archivo: `btn`, `btn-verde`, `btn-rojo`, `enlace`, `enlace-rojo`, `tabla`, `campo`, `error` y `alerta-ok`.

Las variables `--color-accent` de Flux apuntan al color primario. Así, los botones del login, del registro y de la configuración, y la opción activa del menú, también salen en verde.

El sistema se muestra solo en modo claro, para que la paleta se vea igual en todas las pantallas.

## Contraste

Lo revisamos con la fórmula de contraste de WCAG. El mínimo para texto normal es 4.5:1.

| Texto | Fondo | Contraste | Resultado |
| --- | --- | --- | --- |
| Blanco `#FFFFFF` | Primario `#2E7D32` | 5.13:1 | Cumple |
| Blanco `#FFFFFF` | Secundario `#1E3A5F` | 11.50:1 | Cumple |
| Blanco `#FFFFFF` | Peligro `#C62828` | 5.62:1 | Cumple |
| Texto `#1F2937` | Fondo `#F5F7F5` | 13.63:1 | Cumple |
| Secundario `#1E3A5F` | Blanco `#FFFFFF` | 11.50:1 | Cumple |
| Primario `#2E7D32` | Fondo `#F5F7F5` | 4.76:1 | Cumple |
| Primario oscuro `#1B5E20` | Primario claro `#E8F5E9` | 7.00:1 | Cumple |
| Peligro `#C62828` | Blanco `#FFFFFF` | 5.62:1 | Cumple |

El ámbar solo se usa como línea decorativa, nunca como fondo de texto.
