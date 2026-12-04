<?php

/*
|--------------------------------------------------------------------------
| Helpers de formato para las vistas Blade
|--------------------------------------------------------------------------
| Sustituyen a resources/js/lib/format.ts y lib/budget.ts del frontend en React.
| Se cargan con "autoload.files" en composer.json.
*/

use Illuminate\Support\Carbon;

if (! function_exists('money')) {
    /** 1234.5 → "$1,234.50" (pesos mexicanos). */
    function money(float|int|string|null $amount): string
    {
        $amount = (float) $amount;

        return ($amount < 0 ? '-' : '').'$'.number_format(abs($amount), 2);
    }
}

if (! function_exists('fin_months')) {
    /** Nombres de los meses en español (largos o abreviados). */
    function fin_months(bool $short = false): array
    {
        return $short
            ? [1 => 'ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic']
            : [1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    }
}

if (! function_exists('format_datetime')) {
    /** "27 nov 2026, 2:23 p.m." */
    function format_datetime(Carbon|string $date): string
    {
        $d = $date instanceof Carbon ? $date : Carbon::parse($date);
        $d = $d->copy()->setTimezone(config('app.timezone'));

        return $d->day.' '.fin_months(true)[$d->month].' '.$d->year.', '.$d->format('g:i').' '.($d->hour < 12 ? 'a.m.' : 'p.m.');
    }
}

if (! function_exists('format_day')) {
    /** "2027-03-15" → "15 mar 2027" */
    function format_day(Carbon|string $date): string
    {
        $d = $date instanceof Carbon ? $date : Carbon::parse($date);

        return $d->day.' '.fin_months(true)[$d->month].' '.$d->year;
    }
}

if (! function_exists('month_long')) {
    /** "2026-11" → "Noviembre 2026" */
    function month_long(string $ym): string
    {
        [$y, $m] = array_map('intval', explode('-', $ym));

        return ucfirst(fin_months()[$m]).' '.$y;
    }
}

if (! function_exists('month_short')) {
    /** "2026-11" → "Nov" */
    function month_short(string $ym): string
    {
        $m = (int) explode('-', $ym)[1];

        return ucfirst(fin_months(true)[$m]);
    }
}

if (! function_exists('days_left_label')) {
    /** Texto amigable para los días que faltan a una fecha límite. */
    function days_left_label(int $days): string
    {
        return match (true) {
            $days > 1 => "Faltan {$days} días",
            $days === 1 => 'Falta 1 día',
            $days === 0 => 'Vence hoy',
            default => 'Venció hace '.abs($days).' '.(abs($days) === 1 ? 'día' : 'días'),
        };
    }
}

if (! function_exists('budget_status')) {
    /** Estado visual de un presupuesto según el porcentaje consumido. */
    function budget_status(float $percent): array
    {
        return match (true) {
            $percent >= 100 => ['label' => 'Excedido', 'bar' => 'from-rose-500 to-rose-400', 'text' => 'text-rose-300', 'chip' => 'bg-rose-500/15 text-rose-300'],
            $percent >= 80 => ['label' => 'Casi agotado', 'bar' => 'from-orange-500 to-amber-400', 'text' => 'text-orange-300', 'chip' => 'bg-orange-500/15 text-orange-300'],
            $percent >= 50 => ['label' => 'A la mitad', 'bar' => 'from-amber-400 to-yellow-300', 'text' => 'text-amber-200', 'chip' => 'bg-amber-400/15 text-amber-200'],
            default => ['label' => 'En control', 'bar' => 'from-emerald-500 to-teal-400', 'text' => 'text-emerald-300', 'chip' => 'bg-emerald-500/15 text-emerald-300'],
        };
    }
}

if (! function_exists('percent_change')) {
    /** Variación % contra el periodo anterior (null si no hay base). */
    function percent_change(float $current, float $previous): ?float
    {
        return $previous != 0 ? round(($current - $previous) / abs($previous) * 100, 1) : null;
    }
}
