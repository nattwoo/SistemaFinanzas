<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Http\Requests\TransactionRequest;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Support\BudgetAlert;
use App\Support\FinanceStats;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * Listado con filtros, totales del conjunto filtrado y paginación.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', Rule::enum(TransactionType::class)],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        // Siempre se parte de las transacciones del usuario autenticado.
        $query = Transaction::query()
            ->where('user_id', $request->user()->id)
            ->filter($filters);

        // Totales de TODO el conjunto filtrado (no solo de la página actual).
        $totals = (clone $query)->toBase()->selectRaw(
            "COALESCE(SUM(CASE WHEN type = 'income' THEN amount END), 0) AS income,
             COALESCE(SUM(CASE WHEN type = 'expense' THEN amount END), 0) AS expense"
        )->first();

        $transactions = $query
            ->with('category:id,name,color')
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Transaction $t) => [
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
            ]);

        return view('transactions.index', [
            'transactions' => $transactions,
            'filters' => $filters,
            'categories' => $this->categories(),
            'totals' => [
                'income' => (float) $totals->income,
                'expense' => (float) $totals->expense,
            ],
        ]);
    }

    public function create(): View
    {
        return view('transactions.create', [
            'categories' => $this->categories(),
            'budgets' => $this->budgetsThisMonth(request()->user()->id),
        ]);
    }

    public function store(TransactionRequest $request): RedirectResponse
    {
        $transaction = $request->user()->transactions()->create($request->validated());

        return redirect()->route('transactions.index')->with('budget_alert', BudgetAlert::check($transaction));
    }

    public function edit(Request $request, Transaction $transaction): View
    {
        $this->ensureOwner($request, $transaction);

        return view('transactions.edit', [
            'categories' => $this->categories(),
            'budgets' => $this->budgetsThisMonth($request->user()->id, $transaction),
            'transaction' => [
                'id' => $transaction->id,
                'type' => $transaction->type->value,
                'amount' => (float) $transaction->amount,
                'category_id' => $transaction->category_id,
                // Formato que entiende <input type="datetime-local">
                'occurred_at' => $transaction->occurred_at->format('Y-m-d\TH:i'),
                'description' => $transaction->description,
            ],
        ]);
    }

    public function update(TransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $this->ensureOwner($request, $transaction);

        $transaction->update($request->validated());

        return redirect()->route('transactions.index')->with('budget_alert', BudgetAlert::check($transaction->fresh()));
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->ensureOwner($request, $transaction);

        $transaction->delete();

        // De vuelta al listado con los mismos filtros y página
        return back();
    }

    private function ensureOwner(Request $request, Transaction $transaction): void
    {
        abort_unless($transaction->user_id === $request->user()->id, 403);
    }

    /**
     * Límite y gasto del mes actual por categoría, para el indicador en vivo del formulario.
     * Al editar, el propio movimiento no se cuenta (el formulario suma el monto nuevo).
     */
    private function budgetsThisMonth(int $userId, ?Transaction $editing = null): array
    {
        $month = now()->startOfMonth();
        $spent = FinanceStats::spentByCategory($userId, $month);

        if ($editing && $editing->type === TransactionType::Expense && $editing->occurred_at->isSameMonth($month)) {
            $spent[$editing->category_id] = ($spent[$editing->category_id] ?? 0) - (float) $editing->amount;
        }

        return Budget::query()
            ->where('user_id', $userId)
            ->get(['category_id', 'amount'])
            ->mapWithKeys(fn (Budget $b) => [$b->category_id => [
                'limit' => (float) $b->amount,
                'spent' => round(max($spent[$b->category_id] ?? 0, 0), 2),
            ]])
            ->all();
    }

    private function categories()
    {
        return Category::query()->orderBy('name')->get(['id', 'name', 'type', 'color'])
            ->map(fn (Category $c) => [
                'id' => $c->id,
                'name' => $c->name,
                'type' => $c->type->value,
                'color' => $c->color,
            ]);
    }
}
