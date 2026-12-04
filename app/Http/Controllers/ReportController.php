<?php

namespace App\Http\Controllers;

use App\Models\GoalContribution;
use App\Support\FinanceStats;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __invoke(Request $request): View
    {
        $data = $request->validate(['month' => ['nullable', 'date_format:Y-m']]);
        $userId = $request->user()->id;
        $month = FinanceStats::resolveMonth($data['month'] ?? null);

        $current = FinanceStats::totals($userId, $month);
        $previous = FinanceStats::totals($userId, $month->copy()->subMonthNoOverflow());
        $net = round($current['income'] - $current['expense'], 2);

        // Lo que se apartó a metas de ahorro en el mes (abonos menos retiros)
        $toGoals = (float) GoalContribution::query()
            ->whereHas('goal', fn ($q) => $q->where('user_id', $userId))
            ->whereBetween('contributed_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
            ->sum('amount');

        return view('reports.index', [
            'month' => FinanceStats::monthNav($month),
            'summary' => [
                'income' => $current['income'],
                'expense' => $current['expense'],
                'net' => $net,
                // Porcentaje del ingreso que no se gastó
                'savings_rate' => $current['income'] > 0 ? round($net / $current['income'] * 100, 1) : null,
                'goal_contributions' => round($toGoals, 2),
            ],
            'previous' => [
                'income' => $previous['income'],
                'expense' => $previous['expense'],
                'net' => round($previous['income'] - $previous['expense'], 2),
            ],
            'byCategory' => FinanceStats::expensesByCategory($userId, $month),
            'series' => FinanceStats::monthlySeries($userId, $month, 12),
        ]);
    }
}
