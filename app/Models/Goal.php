<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Goal extends Model
{
    protected $fillable = ['name', 'target_amount', 'deadline', 'image_path'];

    protected function casts(): array
    {
        return [
            'target_amount' => 'decimal:2',
            'deadline' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(GoalContribution::class);
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? Storage::disk('public')->url($this->image_path) : null;
    }

    /**
     * Datos comunes para listado y detalle. Requiere withSum('contributions as saved', 'amount').
     */
    public function toCard(): array
    {
        $target = (float) $this->target_amount;
        $saved = round((float) ($this->saved ?? 0), 2);
        $today = now()->startOfDay();
        $daysLeft = (int) $today->diffInDays($this->deadline, false);
        $remaining = max($target - $saved, 0);

        // Cuánto habría que apartar por mes para llegar a tiempo
        $monthsLeft = max((int) ceil($today->floatDiffInMonths($this->deadline, false)), 1);

        return [
            'id' => $this->id,
            'name' => $this->name,
            'target_amount' => $target,
            'saved' => $saved,
            'remaining' => round($remaining, 2),
            'percent' => $target > 0 ? round(min($saved / $target, 1) * 100, 1) : 0,
            'deadline' => $this->deadline->format('Y-m-d'),
            'days_left' => $daysLeft,
            'monthly_needed' => $remaining > 0 && $daysLeft >= 0 ? round($remaining / $monthsLeft, 2) : 0,
            'image_url' => $this->imageUrl(),
        ];
    }
}
