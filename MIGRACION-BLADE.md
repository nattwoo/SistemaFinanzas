# Migración de Inertia + React a Blade

Las pantallas ahora son vistas Blade (`resources/views`) y los controladores devuelven `view(...)`.
La interactividad (gotas de cristal, interruptores, onda del tema, filtros en vivo, ventanas) usa Alpine.js
(`resources/js/app.js`) y animaciones CSS (`resources/css/app.css`). Las gráficas son SVG generado en Blade.

## Cómo aplicarlo en `C:\laragon\www\AppWebFinanzas`

1. Haz un respaldo (o un commit) del proyecto actual.
2. Borra lo que ya no se usa:
   - `resources/js/` completo (se reemplaza por `resources/js/app.js`)
   - `resources/views/app.blade.php`
   - `app/Http/Middleware/HandleInertiaRequests.php`
   - `tsconfig.json` y `components.json`
3. Copia encima el contenido de este zip.
4. En la terminal del proyecto:

   ```
   composer install
   npm install
   npm run build      (o: npm run dev mientras desarrollas)
   php artisan view:clear
   php artisan test
   ```

`composer install` ya no instala `inertiajs/inertia-laravel` ni `tightenco/ziggy`, y registra `app/helpers.php`
(formato de dinero y fechas en español para las vistas).

## Dónde quedó cada cosa

| Antes (React)                               | Ahora (Blade)                                              |
|---------------------------------------------|------------------------------------------------------------|
| `layouts/glass-layout.tsx`                  | `views/layouts/glass.blade.php` + `partials/nav.blade.php` |
| `components/finanzas/liquid-glass.tsx`      | `components/liquid-filters`, `liquid-segmented`, `liquid-toggle` |
| `components/finanzas/liquid-nav.tsx`        | `components/liquid-nav.blade.php`                          |
| `components/finanzas/theme-toggle.tsx`      | `components/theme-toggle.blade.php`                        |
| `stats-card`, `month-selector`, `goal-cover`, `progress-ring` | `components/*.blade.php` (mismo nombre)  |
| `donut-chart`, `monthly-bars`, `pie-chart`, `line-chart` | `components/charts/*.blade.php`               |
| `transaction-form.tsx`, `goal-form.tsx`     | `transactions/_form.blade.php`, `goals/_form.blade.php`    |
| `lib/format.ts`, `lib/budget.ts`            | `app/helpers.php`                                          |
| `lucide-react`                              | `<x-icon name="..." />` (trazos en `resources/icons/lucide.php`) |

## Cambios de comportamiento a tener en cuenta

- Cada navegación es una carga de página completa. La burbuja del menú recuerda su posición en
  `sessionStorage` y viaja desde ahí, igual que antes.
- Los filtros de Transacciones siguen sin recargar: Alpine pide la página filtrada y solo reemplaza
  el resumen y la lista.
- Errores de formularios con nombre propio: `createBudget` y `updateBudget` (presupuestos) y
  `userDeletion` (eliminar cuenta), para que no se mezclen entre formularios de la misma pantalla.
- Al eliminar un movimiento se regresa a la misma página y filtros (`back()`).
- Configuración y las pantallas de acceso (login, registro, etc.) ahora usan el mismo estilo glass y están en español.
- Al subir la foto de una meta ya no se muestra el porcentaje de subida; el botón dice «Guardando…».
