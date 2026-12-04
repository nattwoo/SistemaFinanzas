<?php

namespace App\Support;

use App\Models\Transaction;
use Illuminate\Support\Carbon;

/**
 * Cálculos compartidos por Dashboard, Presupuestos y Reportes.
 */
class FinanceStats
{
    /** Mes pedido como "YYYY-MM" (por defecto el actual; nunca uno futuro). */
    public static function resolveMonth(?string $value): Carbon
    {
        $thisMonth = now()->startOfMonth();
        $month = $value ? Carbon::parse($value.'-01')->startOfMonth() : $thisMonth->copy();

        return $month->gt($thisMonth) ? $thisMonth : $month;
    }

    /** Datos para el selector de mes ("anterior / siguiente"). */
    public static function monthNav(Carbon $month): array
    {
        $thisMonth = now()->startOfMonth();

        return [
            'value' => $month->format('Y-m'),
            'prev' => $month->copy()->subMonthNoOverflow()->format('Y-m'),
            'next' => $month->lt($thisMonth) ? $month->copy()->addMonthNoOverflow()->format('Y-m') : null,
        ];
    }

    /** Ingresos y gastos de un mes completo. */
    public static function totals(int $userId, Carbon $month): array
    {
        $row = Transaction::query()
            ->where('user_id', $userId)
            ->whereBetween('occurred_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
            ->toBase()
            ->selectRaw(
                "COALESCE(SUM(CASE WHEN type = 'income' THEN amount END), 0) AS income,
                 COALESCE(SUM(CASE WHEN type = 'expense' THEN amount END), 0) AS expense"
            )
            ->first();

        return [
            'income' => (float) $row->income,
            'expense' => (float) $row->expense,
        ];
    }

    /** Gastos del mes agrupados por categoría, de mayor a menor. */
    public static function expensesByCategory(int $userId, Carbon $month): array
    {
        return Transaction::query()
            ->join('categories', 'categories.id', '=', 'transactions.category_id')
            // "type" existe en ambas tablas, por eso se califica con transactions.
            ->where('transactions.user_id', $userId)
            ->where('transactions.type', 'expense')
            ->whereBetween('transactions.occurred_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
            ->groupBy('categories.id', 'categories.name', 'categories.color')
            ->selectRaw('categories.id AS id, categories.name AS name, categories.color AS color, SUM(transactions.amount) AS total')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'id' => (int) $row->id,
                'name' => $row->name,
                'color' => $row->color,
                'total' => (float) $row->total,
            ])
            ->all();
    }

    /** Gasto del mes por categoría como mapa [category_id => total]. */
    public static function spentByCategory(int $userId, Carbon $month): array
    {
        return collect(self::expensesByCategory($userId, $month))
            ->mapWithKeys(fn ($row) => [$row['id'] => $row['total']])
            ->all();
    }

    /** Serie mensual (ingresos, gastos y neto) de los últimos $months meses, terminando en $month. */
    public static function monthlySeries(int $userId, Carbon $month, int $months): array
    {
        $series = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $m = $month->copy()->subMonthsNoOverflow($i);
            $t = self::totals($userId, $m);
            $series[] = [
                'month' => $m->format('Y-m'),
                'income' => $t['income'],
                'expense' => $t['expense'],
                'net' => round($t['income'] - $t['expense'], 2),
            ];
        }

        return $series;
    }
}
