<?php

namespace App\Models;

use App\Support\PhoneNumber;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $phone
 * @property int $user_profile_id
 * @property Carbon|null $email_verified_at
 * @property Carbon|null $inactivated_at
 * @property bool $is_partner
 * @property \Illuminate\Support\Carbon|null $partnered_at
 * @property string|null $partner_title
 * @property string|null $partner_photo
 * @property string|null $photo_position
 * @property string|null $bio
 * @property string|null $job_title
 * @property string|null $photo
 * @property string|null $oab
 * @property int $sort_order
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read UserProfile|null $profile
 * @property-read string|null $role
 * @property-read string $role_label
 */
#[Fillable([
    'name',
    'email',
    'phone',
    'password',
    'user_profile_id',
    'inactivated_at',
    'is_partner',
    'partnered_at',
    'partner_title',
    'partner_photo',
    'photo_position',
    'bio',
    'job_title',
    'photo',
    'oab',
    'sort_order',
])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * @var list<string>
     */
    protected $appends = [
        'role',
        'role_label',
    ];

    /**
     * @var list<string>
     */
    protected $with = [
        'profile',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'inactivated_at' => 'datetime',
            'is_partner' => 'boolean',
            'partnered_at' => 'date',
            'sort_order' => 'integer',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<UserProfile, $this>
     */
    public function profile(): BelongsTo
    {
        return $this->belongsTo(UserProfile::class, 'user_profile_id');
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function role(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->profile?->slug);
    }

    /**
     * @return Attribute<string, never>
     */
    protected function roleLabel(): Attribute
    {
        return Attribute::get(fn (): string => $this->profile?->name ?? '');
    }

    public function canManageUsers(): bool
    {
        return (bool) $this->profile?->can_manage_users;
    }

    public function isClient(): bool
    {
        return $this->profile?->slug === UserProfile::CLIENTE;
    }

    public function isTeam(): bool
    {
        return ! $this->canManageUsers() && ! $this->isClient();
    }

    public function isInactivated(): bool
    {
        return $this->inactivated_at !== null;
    }

    public function canTrackProcesses(): bool
    {
        return ! $this->isClient();
    }

    public function isActive(): bool
    {
        return ! $this->isInactivated();
    }

    public function syncInactivation(bool $inactive, mixed $inactivatedAt = null): void
    {
        if (! $inactive) {
            $this->inactivated_at = null;

            return;
        }

        $this->inactivated_at = $inactivatedAt
            ? Carbon::parse($inactivatedAt)
            : ($this->inactivated_at ?? now());
    }

    public function whatsappLink(?string $message = null): ?string
    {
        return PhoneNumber::whatsappLink($this->phone, $message);
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];

        return collect($parts)
            ->filter()
            ->take(2)
            ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('inactivated_at');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeNotClient(Builder $query): Builder
    {
        return $query->whereHas(
            'profile',
            fn (Builder $profile): Builder => $profile->where('slug', '!=', UserProfile::CLIENTE),
        );
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopePartnersForSite(Builder $query): Builder
    {
        return $query->active()
            ->notClient()
            ->where('is_partner', true)
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeTeamForSite(Builder $query): Builder
    {
        return $query->active()
            ->notClient()
            ->where(function (Builder $query): void {
                $query->where('is_partner', true)
                    ->orWhere(function (Builder $query): void {
                        $query->whereNotNull('job_title')->where('job_title', '!=', '');
                    })
                    ->orWhere(function (Builder $query): void {
                        $query->whereNotNull('photo')->where('photo', '!=', '');
                    });
            })
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    /**
     * @return array{name: string, role: string, bio: string, photo: string, photo_position: 'left'|'right'}
     */
    public function toPartnerPayload(): array
    {
        return [
            'name' => $this->name,
            'role' => (string) ($this->partner_title ?: $this->job_title),
            'bio' => (string) $this->bio,
            'photo' => (string) ($this->partner_photo ?: $this->photo),
            'photo_position' => $this->photo_position === 'right' ? 'right' : 'left',
        ];
    }

    /**
     * @return array{name: string, role: string, oab: string, photo: string, initials: string}
     */
    public function toTeamPayload(): array
    {
        return [
            'name' => $this->name,
            'role' => (string) $this->job_title,
            'oab' => (string) $this->oab,
            'photo' => (string) $this->photo,
            'initials' => $this->initials() ?: '—',
        ];
    }
}
