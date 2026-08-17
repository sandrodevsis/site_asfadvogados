<?php

use App\Http\Controllers\ArticlesController;
use App\Http\Controllers\Content\ArticleController;
use App\Http\Controllers\Content\SiteMaintenanceController;
use App\Http\Controllers\Content\SiteModuleController;
use App\Http\Controllers\Content\SiteAreaItemController;
use App\Http\Controllers\Content\SiteReviewController;
use App\Http\Controllers\Content\SiteValueController;
use App\Http\Controllers\Content\TeamMemberController;
use App\Http\Controllers\DashboardMetricsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Processos\CnjProcessoController;
use App\Http\Controllers\Settings\SiteSettingsController;
use App\Http\Middleware\EnsureSiteIsAvailable;
use Illuminate\Support\Facades\Route;

Route::middleware([EnsureSiteIsAvailable::class])->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/artigos', ArticlesController::class)->name('artigos');
});

Route::inertia('/manutencao', 'Manutencao')->name('manutencao');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', \App\Http\Controllers\DashboardController::class)->name('dashboard');
    Route::get('dashboard/metricas', DashboardMetricsController::class)->name('dashboard.metrics');

    Route::get('configuracoes', SiteSettingsController::class)
        ->name('settings.site');
    Route::get('conteudo/site', [SiteModuleController::class, 'index'])
        ->name('content.site.index');
    Route::put('conteudo/site/ordem', [SiteModuleController::class, 'reorder'])
        ->name('content.site.reorder');
    Route::put('conteudo/site/{site_module}/ordem', [SiteModuleController::class, 'updateSortOrder'])
        ->name('content.site.sort-order');
    Route::post('conteudo/site/manutencao', [SiteMaintenanceController::class, 'enable'])
        ->name('content.site.maintenance.enable');
    Route::delete('conteudo/site/manutencao', [SiteMaintenanceController::class, 'disable'])
        ->name('content.site.maintenance.disable');
    Route::post('conteudo/site/equipe/foto', [SiteModuleController::class, 'updateEquipePhoto'])
        ->name('content.equipe.photo');
    Route::put('conteudo/site/equipe/membros/ordem', [TeamMemberController::class, 'reorder'])
        ->name('content.team-members.reorder');
    Route::get('conteudo/site/equipe/membros/novo', [TeamMemberController::class, 'create'])
        ->name('content.team-members.create');
    Route::post('conteudo/site/equipe/membros', [TeamMemberController::class, 'store'])
        ->name('content.team-members.store');
    Route::get('conteudo/site/equipe/membros/{user}/editar', [TeamMemberController::class, 'edit'])
        ->name('content.team-members.edit');
    Route::post('conteudo/site/equipe/membros/{user}/foto', [TeamMemberController::class, 'updatePhoto'])
        ->name('content.team-members.photo');
    Route::put('conteudo/site/equipe/membros/{user}', [TeamMemberController::class, 'update'])
        ->name('content.team-members.update');
    Route::delete('conteudo/site/equipe/membros/{user}', [TeamMemberController::class, 'destroy'])
        ->name('content.team-members.destroy');
    Route::put('conteudo/site/areas/{tab}/itens/ordem', [SiteAreaItemController::class, 'reorder'])
        ->where('tab', '[a-z0-9-]+')
        ->name('content.site-area-items.reorder');
    Route::get('conteudo/site/areas/{tab}/itens/novo', [SiteAreaItemController::class, 'create'])
        ->where('tab', '[a-z0-9-]+')
        ->name('content.site-area-items.create');
    Route::post('conteudo/site/areas/{tab}/itens', [SiteAreaItemController::class, 'store'])
        ->where('tab', '[a-z0-9-]+')
        ->name('content.site-area-items.store');
    Route::get('conteudo/site/areas/{tab}/itens/{item}/editar', [SiteAreaItemController::class, 'edit'])
        ->where('tab', '[a-z0-9-]+')
        ->whereNumber('item')
        ->name('content.site-area-items.edit');
    Route::put('conteudo/site/areas/{tab}/itens/{item}', [SiteAreaItemController::class, 'update'])
        ->where('tab', '[a-z0-9-]+')
        ->whereNumber('item')
        ->name('content.site-area-items.update');
    Route::delete('conteudo/site/areas/{tab}/itens/{item}', [SiteAreaItemController::class, 'destroy'])
        ->where('tab', '[a-z0-9-]+')
        ->whereNumber('item')
        ->name('content.site-area-items.destroy');
    Route::put('conteudo/site/valores/itens/ordem', [SiteValueController::class, 'reorder'])
        ->name('content.site-values.reorder');
    Route::get('conteudo/site/valores/itens/novo', [SiteValueController::class, 'create'])
        ->name('content.site-values.create');
    Route::post('conteudo/site/valores/itens', [SiteValueController::class, 'store'])
        ->name('content.site-values.store');
    Route::get('conteudo/site/valores/itens/{valor}/editar', [SiteValueController::class, 'edit'])
        ->whereNumber('valor')
        ->name('content.site-values.edit');
    Route::put('conteudo/site/valores/itens/{valor}', [SiteValueController::class, 'update'])
        ->whereNumber('valor')
        ->name('content.site-values.update');
    Route::delete('conteudo/site/valores/itens/{valor}', [SiteValueController::class, 'destroy'])
        ->whereNumber('valor')
        ->name('content.site-values.destroy');
    Route::put('conteudo/site/avaliacoes/itens/ordem', [SiteReviewController::class, 'reorder'])
        ->name('content.site-reviews.reorder');
    Route::get('conteudo/site/avaliacoes/itens/novo', [SiteReviewController::class, 'create'])
        ->name('content.site-reviews.create');
    Route::post('conteudo/site/avaliacoes/itens', [SiteReviewController::class, 'store'])
        ->name('content.site-reviews.store');
    Route::get('conteudo/site/avaliacoes/itens/{avaliacao}/editar', [SiteReviewController::class, 'edit'])
        ->whereNumber('avaliacao')
        ->name('content.site-reviews.edit');
    Route::put('conteudo/site/avaliacoes/itens/{avaliacao}', [SiteReviewController::class, 'update'])
        ->whereNumber('avaliacao')
        ->name('content.site-reviews.update');
    Route::delete('conteudo/site/avaliacoes/itens/{avaliacao}', [SiteReviewController::class, 'destroy'])
        ->whereNumber('avaliacao')
        ->name('content.site-reviews.destroy');
    Route::get('conteudo/site/{site_module}/editar', [SiteModuleController::class, 'edit'])
        ->name('content.site.edit');
    Route::put('conteudo/site/{site_module}', [SiteModuleController::class, 'update'])
        ->name('content.site.update');
    Route::get('conteudo/artigos', [ArticleController::class, 'index'])
        ->name('content.articles.index');
    Route::get('conteudo/artigos/novo', [ArticleController::class, 'create'])
        ->name('content.articles.create');
    Route::post('conteudo/artigos', [ArticleController::class, 'store'])
        ->name('content.articles.store');
    Route::get('conteudo/artigos/{article}/editar', [ArticleController::class, 'edit'])
        ->name('content.articles.edit');
    Route::put('conteudo/artigos/{article}', [ArticleController::class, 'update'])
        ->name('content.articles.update');
    Route::delete('conteudo/artigos/{article}', [ArticleController::class, 'destroy'])
        ->name('content.articles.destroy');

    Route::get('usuarios', [\App\Http\Controllers\Users\UserController::class, 'index'])
        ->name('users.index');
    Route::get('usuarios/cadastrar', [\App\Http\Controllers\Users\RegisterUserController::class, 'create'])
        ->name('users.register');
    Route::post('usuarios/cadastrar', [\App\Http\Controllers\Users\RegisterUserController::class, 'store'])
        ->name('users.register.store');
    Route::get('usuarios/{user}/editar', [\App\Http\Controllers\Users\UserController::class, 'edit'])
        ->name('users.edit');
    Route::put('usuarios/{user}', [\App\Http\Controllers\Users\UserController::class, 'update'])
        ->name('users.update');

    Route::get('processos', [CnjProcessoController::class, 'index'])
        ->name('processos.index');
    Route::post('processos', [CnjProcessoController::class, 'store'])
        ->name('processos.store');
    Route::get('processos/{processo}', [CnjProcessoController::class, 'show'])
        ->where('processo', '[0-9.\-]+')
        ->name('processos.show');
});

require __DIR__.'/settings.php';
