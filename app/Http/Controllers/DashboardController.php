<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Support\FinanceStats;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $data = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);

        $userId = $request->user()->id;
        $thisMonth = now()->startOfMonth();

        // Mes seleccionado (por defecto el actual; nunca uno futuro).
        $month = isset($data['month'])
            ? Carbon::parse($data['month'].'-01')->startOfMonth()
            : $thisMonth->copy();

        if ($month->gt($thisMonth)) {
            $month = $thisMonth->copy();
        }

        $prevMonth = $month->copy()->subMonthNoOverflow();

        $current = $this->totals($userId, $month);
        $previous = $this->totals($userId, $prevMonth);

        // Últimos 6 meses (terminando en el seleccionado) para la gráfica de barras.
        $monthly = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = $month->copy()->subMonthsNoOverflow($i);
            $t = $this->totals($userId, $m);
            $monthly[] = [
                'month' => $m->format('Y-m'),
                'income' => $t['income'],
                'expense' => $t['expense'],
            ];
        }

        return view('dashboard', [
            'month' => [
                'value' => $month->format('Y-m'),
                'prev' => $prevMonth->format('Y-m'),
                // null cuando ya estamos en el mes actual (no se puede avanzar más).
                'next' => $month->lt($thisMonth) ? $month->copy()->addMonthNoOverflow()->format('Y-m') : null,
            ],
            'totals' => [
                'income' => $current['income'],
                'expense' => $current['expense'],
                'balance' => $current['income'] - $current['expense'],
            ],
            'changes' => [
                'income' => $this->change($current['income'], $previous['income']),
                'expense' => $this->change($current['expense'], $previous['expense']),
            ],
            'byCategory' => $this->expensesByCategory($userId, $month),
            'monthly' => $monthly,
            'recent' => $this->recent($userId),
        ]);
    }

    private function totals(int $userId, Carbon $month): array
    {
        return FinanceStats::totals($userId, $month);
    }

    /** Variación porcentual contra el mes anterior (null si no hay base de comparación). */
    private function change(float $current, float $previous): ?float
    {
        return $previous > 0 ? round((($current - $previous) / $previous) * 100, 1) : null;
    }

    private function expensesByCategory(int $userId, Carbon $month): array
    {
        return FinanceStats::expensesByCategory($userId, $month);
    }

    /** Últimos movimientos (de cualquier mes). */
    private function recent(int $userId): array
    {
        return Transaction::query()
            ->where('user_id', $userId)
            ->with('category:id,name,color')
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->limit(6)
            ->get()
            ->map(fn (Transaction $t) => [
                'id' => $t->id,
                'type' => $t->type->value,
                'amount' => (float) $t->amount,
                'occurred_at' => $t->occurred_at->toIso8601String(),
                'description' => $t->description,
                'category' => [
                    'id' => $t->category->id,
                    'name' => $t->category->name,
                    'color' => $t->category->color,
                ],
            ])
            ->all();
    }
}
