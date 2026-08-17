<?php

use App\Support\SitePeople;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_partner')->default(false)->after('inactivated_at');
            $table->string('partner_title')->nullable()->after('is_partner');
            $table->string('partner_photo')->nullable()->after('partner_title');
            $table->string('photo_position', 16)->nullable()->after('partner_photo');
            $table->text('bio')->nullable()->after('photo_position');
            $table->string('job_title')->nullable()->after('bio');
            $table->string('photo')->nullable()->after('job_title');
            $table->string('oab', 40)->nullable()->after('photo');
            $table->unsignedInteger('sort_order')->default(0)->after('oab');
        });

        SitePeople::ensureDefaults();
        $this->overlayPeopleFromModules();
        $this->stripPeopleFromModules();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'is_partner',
                'partner_title',
                'partner_photo',
                'photo_position',
                'bio',
                'job_title',
                'photo',
                'oab',
                'sort_order',
            ]);
        });
    }

    private function overlayPeopleFromModules(): void
    {
        $socios = DB::table('site_modules')->where('slug', 'socios')->value('content');
        $partners = is_array($decoded = $this->decodeJson($socios))
            ? ($decoded['partners'] ?? [])
            : [];

        foreach (is_array($partners) ? $partners : [] as $index => $partner) {
            if (! is_array($partner) || ! filled($partner['name'] ?? null)) {
                continue;
            }

            $user = $this->findUserByPersonName((string) $partner['name']);

            if ($user === null) {
                continue;
            }

            DB::table('users')->where('id', $user->id)->update([
                'is_partner' => true,
                'partner_title' => $partner['role'] ?? $user->partner_title,
                'bio' => $partner['bio'] ?? $user->bio,
                'partner_photo' => $partner['photo'] ?? $user->partner_photo,
                'photo_position' => ($partner['photo_position'] ?? 'left') === 'right' ? 'right' : 'left',
                'sort_order' => $index + 1,
                'updated_at' => now(),
            ]);
        }

        $equipe = DB::table('site_modules')->where('slug', 'equipe')->value('content');
        $members = is_array($decoded = $this->decodeJson($equipe))
            ? ($decoded['members'] ?? [])
            : [];

        foreach (is_array($members) ? $members : [] as $index => $member) {
            if (! is_array($member) || ! filled($member['name'] ?? null)) {
                continue;
            }

            $user = $this->findUserByPersonName((string) $member['name']);

            if ($user === null) {
                continue;
            }

            DB::table('users')->where('id', $user->id)->update([
                'job_title' => $member['role'] ?? $user->job_title,
                'oab' => $member['oab'] ?? $user->oab,
                'photo' => $member['photo'] ?? $user->photo,
                'sort_order' => $index + 1,
                'updated_at' => now(),
            ]);
        }
    }

    private function stripPeopleFromModules(): void
    {
        DB::table('site_modules')->where('slug', 'socios')->update([
            'content' => json_encode(new stdClass, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'updated_at' => now(),
        ]);

        $equipe = DB::table('site_modules')->where('slug', 'equipe')->first();
        $content = $this->decodeJson($equipe->content ?? null);
        $photo = is_array($content) ? ($content['photo'] ?? '/images/asf/equipe.jpg') : '/images/asf/equipe.jpg';

        DB::table('site_modules')->where('slug', 'equipe')->update([
            'content' => json_encode(['photo' => $photo], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'updated_at' => now(),
        ]);
    }

    private function findUserByPersonName(string $name): ?object
    {
        $normalized = SitePeople::normalizePersonName($name);

        return DB::table('users')
            ->get(['id', 'name', 'partner_title', 'bio', 'partner_photo', 'job_title', 'oab', 'photo'])
            ->first(fn (object $user): bool => SitePeople::normalizePersonName((string) $user->name) === $normalized);
    }

    /**
     * @return array<string, mixed>|null
     */
    private function decodeJson(mixed $value): ?array
    {
        if (is_array($value)) {
            return $value;
        }

        if (! is_string($value) || $value === '') {
            return null;
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : null;
    }
};
