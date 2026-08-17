<?php

namespace Tests\Feature\Content;

use App\Models\SiteModule;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeamMembersTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_edit_equipe_section(): void
    {
        $user = User::factory()->create();
        $module = SiteModule::query()->where('slug', 'equipe')->firstOrFail();

        $this->actingAs($user)
            ->get(route('content.site.edit', $module))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('conteudo/Equipe')
                ->where('eq.slug', 'equipe')
                ->where('eq.eyebrow', 'NOSSO TIME')
                ->where('eq.members.0.name', 'Silas Adauto'));
    }

    public function test_administrator_can_open_member_edit_page(): void
    {
        $admin = User::factory()->create();
        $bruno = User::query()->where('email', 'equipe@asfadvogados.com.br')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('content.team-members.edit', $bruno))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('conteudo/EquipeMembro')
                ->where('member.id', $bruno->id)
                ->where('member.name', 'Bruno Gabriel'));
    }

    public function test_administrator_can_update_a_team_member(): void
    {
        $admin = User::factory()->create();
        $bruno = User::query()->where('email', 'equipe@asfadvogados.com.br')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('content.team-members.update', $bruno), [
                'name' => 'Bruno Gabriel Silva',
                'role' => 'Especialista em concursos públicos',
                'oab' => 'OAB 44444',
                'is_partner' => false,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('content.team-members.edit', $bruno));

        $this->assertSame('Bruno Gabriel Silva', $bruno->refresh()->name);
        $this->assertSame('OAB 44444', $bruno->oab);
    }

    public function test_administrator_can_upload_member_photo(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $bruno = User::query()->where('email', 'equipe@asfadvogados.com.br')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('content.team-members.photo', $bruno), [
                'photo' => UploadedFile::fake()->image('bruno.jpg', 400, 500),
            ])
            ->assertSessionHasNoErrors();

        $bruno->refresh();

        $this->assertNotNull($bruno->photo);
        $this->assertStringStartsWith('/storage/equipe/membros/', $bruno->photo);
        Storage::disk('public')->assertExists(substr($bruno->photo, strlen('/storage/')));
    }

    public function test_administrator_can_upload_group_photo(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $module = SiteModule::query()->where('slug', 'equipe')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('content.equipe.photo'), [
                'photo' => UploadedFile::fake()->image('equipe.jpg', 1200, 800),
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('content.site.edit', $module));

        $module->refresh();

        $this->assertStringStartsWith('/storage/equipe/', $module->content['photo']);
        Storage::disk('public')->assertExists(substr($module->content['photo'], strlen('/storage/')));
    }

    public function test_administrator_can_add_a_team_member_with_photo(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('content.team-members.store'), [
                'name' => 'Ana Paula',
                'role' => 'Assistente',
                'oab' => '',
                'is_partner' => false,
                'photo' => UploadedFile::fake()->image('ana.jpg', 400, 500),
            ])
            ->assertSessionHasNoErrors();

        $member = User::query()->where('name', 'Ana Paula')->firstOrFail();

        $this->assertSame('Assistente', $member->job_title);
        $this->assertStringStartsWith('/storage/equipe/membros/', (string) $member->photo);
        Storage::disk('public')->assertExists(substr((string) $member->photo, strlen('/storage/')));
    }

    public function test_administrator_cannot_remove_a_partner_from_the_team(): void
    {
        $admin = User::factory()->create();
        $silas = User::query()->where('email', 'admin@asfadvogados.com.br')->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('content.team-members.destroy', $silas))
            ->assertNotFound();

        $this->assertTrue($silas->refresh()->is_partner);
        $this->assertNotNull($silas->job_title);
    }

    public function test_administrator_can_open_partner_edit_from_socios(): void
    {
        $admin = User::factory()->create();
        $silas = User::query()->where('email', 'admin@asfadvogados.com.br')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('content.team-members.edit', ['user' => $silas, 'from' => 'socios']))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('conteudo/EquipeMembro')
                ->where('from', 'socios')
                ->where('member.id', $silas->id)
                ->where('member.is_partner', true)
                ->where('member.partner_title', 'SÓCIO-FUNDADOR')
                ->where('member.photo_position', 'left'));
    }

    public function test_administrator_can_update_partner_fields(): void
    {
        $admin = User::factory()->create();
        $silas = User::query()->where('email', 'admin@asfadvogados.com.br')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('content.team-members.update', ['user' => $silas, 'from' => 'socios']), [
                'name' => 'Silas Adauto',
                'role' => 'Especialista na proteção jurídica de empresas',
                'oab' => 'OAB 11111',
                'is_partner' => true,
                'partner_title' => 'SÓCIO-FUNDADOR',
                'bio' => 'Biografia atualizada do sócio fundador.',
                'photo_position' => 'right',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('content.team-members.edit', ['user' => $silas, 'from' => 'socios']));

        $silas->refresh();

        $this->assertSame('Biografia atualizada do sócio fundador.', $silas->bio);
        $this->assertSame('right', $silas->photo_position);
        $this->assertSame('SÓCIO-FUNDADOR', $silas->partner_title);
        $this->assertTrue($silas->is_partner);
    }

    public function test_administrator_can_upload_partner_photo(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $silas = User::query()->where('email', 'admin@asfadvogados.com.br')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('content.team-members.photo', $silas), [
                'photo' => UploadedFile::fake()->image('silas.jpg', 400, 500),
                'target' => 'partner_photo',
            ])
            ->assertSessionHasNoErrors();

        $silas->refresh();

        $this->assertStringStartsWith('/storage/socios/', (string) $silas->partner_photo);
        Storage::disk('public')->assertExists(substr((string) $silas->partner_photo, strlen('/storage/')));
    }

    public function test_administrator_can_add_a_partner(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('content.team-members.store', ['from' => 'socios']), [
                'name' => 'Marina Costa',
                'role' => 'Direito público',
                'oab' => 'OAB 55555',
                'is_partner' => true,
                'partner_title' => 'SÓCIA',
                'bio' => 'Biografia da nova sócia do escritório.',
                'photo_position' => 'left',
                'partnered_at' => '2026-01-15',
                'partner_photo' => UploadedFile::fake()->image('marina.jpg', 400, 500),
            ])
            ->assertSessionHasNoErrors();

        $partner = User::query()->where('name', 'Marina Costa')->firstOrFail();

        $this->assertTrue($partner->is_partner);
        $this->assertSame('SÓCIA', $partner->partner_title);
        $this->assertSame('Direito público', $partner->job_title);
        $this->assertSame('left', $partner->photo_position);
        $this->assertSame('2026-01-15', $partner->partnered_at?->toDateString());
        $this->assertStringStartsWith('/storage/socios/', (string) $partner->partner_photo);
    }

    public function test_administrator_can_promote_a_member_to_partner_using_team_photo(): void
    {
        $admin = User::factory()->create();
        $bruno = User::query()->where('email', 'equipe@asfadvogados.com.br')->firstOrFail();
        $teamPhoto = $bruno->photo;

        $this->actingAs($admin)
            ->put(route('content.team-members.update', $bruno), [
                'name' => 'Bruno Gabriel',
                'role' => 'Especialista em concursos públicos',
                'oab' => 'OAB 33333',
                'is_partner' => true,
                'partner_title' => 'SÓCIO',
                'bio' => 'Biografia do Bruno na seção de sócios.',
                'photo_position' => 'left',
                'partnered_at' => '2024-03-01',
            ])
            ->assertSessionHasNoErrors();

        $bruno->refresh();

        $this->assertTrue($bruno->is_partner);
        $this->assertSame('2024-03-01', $bruno->partnered_at?->toDateString());
        $this->assertNull($bruno->partner_photo);
        $this->assertSame($teamPhoto, $bruno->photo);

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('modules.socios.content.partners.2.name', 'Bruno Gabriel')
                ->where('modules.socios.content.partners.2.photo', $teamPhoto)
                ->where('modules.socios.content.partners.2.role', 'SÓCIO'));
    }

    public function test_administrator_can_remove_partner_status(): void
    {
        $admin = User::factory()->create();
        $silas = User::query()->where('email', 'admin@asfadvogados.com.br')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('content.team-members.update', $silas), [
                'name' => $silas->name,
                'role' => $silas->job_title,
                'oab' => $silas->oab,
                'is_partner' => false,
                'partner_title' => $silas->partner_title,
                'bio' => $silas->bio,
                'photo_position' => 'left',
            ])
            ->assertSessionHasNoErrors();

        $this->assertFalse($silas->refresh()->is_partner);
    }

    public function test_partner_requires_title_and_bio(): void
    {
        $admin = User::factory()->create();
        $bruno = User::query()->where('email', 'equipe@asfadvogados.com.br')->firstOrFail();

        $this->actingAs($admin)
            ->from(route('content.team-members.edit', $bruno))
            ->put(route('content.team-members.update', $bruno), [
                'name' => 'Bruno Gabriel',
                'role' => 'Especialista em concursos públicos',
                'oab' => 'OAB 33333',
                'is_partner' => true,
                'partner_title' => '',
                'bio' => '',
                'photo_position' => 'left',
            ])
            ->assertRedirect(route('content.team-members.edit', $bruno))
            ->assertSessionHasErrors(['partner_title', 'bio']);

        $this->assertFalse($bruno->refresh()->is_partner);
    }

    public function test_administrator_can_clear_partner_photo_to_reuse_team_photo(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $silas = User::query()->where('email', 'admin@asfadvogados.com.br')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('content.team-members.photo', $silas), [
                'photo' => UploadedFile::fake()->image('silas-socio.jpg', 400, 500),
                'target' => 'partner_photo',
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->post(route('content.team-members.photo', $silas), [
                'target' => 'partner_photo',
                'clear' => true,
            ])
            ->assertSessionHasNoErrors();

        $this->assertNull($silas->refresh()->partner_photo);
    }

    public function test_lawyer_cannot_edit_team_members(): void
    {
        $user = User::factory()->profile(UserProfile::ADVOGADO)->create();
        $bruno = User::query()->where('email', 'equipe@asfadvogados.com.br')->firstOrFail();

        $this->actingAs($user)
            ->get(route('content.team-members.edit', $bruno))
            ->assertForbidden();
    }
}
