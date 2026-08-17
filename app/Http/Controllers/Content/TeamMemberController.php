<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use App\Http\Requests\Content\ReorderTeamMembersRequest;
use App\Http\Requests\Content\SaveTeamMemberRequest;
use App\Http\Requests\Content\UploadSiteImageRequest;
use App\Models\SiteModule;
use App\Models\User;
use App\Support\SiteImage;
use App\Support\SitePeople;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TeamMemberController extends Controller
{
    public function create(Request $request): Response
    {
        abort_unless($request->user()?->canManageUsers(), 403);

        return Inertia::render('conteudo/EquipeMembro', [
            'member' => null,
            'equipe' => $this->equipeModule()->toEquipeForm(),
            'from' => $this->fromSection($request),
        ]);
    }

    public function store(SaveTeamMemberRequest $request): RedirectResponse
    {
        $user = SitePeople::addMember($request->safe()->only([
            'name',
            'role',
            'oab',
            'is_partner',
            'partnered_at',
            'partner_title',
            'bio',
            'photo_position',
        ]));

        if ($request->hasFile('photo')) {
            $user->photo = SiteImage::store($request->file('photo'), 'equipe/membros');
            $user->save();
        }

        if ($request->hasFile('partner_photo')) {
            $user->partner_photo = SiteImage::store($request->file('partner_photo'), 'socios');
            $user->save();
        }

        $message = $user->is_partner
            ? 'Sócio adicionado.'
            : 'Membro adicionado à equipe.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return $this->editRedirect($request, $user)->with('status', $message);
    }

    public function edit(Request $request, User $user): Response
    {
        abort_unless($request->user()?->canManageUsers(), 403);
        abort_if($user->isClient(), 404);

        return Inertia::render('conteudo/EquipeMembro', [
            'member' => SitePeople::memberForForm($user),
            'equipe' => $this->equipeModule()->toEquipeForm(),
            'from' => $this->fromSection($request),
        ]);
    }

    public function update(SaveTeamMemberRequest $request, User $user): RedirectResponse
    {
        abort_if($user->isClient(), 404);

        $photo = $user->photo;
        $partnerPhoto = $user->partner_photo;

        if ($request->hasFile('photo')) {
            $photo = SiteImage::store($request->file('photo'), 'equipe/membros', $user->photo);
        }

        if ($request->boolean('clear_partner_photo')) {
            SiteImage::deleteStored($user->partner_photo);
            $partnerPhoto = null;
        } elseif ($request->hasFile('partner_photo')) {
            $partnerPhoto = SiteImage::store($request->file('partner_photo'), 'socios', $user->partner_photo);
        }

        SitePeople::updateMember($user, [
            ...$request->safe()->only([
                'name',
                'role',
                'oab',
                'is_partner',
                'partnered_at',
                'partner_title',
                'bio',
                'photo_position',
            ]),
            'photo' => $photo,
            'partner_photo' => $partnerPhoto,
        ]);

        $message = 'Dados atualizados.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return $this->editRedirect($request, $user)->with('status', $message);
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()?->canManageUsers(), 403);
        abort_if($user->isClient() || $user->is_partner, 404);

        SitePeople::removeFromTeam($user);

        $message = 'Membro removido da seção "Nosso time".';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('content.site.edit', $this->equipeModule())->with('status', $message);
    }

    public function reorder(ReorderTeamMembersRequest $request): RedirectResponse
    {
        SitePeople::reorder($request->validated('ids'));

        return back();
    }

    public function updatePhoto(UploadSiteImageRequest $request, User $user): RedirectResponse
    {
        abort_if($user->isClient(), 404);

        $target = $request->validated('target') === 'partner_photo' ? 'partner_photo' : 'photo';

        if ($request->boolean('clear')) {
            abort_unless($target === 'partner_photo', 422);

            SiteImage::deleteStored($user->partner_photo);
            $user->partner_photo = null;
            $user->save();

            $message = 'A seção de sócios voltará a usar a foto da equipe.';

            Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

            return back()->with('status', $message);
        }

        $directory = $target === 'partner_photo' ? 'socios' : 'equipe/membros';

        $user->{$target} = SiteImage::store($request->file('photo'), $directory, $user->{$target});
        $user->save();

        $message = 'Foto atualizada.';

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return back()->with('status', $message);
    }

    protected function equipeModule(): SiteModule
    {
        return SiteModule::query()->where('slug', 'equipe')->firstOrFail();
    }

    protected function fromSection(Request $request): string
    {
        return $request->input('from', $request->query('from')) === 'socios'
            ? 'socios'
            : 'equipe';
    }

    protected function editRedirect(Request $request, User $user): RedirectResponse
    {
        $parameters = ['user' => $user];

        if ($this->fromSection($request) === 'socios') {
            $parameters['from'] = 'socios';
        }

        return to_route('content.team-members.edit', $parameters);
    }
}
