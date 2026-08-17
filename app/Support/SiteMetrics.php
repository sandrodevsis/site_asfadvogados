<?php

namespace App\Support;

use App\Models\SiteMetricDaily;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class SiteMetrics
{
    public static function recordWelcomeVisit(?Request $request = null): void
    {
        $request ??= request();

        if (self::isBot($request)) {
            return;
        }

        self::increment(SiteMetricDaily::WELCOME_VISIT);
    }

    public static function recordLogin(): void
    {
        self::increment(SiteMetricDaily::LOGIN);
    }

    public static function increment(string $metric, ?CarbonInterface $date = null): void
    {
        $metricDate = ($date ?? now())->toDateString();

        $updated = SiteMetricDaily::query()
            ->whereDate('metric_date', $metricDate)
            ->where('metric', $metric)
            ->increment('count');

        if ($updated > 0) {
            return;
        }

        try {
            SiteMetricDaily::query()->create([
                'metric_date' => $metricDate,
                'metric' => $metric,
                'count' => 1,
            ]);
        } catch (UniqueConstraintViolationException) {
            SiteMetricDaily::query()
                ->whereDate('metric_date', $metricDate)
                ->where('metric', $metric)
                ->increment('count');
        }
    }

    public static function sum(string $metric, int $days = 30): int
    {
        $to = now()->startOfDay();
        $from = $to->copy()->subDays($days - 1);

        return (int) SiteMetricDaily::query()
            ->forMetric($metric)
            ->betweenDates($from, $to)
            ->sum('count');
    }

    public static function today(string $metric): int
    {
        return (int) SiteMetricDaily::query()
            ->forMetric($metric)
            ->whereDate('metric_date', now()->toDateString())
            ->value('count');
    }

    /**
     * Distinct authenticated users with a recent session.
     */
    public static function loggedInUsersCount(?int $withinMinutes = null): int
    {
        if (! Schema::hasTable('sessions')) {
            return 0;
        }

        $withinMinutes ??= (int) config('session.lifetime', 120);
        $threshold = now()->subMinutes($withinMinutes)->getTimestamp();

        return (int) DB::table('sessions')
            ->whereNotNull('user_id')
            ->where('last_activity', '>=', $threshold)
            ->selectRaw('count(distinct user_id) as aggregate')
            ->value('aggregate');
    }

    /**
     * @return list<array{date: string, label: string, count: int}>
     */
    public static function dailySeries(string $metric, int $days = 30): array
    {
        $to = now()->startOfDay();
        $from = $to->copy()->subDays($days - 1);

        $rows = SiteMetricDaily::query()
            ->forMetric($metric)
            ->betweenDates($from, $to)
            ->get(['metric_date', 'count'])
            ->keyBy(fn (SiteMetricDaily $row) => $row->metric_date->toDateString());

        $series = [];

        for ($day = $from->copy(); $day->lte($to); $day = $day->addDay()) {
            $key = $day->toDateString();

            $series[] = [
                'date' => $key,
                'label' => $day->locale('pt_BR')->isoFormat('DD/MM'),
                'count' => (int) ($rows->get($key)?->count ?? 0),
            ];
        }

        return $series;
    }

    /**
     * @return list<array{id: int, name: string, email: string, role_label: string, last_activity_at: string, last_activity_label: string}>
     */
    public static function loggedInUsers(?int $withinMinutes = null): array
    {
        if (! Schema::hasTable('sessions')) {
            return [];
        }

        $withinMinutes ??= (int) config('session.lifetime', 120);
        $threshold = now()->subMinutes($withinMinutes)->getTimestamp();

        /** @var Collection<int, object{user_id: int, last_activity: int}> $sessions */
        $sessions = DB::table('sessions')
            ->select('user_id', DB::raw('max(last_activity) as last_activity'))
            ->whereNotNull('user_id')
            ->where('last_activity', '>=', $threshold)
            ->groupBy('user_id')
            ->orderByDesc('last_activity')
            ->get();

        if ($sessions->isEmpty()) {
            return [];
        }

        $users = User::query()
            ->with('profile')
            ->whereIn('id', $sessions->pluck('user_id'))
            ->get()
            ->keyBy('id');

        return $sessions
            ->map(function (object $session) use ($users): ?array {
                /** @var User|null $user */
                $user = $users->get($session->user_id);

                if (! $user) {
                    return null;
                }

                $lastActivity = now()->setTimestamp((int) $session->last_activity);

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role_label' => $user->role_label,
                    'last_activity_at' => $lastActivity->toIso8601String(),
                    'last_activity_label' => $lastActivity->locale('pt_BR')->diffForHumans(),
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return list<array{label: string, value: string, hint: string, href?: string}>
     */
    public static function dashboardCards(int $activeUsers): array
    {
        $welcome30 = self::sum(SiteMetricDaily::WELCOME_VISIT, 30);
        $welcomeToday = self::today(SiteMetricDaily::WELCOME_VISIT);
        $logins30 = self::sum(SiteMetricDaily::LOGIN, 30);
        $loginsToday = self::today(SiteMetricDaily::LOGIN);
        $loggedIn = self::loggedInUsersCount();
        $lifetime = (int) config('session.lifetime', 120);

        return [
            [
                'label' => 'VISITAS (30 DIAS)',
                'value' => self::formatNumber($welcome30),
                'hint' => $welcomeToday === 1
                    ? '1 visita hoje'
                    : self::formatNumber($welcomeToday).' visitas hoje',
                'href' => route('dashboard.metrics'),
            ],
            [
                'label' => 'LOGINS (30 DIAS)',
                'value' => self::formatNumber($logins30),
                'hint' => $loginsToday === 1
                    ? '1 login hoje'
                    : self::formatNumber($loginsToday).' logins hoje',
            ],
            [
                'label' => 'USUÁRIOS LOGADOS',
                'value' => self::formatNumber($loggedIn),
                'hint' => $loggedIn === 1
                    ? "1 sessão ativa (últimos {$lifetime} min)"
                    : self::formatNumber($loggedIn)." sessões ativas (últimos {$lifetime} min)",
            ],
            [
                'label' => 'USUÁRIOS ATIVOS',
                'value' => self::formatNumber($activeUsers),
                'hint' => 'com acesso ao painel',
            ],
        ];
    }

    /**
     * @return array{
     *     summary: list<array{label: string, value: string, hint: string}>,
     *     visits: list<array{date: string, label: string, count: int}>,
     *     logins: list<array{date: string, label: string, count: int}>,
     *     logged_in_users: list<array{id: int, name: string, email: string, role_label: string, last_activity_at: string, last_activity_label: string}>,
     *     session_lifetime_minutes: int
     * }
     */
    public static function detailPayload(): array
    {
        $lifetime = (int) config('session.lifetime', 120);
        $loggedInUsers = self::loggedInUsers($lifetime);

        return [
            'summary' => [
                [
                    'label' => 'VISITAS (30 DIAS)',
                    'value' => self::formatNumber(self::sum(SiteMetricDaily::WELCOME_VISIT, 30)),
                    'hint' => self::formatNumber(self::today(SiteMetricDaily::WELCOME_VISIT)).' hoje',
                ],
                [
                    'label' => 'LOGINS (30 DIAS)',
                    'value' => self::formatNumber(self::sum(SiteMetricDaily::LOGIN, 30)),
                    'hint' => self::formatNumber(self::today(SiteMetricDaily::LOGIN)).' hoje',
                ],
                [
                    'label' => 'USUÁRIOS LOGADOS',
                    'value' => self::formatNumber(count($loggedInUsers)),
                    'hint' => "sessões ativas (últimos {$lifetime} min)",
                ],
            ],
            'visits' => self::dailySeries(SiteMetricDaily::WELCOME_VISIT, 30),
            'logins' => self::dailySeries(SiteMetricDaily::LOGIN, 30),
            'logged_in_users' => $loggedInUsers,
            'session_lifetime_minutes' => $lifetime,
        ];
    }

    public static function formatNumber(int $value): string
    {
        return number_format($value, 0, ',', '.');
    }

    private static function isBot(Request $request): bool
    {
        $ua = (string) $request->userAgent();

        if ($ua === '') {
            return false;
        }

        return (bool) preg_match(
            '/bot|crawl|spider|slurp|facebookexternalhit|preview|wget|curl|python-requests/i',
            $ua,
        );
    }
}
