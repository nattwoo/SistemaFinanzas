<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use App\Models\GoalContribution;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/** Abonos (agregar) y retiros de una meta de ahorro. */
class GoalContributionController extends Controller
{
    public function store(Request $request, Goal $goal): RedirectResponse
    {
        abort_unless($goal->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'kind' => ['required', 'in:deposit,withdraw'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'note' => ['nullable', 'string', 'max:255'],
        ], [], ['amount' => 'monto', 'note' => 'nota']);

        $amount = round((float) $data['amount'], 2);

        if ($data['kind'] === 'withdraw') {
            $saved = (float) $goal->contributions()->sum('amount');
            if ($amount > $saved) {
                throw ValidationException::withMessages([
                    'amount' => 'No puedes retirar más de lo que llevas ahorrado ('.number_format($saved, 2).').',
                ]);
            }
            $amount = -$amount;
        }

        $goal->contributions()->create([
            'amount' => $amount,
            'note' => $data['note'] ?? null,
            'contributed_at' => now(),
        ]);

        return back();
    }

    public function destroy(Request $request, Goal $goal, GoalContribution $contribution): RedirectResponse
    {
        abort_unless($goal->user_id === $request->user()->id && $contribution->goal_id === $goal->id, 403);

        $contribution->delete();

        return back();
    }
}
