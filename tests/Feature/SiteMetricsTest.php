<?php

namespace Tests\Feature;

use App\Models\SiteMetricDaily;
use App\Models\User;
use App\Support\SiteMetrics;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteMetricsTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_page_increments_visit_metric(): void
    {
        $this->get(route('home'))->assertOk();
        $this->get(route('home'))->assertOk();

        $this->assertSame(2, SiteMetrics::today(SiteMetricDaily::WELCOME_VISIT));
        $this->assertSame(2, SiteMetrics::sum(SiteMetricDaily::WELCOME_VISIT, 30));
    }

    public function test_welcome_bots_are_not_counted(): void
    {
        $this->withHeader('User-Agent', 'Googlebot/2.1')
            ->get(route('home'))
            ->assertOk();

        $this->assertSame(0, SiteMetrics::today(SiteMetricDaily::WELCOME_VISIT));
    }

    public function test_successful_login_increments_login_metric(): void
    {
        $user = User::query()->where('email', 'admin@asfadvogados.com.br')->firstOrFail();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect();

        $this->assertSame(1, SiteMetrics::today(SiteMetricDaily::LOGIN));
        $this->assertSame(1, SiteMetrics::sum(SiteMetricDaily::LOGIN, 30));
    }

    public function test_dashboard_shows_visit_and_login_stats(): void
    {
        SiteMetrics::increment(SiteMetricDaily::WELCOME_VISIT);
        SiteMetrics::increment(SiteMetricDaily::WELCOME_VISIT);
        SiteMetrics::increment(SiteMetricDaily::LOGIN);

        $user = User::factory()->create();
        $other = User::factory()->create();

        \Illuminate\Support\Facades\DB::table('sessions')->insert([
            [
                'id' => 'session-one',
                'user_id' => $user->id,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'PHPUnit',
                'payload' => '',
                'last_activity' => now()->timestamp,
            ],
            [
                'id' => 'session-two',
                'user_id' => $other->id,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'PHPUnit',
                'payload' => '',
                'last_activity' => now()->timestamp,
            ],
            [
                'id' => 'session-guest',
                'user_id' => null,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'PHPUnit',
                'payload' => '',
                'last_activity' => now()->timestamp,
            ],
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Dashboard')
                ->has('stats', 4)
                ->where('stats.0.label', 'VISITAS (30 DIAS)')
                ->where('stats.0.value', '2')
                ->where('stats.0.href', route('dashboard.metrics'))
                ->where('stats.1.label', 'LOGINS (30 DIAS)')
                ->where('stats.1.value', '1')
                ->where('stats.2.label', 'USUÁRIOS LOGADOS')
                ->where('stats.2.value', '2')
                ->where('stats.3.label', 'USUÁRIOS ATIVOS'));
    }

    public function test_administrator_can_view_metrics_page(): void
    {
        SiteMetrics::increment(SiteMetricDaily::WELCOME_VISIT);
        SiteMetrics::increment(SiteMetricDaily::LOGIN);

        $user = User::factory()->create();

        \Illuminate\Support\Facades\DB::table('sessions')->insert([
            'id' => 'metrics-session',
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
            'payload' => '',
            'last_activity' => now()->timestamp,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard.metrics'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('dashboard/Metricas')
                ->has('summary', 3)
                ->has('visits', 30)
                ->has('logins', 30)
                ->has('logged_in_users', 1)
                ->where('logged_in_users.0.id', $user->id)
                ->where('summary.0.label', 'VISITAS (30 DIAS)')
                ->where('summary.1.label', 'LOGINS (30 DIAS)')
                ->where('summary.2.label', 'USUÁRIOS LOGADOS'));
    }

    public function test_team_cannot_view_metrics_page(): void
    {
        $user = User::factory()->profile(\App\Models\UserProfile::ADVOGADO)->create();

        $this->actingAs($user)
            ->get(route('dashboard.metrics'))
            ->assertForbidden();
    }

    public function test_logged_in_users_count_ignores_expired_sessions(): void
    {
        $user = User::factory()->create();

        \Illuminate\Support\Facades\DB::table('sessions')->insert([
            'id' => 'expired-session',
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
            'payload' => '',
            'last_activity' => now()->subMinutes(200)->timestamp,
        ]);

        $this->assertSame(0, SiteMetrics::loggedInUsersCount(120));
    }
}
