<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Models\Budget;
use App\Models\Category;
use App\Support\FinanceStats;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BudgetController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate(['month' => ['nullable', 'date_format:Y-m']]);
        $userId = $request->user()->id;
        $month = FinanceStats::resolveMonth($data['month'] ?? null);
        $spent = FinanceStats::spentByCategory($userId, $month);

        $budgets = $request->user()->budgets()
            ->with('category:id,name,color')
            ->get()
            ->map(function (Budget $b) use ($spent) {
                $limit = (float) $b->amount;
                $used = $spent[$b->category_id] ?? 0.0;

                return [
                    'id' => $b->id,
                    'amount' => $limit,
                    'spent' => $used,
                    'remaining' => round($limit - $used, 2),
                    'percent' => $limit > 0 ? round($used / $limit * 100, 1) : 0,
                    'category' => [
                        'id' => $b->category->id,
                        'name' => $b->category->name,
                        'color' => $b->category->color,
                    ],
                ];
            })
            // Los más cerca de agotarse, primero
            ->sortByDesc('percent')
            ->values();

        $budgetedIds = $budgets->pluck('category.id')->all();

        return view('budgets.index', [
            'month' => FinanceStats::monthNav($month),
            'budgets' => $budgets,
            'totals' => [
                'budgeted' => round($budgets->sum('amount'), 2),
                'spent' => round($budgets->sum('spent'), 2),
                // Gasto del mes en categorías sin presupuesto
                'unbudgeted' => round(collect($spent)->except($budgetedIds)->sum(), 2),
            ],
            // Categorías de gasto que todavía no tienen presupuesto
            'available' => Category::query()
                ->where('type', TransactionType::Expense)
                ->whereNotIn('id', $budgetedIds)
                ->orderBy('name')
                ->get(['id', 'name', 'color']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = $request->user()->id;

        // Bolsa de errores propia: así no se mezclan con los del formulario de editar límite
        $data = $request->validateWithBag('createBudget', [
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('type', TransactionType::Expense->value),
                Rule::unique('budgets', 'category_id')->where('user_id', $userId),
            ],
            'amount' => ['required', 'numeric', 'min:1', 'max:9999999999.99'],
        ], [
            'category_id.unique' => 'Esa categoría ya tiene presupuesto.',
            'category_id.exists' => 'Elige una categoría de gasto.',
        ], ['category_id' => 'categoría', 'amount' => 'límite']);

        $request->user()->budgets()->create($data);

        return back();
    }

    public function update(Request $request, Budget $budget): RedirectResponse
    {
        abort_unless($budget->user_id === $request->user()->id, 403);

        // La vista usa old('budget_id') para reabrir la tarjeta que tuvo el error
        $data = $request->validateWithBag('updateBudget', [
            'amount' => ['required', 'numeric', 'min:1', 'max:9999999999.99'],
        ], [], ['amount' => 'límite']);

        $budget->update($data);

        return back();
    }

    public function destroy(Request $request, Budget $budget): RedirectResponse
    {
        abort_unless($budget->user_id === $request->user()->id, 403);

        $budget->delete();

        return back();
    }
}
