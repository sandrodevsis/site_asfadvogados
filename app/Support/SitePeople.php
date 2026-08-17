<?php

namespace App\Support;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

final class SitePeople
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function catalog(): array
    {
        return [
            [
                'email' => 'admin@asfadvogados.com.br',
                'name' => 'Silas Adauto',
                'phone' => '5561982777896',
                'profile' => UserProfile::ADMINISTRADOR,
                'is_partner' => true,
                'partner_title' => 'SÓCIO-FUNDADOR',
                'partner_photo' => '/images/asf/silas.jpg',
                'photo_position' => 'left',
                'bio' => 'Advogado especializado em Direito Público e Direito Empresarial Bancário, com atuação em todo o território nacional. Ex-concurseiro aprovado, conhece de perto os desafios de quem se dedica a um concurso público — e aplica essa vivência para conduzir cada caso com técnica, estratégia e proximidade. Lidera a atuação do escritório na defesa de servidores, concurseiros e empresários endividados.',
                'job_title' => 'Especialista na proteção jurídica de empresas',
                'photo' => '/images/asf/team-silas.png',
                'oab' => 'OAB 11111',
                'sort_order' => 1,
            ],
            [
                'email' => 'nayara.franca@asfadvogados.com.br',
                'name' => 'Nayara França',
                'phone' => '5561982770001',
                'profile' => UserProfile::ADVOGADO,
                'is_partner' => true,
                'partner_title' => 'SÓCIA-FUNDADORA',
                'partner_photo' => '/images/asf/nayara.jpg',
                'photo_position' => 'right',
                'bio' => 'Advogada com atuação dedicada à defesa dos direitos de servidores públicos e concurseiros. Une rigor técnico a uma escuta atenta de cada cliente, acreditando que ética, transparência e acolhimento são inseparáveis de uma boa advocacia. É responsável por conduzir os casos com o cuidado e a personalização que são marca registrada do escritório.',
                'job_title' => 'Sócia fundadora',
                'photo' => '/images/asf/team-nayara.png',
                'oab' => 'OAB 22222',
                'sort_order' => 2,
            ],
            [
                'email' => 'equipe@asfadvogados.com.br',
                'name' => 'Bruno Gabriel',
                'phone' => '5561977770000',
                'profile' => UserProfile::ADVOGADO,
                'is_partner' => false,
                'partner_title' => null,
                'partner_photo' => null,
                'photo_position' => null,
                'bio' => null,
                'job_title' => 'Especialista em concursos públicos',
                'photo' => '/images/asf/team-bruno.jpg',
                'oab' => 'OAB 33333',
                'sort_order' => 3,
            ],
            [
                'email' => 'thais.santos@asfadvogados.com.br',
                'name' => 'Thaís Santos',
                'phone' => '5561977770001',
                'profile' => UserProfile::MARKETING,
                'is_partner' => false,
                'partner_title' => null,
                'partner_photo' => null,
                'photo_position' => null,
                'bio' => null,
                'job_title' => 'Marketing',
                'photo' => '/images/asf/team-thais.jpg',
                'oab' => null,
                'sort_order' => 4,
            ],
            [
                'email' => 'vitoria@asfadvogados.com.br',
                'name' => 'Vitória',
                'phone' => '5561977770002',
                'profile' => UserProfile::GESTOR,
                'is_partner' => false,
                'partner_title' => null,
                'partner_photo' => null,
                'photo_position' => null,
                'bio' => null,
                'job_title' => 'Controladoria Jurídica',
                'photo' => '/images/asf/team-vitoria.jpg',
                'oab' => null,
                'sort_order' => 5,
            ],
            [
                'email' => 'rebeca@asfadvogados.com.br',
                'name' => 'Rebeca',
                'phone' => '5561977770003',
                'profile' => UserProfile::MARKETING,
                'is_partner' => false,
                'partner_title' => null,
                'partner_photo' => null,
                'photo_position' => null,
                'bio' => null,
                'job_title' => 'Marketing',
                'photo' => '/images/asf/team-rebeca.jpg',
                'oab' => null,
                'sort_order' => 6,
            ],
        ];
    }

    public static function ensureDefaults(): void
    {
        foreach (self::catalog() as $person) {
            $user = User::query()->firstOrNew(['email' => $person['email']]);

            if (! $user->exists) {
                $user->password = 'password';
                $user->email_verified_at = now();
            }

            $user->fill([
                'name' => $person['name'],
                'phone' => $person['phone'],
                'user_profile_id' => UserProfile::idBySlug($person['profile']),
                'is_partner' => $person['is_partner'],
                'partner_title' => $person['partner_title'],
                'partner_photo' => $person['partner_photo'],
                'photo_position' => $person['photo_position'],
                'bio' => $person['bio'],
                'job_title' => $person['job_title'],
                'photo' => $person['photo'],
                'oab' => $person['oab'],
                'sort_order' => $person['sort_order'],
            ]);
            $user->save();
        }
    }

    /**
     * @return list<array{name: string, role: string, bio: string, photo: string, photo_position: 'left'|'right'}>
     */
    public static function partnersForHome(): array
    {
        return self::partnerUsers()
            ->map(fn (User $user): array => $user->toPartnerPayload())
            ->values()
            ->all();
    }

    /**
     * @return list<array{name: string, role: string, oab: string, photo: string, initials: string}>
     */
    public static function teamForHome(): array
    {
        return self::teamUsers()
            ->map(fn (User $user): array => $user->toTeamPayload())
            ->values()
            ->all();
    }

    /**
     * @return list<array{id: int, name: string, role: string, bio: string, photo: string, side: string}>
     */
    public static function partnersForForm(): array
    {
        return self::partnerUsers()
            ->map(fn (User $user): array => [
                'id' => $user->id,
                'name' => $user->name,
                'role' => (string) ($user->partner_title ?: $user->job_title),
                'bio' => (string) $user->bio,
                'photo' => (string) ($user->partner_photo ?: $user->photo),
                'side' => $user->photo_position === 'right' ? 'Foto à direita' : 'Foto à esquerda',
            ])
            ->values()
            ->all();
    }

    /**
     * @return list<array{
     *     id: int,
     *     name: string,
     *     role: string,
     *     oab: string,
     *     photo: string,
     *     initials: string,
     *     is_partner: bool,
     *     partner_title: string,
     *     bio: string,
     *     partner_photo: string,
     *     photo_position: 'left'|'right',
     *     partnered_at: string|null
     * }>
     */
    public static function teamForForm(): array
    {
        return self::teamUsers()
            ->map(fn (User $user): array => self::memberForForm($user))
            ->values()
            ->all();
    }

    /**
     * @param  list<array{id?: int|null, name: string, role: string, bio: string, photo?: string, side: string}>  $partners
     */
    public static function syncPartners(array $partners): void
    {
        $keptIds = [];

        foreach (array_values($partners) as $index => $partner) {
            $user = self::resolveUser($partner['id'] ?? null, $partner['name']);

            if ($user === null) {
                $user = self::createSiteUser($partner['name'], true, $partner['role'] ?? null);
            }

            $user->fill([
                'name' => $partner['name'],
                'is_partner' => true,
                'partner_title' => $partner['role'],
                'bio' => $partner['bio'],
                'partner_photo' => $partner['photo'] ?? '',
                'photo_position' => ($partner['side'] ?? '') === 'Foto à direita' ? 'right' : 'left',
                'sort_order' => $user->sort_order ?: ($index + 1),
            ]);
            $user->save();

            $keptIds[] = $user->id;
        }

        User::query()
            ->where('is_partner', true)
            ->whereNotIn('id', $keptIds)
            ->update(['is_partner' => false]);
    }

    /**
     * @param  list<array{id?: int|null, name: string, role: string, oab?: string, photo?: string, initials?: string}>  $members
     */
    public static function syncTeam(array $members): void
    {
        $keptIds = [];

        foreach (array_values($members) as $index => $member) {
            $user = self::resolveUser($member['id'] ?? null, $member['name']);

            if ($user === null) {
                $user = self::createSiteUser($member['name'], false, $member['role'] ?? null);
            }

            $user->fill([
                'name' => $member['name'],
                'job_title' => $member['role'],
                'oab' => $member['oab'] ?? null,
                'photo' => $member['photo'] ?? '',
                'sort_order' => $index + 1,
            ]);
            $user->save();

            $keptIds[] = $user->id;
        }

        User::query()
            ->where('is_partner', false)
            ->whereNotIn('id', $keptIds)
            ->where(function ($query): void {
                $query->whereNotNull('job_title')
                    ->orWhereNotNull('photo');
            })
            ->update([
                'job_title' => null,
                'photo' => null,
                'oab' => null,
            ]);
    }

    /**
     * @param  array{
     *     name: string,
     *     role: string,
     *     oab?: string|null,
     *     is_partner?: bool,
     *     partnered_at?: string|null,
     *     partner_title?: string|null,
     *     bio?: string|null,
     *     photo_position?: string|null
     * }  $data
     */
    public static function addMember(array $data): User
    {
        $isPartner = (bool) ($data['is_partner'] ?? false);
        $user = self::createSiteUser(
            $data['name'],
            $isPartner,
            $isPartner ? ($data['partner_title'] ?? $data['role']) : $data['role'],
        );

        $user->fill([
            'job_title' => $data['role'],
            'oab' => $data['oab'] ?? null,
            'partner_title' => $data['partner_title'] ?? null,
            'bio' => $data['bio'] ?? null,
            'photo_position' => ($data['photo_position'] ?? 'left') === 'right' ? 'right' : 'left',
            'partnered_at' => self::partneredAtValue($isPartner, $data['partnered_at'] ?? null),
        ]);
        $user->save();

        return $user;
    }

    /**
     * @param  array{
     *     name: string,
     *     role: string,
     *     oab?: string|null,
     *     photo?: string|null,
     *     is_partner?: bool,
     *     partnered_at?: string|null,
     *     partner_title?: string|null,
     *     bio?: string|null,
     *     photo_position?: string|null,
     *     partner_photo?: string|null
     * }  $data
     */
    public static function updateMember(User $user, array $data): void
    {
        $user->fill([
            'name' => $data['name'],
            'job_title' => $data['role'],
            'oab' => $data['oab'] ?? null,
        ]);

        if (array_key_exists('is_partner', $data)) {
            $user->is_partner = (bool) $data['is_partner'];
        }

        if (array_key_exists('partner_title', $data)) {
            $user->partner_title = $data['partner_title'];
        }

        if (array_key_exists('bio', $data)) {
            $user->bio = $data['bio'];
        }

        if (array_key_exists('photo_position', $data) && in_array($data['photo_position'], ['left', 'right', null], true)) {
            $user->photo_position = $data['photo_position'] === 'right' ? 'right' : 'left';
        }

        if (array_key_exists('photo', $data) && $data['photo'] !== null) {
            $user->photo = $data['photo'];
        }

        if (array_key_exists('partner_photo', $data)) {
            $user->partner_photo = $data['partner_photo'];
        }

        if (array_key_exists('partnered_at', $data) || array_key_exists('is_partner', $data)) {
            $user->partnered_at = self::partneredAtValue(
                $user->is_partner,
                $data['partnered_at'] ?? $user->partnered_at?->toDateString(),
            );
        }

        $user->save();
    }

    public static function removeFromTeam(User $user): void
    {
        $previousPhoto = $user->photo;

        if ($user->is_partner) {
            $user->photo = null;
            $user->save();
            SiteImage::deleteStored($previousPhoto);

            return;
        }

        $user->forceFill([
            'job_title' => null,
            'photo' => null,
            'oab' => null,
        ])->save();

        SiteImage::deleteStored($previousPhoto);
    }

    /**
     * @param  list<int>  $ids
     */
    public static function reorder(array $ids): void
    {
        foreach (array_values($ids) as $index => $id) {
            User::query()->whereKey($id)->update(['sort_order' => $index + 1]);
        }
    }

    /**
     * @return array{
     *     id: int,
     *     name: string,
     *     role: string,
     *     oab: string,
     *     photo: string,
     *     initials: string,
     *     is_partner: bool,
     *     partner_title: string,
     *     bio: string,
     *     partner_photo: string,
     *     photo_position: 'left'|'right',
     *     partnered_at: string|null
     * }
     */
    public static function memberForForm(User $user): array
    {
        return [
            'id' => $user->id,
            ...$user->toTeamPayload(),
            'is_partner' => $user->is_partner,
            'partner_title' => (string) $user->partner_title,
            'bio' => (string) $user->bio,
            'partner_photo' => (string) $user->partner_photo,
            'photo_position' => $user->photo_position === 'right' ? 'right' : 'left',
            'partnered_at' => $user->partnered_at?->toDateString(),
        ];
    }

    /**
     * @return Collection<int, User>
     */
    private static function partnerUsers(): Collection
    {
        return User::query()->partnersForSite()->get();
    }

    /**
     * @return Collection<int, User>
     */
    private static function teamUsers(): Collection
    {
        return User::query()->teamForSite()->get();
    }

    private static function resolveUser(mixed $id, string $name): ?User
    {
        if (filled($id)) {
            $user = User::query()->find((int) $id);

            if ($user) {
                return $user;
            }
        }

        $normalized = self::normalizePersonName($name);

        return User::query()
            ->get()
            ->first(fn (User $user): bool => self::normalizePersonName($user->name) === $normalized);
    }

    private static function createSiteUser(string $name, bool $isPartner, ?string $role): User
    {
        $profile = $isPartner
            ? UserProfile::ADVOGADO
            : UserProfile::MARKETING;

        return User::query()->create([
            'name' => $name,
            'email' => self::uniqueEmail($name),
            'phone' => null,
            'user_profile_id' => UserProfile::idBySlug($profile),
            'password' => Str::password(16),
            'email_verified_at' => now(),
            'is_partner' => $isPartner,
            'partner_title' => $isPartner ? $role : null,
            'job_title' => $isPartner ? null : $role,
            'sort_order' => (int) User::query()->max('sort_order') + 1,
        ]);
    }

    private static function uniqueEmail(string $name): string
    {
        $base = Str::slug($name) ?: 'pessoa';
        $email = $base.'@equipe.asfadvogados.com.br';
        $suffix = 1;

        while (User::query()->where('email', $email)->exists()) {
            $email = $base.'.'.$suffix.'@equipe.asfadvogados.com.br';
            $suffix++;
        }

        return $email;
    }

    private static function partneredAtValue(bool $isPartner, mixed $date): ?string
    {
        if ($date instanceof \DateTimeInterface) {
            $date = $date->format('Y-m-d');
        }

        $date = is_string($date) && $date !== '' ? $date : null;

        if ($isPartner) {
            return $date ?? now()->toDateString();
        }

        return $date;
    }

    public static function normalizePersonName(string $name): string
    {
        $name = trim($name);
        $name = preg_replace('/^(dr\.?|dra\.?)\s+/iu', '', $name) ?? $name;

        return Str::lower($name);
    }
}
