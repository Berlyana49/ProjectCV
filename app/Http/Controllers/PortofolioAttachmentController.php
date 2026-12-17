<?php

namespace App\Http\Controllers;

use App\Models\PortofolioAttachment;
use App\Support\PortfolioUserResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PortofolioAttachmentController extends Controller
{
    /**
     * Download/view a private portfolio attachment strictly for its owner.
     */
    public function show(Request $request, PortofolioAttachment $attachment): StreamedResponse
    {
        $user = PortfolioUserResolver::resolve($request);
        $this->authorizeAttachmentOwner($user->id, $attachment);

        if (! Storage::disk('local')->exists($attachment->file_path)) {
            abort(404);
        }

        return Storage::disk('local')->response(
            $attachment->file_path,
            $attachment->file_name,
            ['Cache-Control' => 'private, no-store, max-age=0'],
        );
    }

    /**
     * Toggle whether an attachment is deliberately marked shareable on public CVs.
     */
    public function toggleVisibility(Request $request, PortofolioAttachment $attachment): RedirectResponse
    {
        $user = PortfolioUserResolver::resolve($request);
        $this->authorizeAttachmentOwner($user->id, $attachment);

        $newState = ! $attachment->is_public;
        $attachment->forceFill(['is_public' => $newState])->save();

        $message = $newState
            ? "Lampiran \"{$attachment->file_name}\" diizinkan tampil saat dibagikan."
            : "Lampiran \"{$attachment->file_name}\" dikembalikan ke status Privat.";

        return back()->with('status', $message);
    }

    /**
     * Delete a portfolio attachment and remove its file from private storage.
     */
    public function destroy(Request $request, PortofolioAttachment $attachment): RedirectResponse
    {
        $user = PortfolioUserResolver::resolve($request);
        $this->authorizeAttachmentOwner($user->id, $attachment);

        $fileName = $attachment->file_name;
        $filePath = $attachment->file_path;

        $attachment->delete();
        Storage::disk('local')->delete($filePath);

        return back()->with('status', "Lampiran \"{$fileName}\" berhasil dihapus.");
    }

    private function authorizeAttachmentOwner(int $userId, PortofolioAttachment $attachment): void
    {
        if ((int) $attachment->user_id !== $userId) {
            abort(403, 'Anda tidak berhak mengakses lampiran milik akun lain.');
        }
    }
}
