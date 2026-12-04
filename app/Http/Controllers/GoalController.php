<?php

namespace App\Http\Controllers;

use App\Http\Requests\GoalRequest;
use App\Models\Goal;
use App\Models\GoalContribution;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GoalController extends Controller
{
    public function index(Request $request): View
    {
        $goals = $request->user()->goals()
            ->withSum('contributions as saved', 'amount')
            ->orderBy('deadline')
            ->get()
            ->map(fn (Goal $g) => $g->toCard());

        return view('goals.index', [
            'goals' => $goals,
            'totals' => [
                'saved' => round($goals->sum('saved'), 2),
                'target' => round($goals->sum('target_amount'), 2),
            ],
        ]);
    }

    public function create(): View
    {
        return view('goals.create');
    }

    public function store(GoalRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'target_amount', 'deadline']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('goals', 'public');
        }

        $goal = $request->user()->goals()->create($data);

        return redirect()->route('goals.show', $goal);
    }

    public function show(Request $request, Goal $goal): View
    {
        $this->ensureOwner($request, $goal);
        $goal->loadSum('contributions as saved', 'amount');

        return view('goals.show', [
            'goal' => $goal->toCard(),
            'contributions' => $goal->contributions()
                ->orderByDesc('contributed_at')
                ->orderByDesc('id')
                ->limit(30)
                ->get()
                ->map(fn (GoalContribution $c) => [
                    'id' => $c->id,
                    'amount' => (float) $c->amount,
                    'note' => $c->note,
                    'contributed_at' => $c->contributed_at->toIso8601String(),
                ]),
        ]);
    }

    public function edit(Request $request, Goal $goal): View
    {
        $this->ensureOwner($request, $goal);

        return view('goals.edit', [
            'goal' => [
                'id' => $goal->id,
                'name' => $goal->name,
                'target_amount' => (float) $goal->target_amount,
                'deadline' => $goal->deadline->format('Y-m-d'),
                'image_url' => $goal->imageUrl(),
            ],
        ]);
    }

    public function update(GoalRequest $request, Goal $goal): RedirectResponse
    {
        $this->ensureOwner($request, $goal);
        $data = $request->safe()->only(['name', 'target_amount', 'deadline']);

        // Imagen nueva o quitar la actual: en ambos casos se borra el archivo anterior
        if ($request->hasFile('image') || $request->boolean('remove_image')) {
            if ($goal->image_path) {
                Storage::disk('public')->delete($goal->image_path);
            }
            $data['image_path'] = $request->hasFile('image') ? $request->file('image')->store('goals', 'public') : null;
        }

        $goal->update($data);

        return redirect()->route('goals.show', $goal);
    }

    public function destroy(Request $request, Goal $goal): RedirectResponse
    {
        $this->ensureOwner($request, $goal);

        if ($goal->image_path) {
            Storage::disk('public')->delete($goal->image_path);
        }
        $goal->delete();

        return redirect()->route('goals.index');
    }

    private function ensureOwner(Request $request, Goal $goal): void
    {
        abort_unless($goal->user_id === $request->user()->id, 403);
    }
}
