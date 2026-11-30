<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form (read-only SIAKAD view for non-super_admin roles).
     */
    public function edit(Request $request): View
    {
        $user = $request->user()->loadMissing('department.faculty');

        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update the user's profile information (Strictly Super Admin local account only).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        if ($request->user()->role !== 'super_admin') {
            abort(403, 'Data profil civitas akademik disinkronkan otomatis dari Portal Akademik.');
        }

        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Disable self-service account deletion to protect academic records and institutional integrity.
     */
    public function destroy(Request $request): RedirectResponse
    {
        abort(403, 'Penghapusan akun mandiri dinonaktifkan untuk menjaga integritas data akademik.');
    }
}
