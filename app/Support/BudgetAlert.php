<?php

namespace App\Support;

use App\Enums\TransactionType;
use App\Models\Budget;
use App\Models\Transaction;

/**
 * Revisa si un gasto recién guardado deja su categoría cerca (≥ 80 %) o por encima del límite.
 */
class BudgetAlert
{
    public const THRESHOLD = 80;

    public static function check(Transaction $transaction): ?array
    {
        if ($transaction->type !== TransactionType::Expense) {
            return null;
        }

        $budget = Budget::query()
            ->where('user_id', $transaction->user_id)
            ->where('category_id', $transaction->category_id)
            ->with('category:id,name')
            ->first();

        if (! $budget) {
            return null;
        }

        // Se compara contra el mes del propio movimiento
        $month = $transaction->occurred_at->copy()->startOfMonth();
        $spent = FinanceStats::spentByCategory($transaction->user_id, $month)[$transaction->category_id] ?? 0.0;
        $limit = (float) $budget->amount;
        $percent = $limit > 0 ? round($spent / $limit * 100) : 0;

        if ($percent < self::THRESHOLD) {
            return null;
        }

        return [
            'category' => $budget->category->name,
            'spent' => $spent,
            'limit' => $limit,
            'percent' => (int) $percent,
        ];
    }
}
