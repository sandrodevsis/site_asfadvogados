<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property Carbon $enabled_at
 * @property string $justification
 * @property Carbon|null $disabled_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User $user
 */
#[Fillable([
    'user_id',
    'enabled_at',
    'justification',
    'disabled_at',
])]
class SiteMaintenance extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'enabled_at' => 'datetime',
            'disabled_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('disabled_at');
    }

    public static function current(): ?self
    {
        return static::query()
            ->active()
            ->latest('enabled_at')
            ->first();
    }

    public static function isActive(): bool
    {
        return static::current() !== null;
    }

    /**
     * @return array{
     *     is_active: bool,
     *     justification: string|null,
     *     enabled_at: string|null,
     *     enabled_at_label: string|null,
     *     enabled_by: string|null,
     *     disabled_at: string|null
     * }
     */
    public static function toAdminPayload(): array
    {
        $current = static::current();

        if (! $current) {
            return [
                'is_active' => false,
                'justification' => null,
                'enabled_at' => null,
                'enabled_at_label' => null,
                'enabled_by' => null,
                'disabled_at' => null,
            ];
        }

        $current->loadMissing('user');

        return [
            'is_active' => true,
            'justification' => $current->justification,
            'enabled_at' => $current->enabled_at?->toIso8601String(),
            'enabled_at_label' => $current->enabled_at?->locale('pt_BR')->isoFormat('DD/MM/YYYY HH:mm'),
            'enabled_by' => $current->user?->name,
            'disabled_at' => null,
        ];
    }
}
