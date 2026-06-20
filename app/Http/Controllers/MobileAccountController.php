<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class MobileAccountController extends Controller
{
    /**
     * GET /api/mobile/account
     * Returns the authenticated user's full info + student profile.
     */
    public function show(Request $request)
    {
        $user    = $request->user()->load('studentProfile');
        $profile = $user->studentProfile;

        return response()->json([
            'success' => true,
            'user' => [
                'id'         => $user->id,
                'name'       => $user->name,
                'email'      => $user->email,
                'role'       => $user->role,
                'avatar_url' => $user->avatar_path
                    ? rtrim(request()->root(), '/') . '/storage/' . $user->avatar_path
                    : null,
                'created_at' => $user->created_at?->toISOString(),
            ],
            'profile' => $profile ? [
                'first_name'       => $profile->first_name,
                'last_name'        => $profile->last_name,
                'massar_code'      => $profile->massar_code,
                'cin'              => $profile->cin,
                'birth_date'       => $profile->birth_date,
                'birth_place'      => $profile->birth_place,
                'phone'            => $profile->phone,
                'address'          => $profile->address,
                'city'             => $profile->city,
                'chosen_track'     => $profile->chosen_track,
                'previous_school'  => $profile->previous_school,
                'bac_year'         => $profile->bac_year,
                'bac_grade'        => $profile->bac_grade,
            ] : null,
        ]);
    }

    /**
     * POST /api/mobile/account/change-password
     * Body: { current_password, new_password, new_password_confirmation }
     */
    public function changePassword(Request $request)
    {
        $data = $request->validate([
            'current_password'          => 'required|string',
            'new_password'              => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($data['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Le mot de passe actuel est incorrect.',
            ], 422);
        }

        $user->update(['password' => Hash::make($data['new_password'])]);

        // Revoke all other tokens for security
        $user->tokens()->where('id', '!=', $request->user()->currentAccessToken()->id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mot de passe modifié avec succès.',
        ]);
    }

    /**
     * POST /api/mobile/account/avatar
     * multipart/form-data: avatar (jpeg|png|jpg|gif|webp) max 2 MB
     */
    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|file|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $user = $request->user();

        // Delete old avatar if exists
        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $path = $request->file('avatar')->store(
            'avatars/' . $user->id,
            'public'
        );

        $user->update(['avatar_path' => $path]);

        return response()->json([
            'success'    => true,
            'message'    => 'Photo de profil mise à jour.',
            'avatar_url' => rtrim(request()->root(), '/') . '/storage/' . $path,
        ]);
    }

    /**
     * DELETE /api/mobile/account/avatar
     * Remove the current avatar.
     */
    public function deleteAvatar(Request $request)
    {
        $user = $request->user();
        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
            $user->update(['avatar_path' => null]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Photo de profil supprimée.',
        ]);
    }
}
