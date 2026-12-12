<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminInvitation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class InvitationController extends Controller
{
    public function store(Request $request)
    {
        $request->merge(['invite_email' => strtolower(trim((string) $request->input('invite_email')))]);
        $data = $request->validate(
            ['invite_email' => ['required', 'email', 'max:255', 'unique:users,email']],
            ['invite_email.unique' => 'That person already has an account.'],
            ['invite_email' => 'email'],
        );

        $invitation = AdminInvitation::firstOrNew(['email' => $data['invite_email']]);
        $invitation->fill(['invited_by' => $request->user()->id, 'accepted_at' => null])->send();

        return redirect()->route('admin.users.index')->with('ok', "Invitation queued for {$invitation->email}.");
    }

    public function resend(AdminInvitation $invitation)
    {
        abort_if($invitation->accepted_at, 409);
        $invitation->send();

        return back()->with('ok', "New link queued for {$invitation->email}.");
    }

    public function destroy(AdminInvitation $invitation)
    {
        abort_if($invitation->accepted_at, 409);
        $invitation->delete();

        return back()->with('ok', 'Invitation revoked.');
    }

    // The two methods below are public: the secret token is the permission.
    public function show(string $token)
    {
        $invitation = AdminInvitation::findByToken($token);

        return response()
            ->view('admin.invitations.accept', [
                'token' => $token,
                'invitation' => $invitation?->status() === 'Pending' ? $invitation : null,
            ])
            ->header('Referrer-Policy', 'no-referrer')
            ->header('Cache-Control', 'no-store');
    }

    public function accept(Request $request, string $token)
    {
        $invitation = AdminInvitation::findByToken($token);
        abort_unless($invitation?->status() === 'Pending', 403);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'password' => ['required', 'confirmed', Password::min(12)],
        ]);

        $user = DB::transaction(function () use ($invitation, $data) {
            $locked = AdminInvitation::lockForUpdate()->find($invitation->id);
            abort_unless($locked?->status() === 'Pending' && ! User::where('email', $locked->email)->exists(), 403);

            // The email comes from the invitation, never from the form.
            $user = new User($data + ['email' => $locked->email]);
            $user->is_admin = true;
            $user->email_verified_at = now();
            $user->save();
            $locked->update(['accepted_at' => now()]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }
}
