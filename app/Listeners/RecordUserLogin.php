<?php

namespace App\Listeners;

use App\Support\SiteMetrics;
use Illuminate\Auth\Events\Login;

class RecordUserLogin
{
    public function handle(Login $event): void
    {
        SiteMetrics::recordLogin();
    }
}
