<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(User $user): View
    {
        $products = $user->products()->latest()->paginate(6);
        $transactions = Transaction::query()
            ->with(['product', 'buyer', 'seller'])
            ->where(fn ($query) => $query->where('buyer_id', $user->id)->orWhere('seller_id', $user->id))
            ->latest()
            ->limit(10)
            ->get();
        $reviews = $user->reviewsReceived()
            ->with(['reviewer', 'transaction.product'])
            ->latest()
            ->limit(10)
            ->get();
        $reviewCount = $user->reviewsReceived()->count();
        $ratingCounts = $user->reviewsReceived()
            ->selectRaw('rating, count(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');
        $transactionQuery = Transaction::query()
            ->where(fn ($query) => $query->where('buyer_id', $user->id)->orWhere('seller_id', $user->id));

        return view('profiles.show', [
            'profile' => $user,
            'products' => $products,
            'transactions' => $transactions,
            'reviews' => $reviews,
            'averageRating' => $user->reviewsReceived()->avg('rating'),
            'reviewCount' => $reviewCount,
            'ratingCounts' => $ratingCounts,
            'activeListingCount' => $user->products()->where('status', 'tersedia')->count(),
            'transactionCount' => (clone $transactionQuery)->count(),
            'completedTransactionCount' => (clone $transactionQuery)->where('status', 'selesai')->count(),
        ]);
    }

    public function edit(Request $request): View
    {
        return view('profiles.edit', ['profile' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'campus' => ['nullable', 'string', 'max:150'],
            'study_program' => ['nullable', 'string', 'max:150'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $oldPhoto = $user->profile_photo_path;
        unset($validated['profile_photo']);

        if ($request->hasFile('profile_photo')) {
            $validated['profile_photo_path'] = $request->file('profile_photo')->store('profile-photos/'.$user->id, 'public');
        }

        $user->update($validated);

        if ($oldPhoto && isset($validated['profile_photo_path'])) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()->route('users.show', $user)->with('success', 'Profil berhasil diperbarui.');
    }
}
