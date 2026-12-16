<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpsertUserProfileRequest;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserProfileController extends Controller
{
    /**
     * Show the Master Portfolio personal profile form.
     */
    public function edit(Request $request): View
    {
        $user = $this->resolveUser($request);

        $profile = $user->profile ?? new UserProfile([
            'full_name' => $user->name,
            'email' => $user->email,
        ]);

        return view('master-portfolio.profile', [
            'user' => $user,
            'profile' => $profile,
            'isLocalPreviewUser' => $request->user() === null,
        ]);
    }

    /**
     * Create or update the authenticated user's personal profile.
     */
    public function update(UpsertUserProfileRequest $request): RedirectResponse
    {
        $user = $this->resolveUser($request);
        $existingProfile = $user->profile;

        $attributes = $request->safe()->except(['photo', 'remove_photo']);
        $removePhoto = $request->boolean('remove_photo');
        $oldPhotoPath = $existingProfile?->photo_path;
        $newPhotoPath = null;

        if ($request->hasFile('photo')) {
            $newPhotoPath = Storage::disk('local')->putFile(
                "profile-photos/{$user->id}",
                $request->file('photo'),
            );

            if ($newPhotoPath === false) {
                return back()
                    ->withInput()
                    ->withErrors(['photo' => 'Gagal menyimpan foto profil. Silakan coba lagi.']);
            }

            $attributes['photo_path'] = $newPhotoPath;
        } elseif ($removePhoto) {
            $attributes['photo_path'] = null;
        }

        try {
            DB::transaction(function () use ($user, $attributes): void {
                UserProfile::query()->updateOrCreate(
                    ['user_id' => $user->id],
                    $attributes,
                );
            });
        } catch (\Throwable $exception) {
            if ($newPhotoPath !== null) {
                Storage::disk('local')->delete($newPhotoPath);
            }

            throw $exception;
        }

        if ($oldPhotoPath !== null && ($newPhotoPath !== null || $removePhoto) && $oldPhotoPath !== $newPhotoPath) {
            Storage::disk('local')->delete($oldPhotoPath);
        }

        return redirect()
            ->route('master-portfolio.profile.edit')
            ->with('status', 'Data diri berhasil disimpan ke Master Portfolio.');
    }

    /**
     * Stream the user's private profile photo securely.
     */
    public function photo(Request $request): StreamedResponse
    {
        $user = $this->resolveUser($request);
        $profile = $user->profile;

        if ($profile === null || ! $profile->photo_path || ! Storage::disk('local')->exists($profile->photo_path)) {
            abort(404);
        }

        return Storage::disk('local')->response(
            $profile->photo_path,
            null,
            ['Cache-Control' => 'private, no-store, max-age=0'],
        );
    }

    /**
     * Remove the user's stored profile photo.
     */
    public function destroyPhoto(Request $request): RedirectResponse
    {
        $user = $this->resolveUser($request);
        $profile = $user->profile;

        if ($profile !== null && $profile->photo_path) {
            $oldPath = $profile->photo_path;
            $profile->forceFill(['photo_path' => null])->save();
            Storage::disk('local')->delete($oldPath);
        }

        return redirect()
            ->route('master-portfolio.profile.edit')
            ->with('status', 'Foto profil berhasil dihapus.');
    }

    /**
     * Resolve the authenticated user, with a local-only fallback while auth routes are built separately.
     */
    private function resolveUser(Request $request): User
    {
        if ($request->user() instanceof User) {
            return $request->user();
        }

        if (app()->environment('local')) {
            return User::query()->first() ?? User::query()->create([
                'name' => 'Pengguna Demo',
                'email' => 'demo@portocv.local',
                'password' => Hash::make(Str::random(32)),
            ]);
        }

        abort(401, 'Silakan login terlebih dahulu untuk mengakses Master Portfolio.');
    }
}
