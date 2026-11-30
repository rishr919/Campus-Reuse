<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $incoming = Transaction::with(['product', 'buyer'])
            ->where('seller_id', $request->user()->id)
            ->latest()
            ->get();

        $outgoing = Transaction::with(['product', 'seller'])
            ->where('buyer_id', $request->user()->id)
            ->latest()
            ->get();

        return view('transactions.index', compact('incoming', 'outgoing'));
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $user = $request->user();

        if ($product->user_id === $user->id) {
            abort(403, 'Pemilik barang tidak dapat mengajukan permintaan untuk barang sendiri.');
        }

        DB::transaction(function () use ($product, $user) {
            $lockedProduct = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();

            if ($lockedProduct->status !== 'tersedia') {
                throw ValidationException::withMessages([
                    'request' => 'Barang ini sudah tidak tersedia untuk permintaan baru.',
                ]);
            }

            $activeStatuses = ['diminta', 'diterima', 'dipesan', 'direservasi', 'menunggu_serah_terima'];
            $alreadyRequested = Transaction::where('product_id', $lockedProduct->id)
                ->where('buyer_id', $user->id)
                ->whereIn('status', $activeStatuses)
                ->exists();

            if ($alreadyRequested) {
                throw ValidationException::withMessages([
                    'request' => 'Permintaan aktif untuk barang ini sudah ada.',
                ]);
            }

            $alreadyReserved = Transaction::where('product_id', $lockedProduct->id)
                ->whereIn('status', ['dipesan', 'direservasi', 'menunggu_serah_terima'])
                ->exists();

            if ($alreadyReserved) {
                throw ValidationException::withMessages([
                    'request' => 'Barang ini sudah dipesan oleh mahasiswa lain.',
                ]);
            }

            Transaction::create([
                'product_id' => $lockedProduct->id,
                'product_name' => $lockedProduct->name,
                'buyer_id' => $user->id,
                'seller_id' => $lockedProduct->user_id,
                'status' => 'diminta',
            ]);
        });

        return back()->with('success', 'Permintaan barang berhasil diajukan.');
    }

    public function cancel(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_unless($transaction->buyer_id === $request->user()->id, 403);
        abort_unless(in_array($transaction->status, ['diminta', 'diterima', 'dipesan', 'direservasi', 'menunggu_serah_terima'], true), 422);

        DB::transaction(function () use ($transaction) {
            $lockedTransaction = Transaction::whereKey($transaction->id)->lockForUpdate()->firstOrFail();
            $reservedStatus = in_array($lockedTransaction->status, ['dipesan', 'direservasi', 'menunggu_serah_terima'], true);
            $lockedTransaction->update(['status' => 'dibatalkan']);

            if ($lockedTransaction->product_id && $reservedStatus) {
                Product::whereKey($lockedTransaction->product_id)->update(['status' => 'tersedia']);
            }
        });

        return back()->with('success', 'Permintaan berhasil dibatalkan.');
    }

    public function accept(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_unless($transaction->seller_id === $request->user()->id, 403);
        abort_unless($transaction->status === 'diminta', 422);

        $transaction->update(['status' => 'diterima']);

        return back()->with('success', 'Permintaan diterima. Pembeli dapat melanjutkan reservasi.');
    }

    public function reject(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_unless($transaction->seller_id === $request->user()->id, 403);
        abort_unless($transaction->status === 'diminta', 422);

        $transaction->update(['status' => 'ditolak']);

        return back()->with('success', 'Permintaan ditolak.');
    }

    public function reserve(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_unless($transaction->buyer_id === $request->user()->id, 403);

        DB::transaction(function () use ($transaction) {
            $lockedTransaction = Transaction::whereKey($transaction->id)->lockForUpdate()->firstOrFail();

            if ($lockedTransaction->status !== 'diterima') {
                throw ValidationException::withMessages([
                    'reservation' => 'Permintaan belum disetujui atau reservasi sudah tidak aktif.',
                ]);
            }

            $lockedProduct = Product::whereKey($lockedTransaction->product_id)->lockForUpdate()->firstOrFail();
            if ($lockedProduct->status !== 'tersedia') {
                throw ValidationException::withMessages([
                    'reservation' => 'Barang sudah dipesan oleh mahasiswa lain.',
                ]);
            }

            $alreadyReserved = Transaction::where('product_id', $lockedProduct->id)
                ->whereIn('status', ['dipesan', 'direservasi', 'menunggu_serah_terima'])
                ->exists();

            if ($alreadyReserved) {
                throw ValidationException::withMessages([
                    'reservation' => 'Barang sudah dipesan oleh mahasiswa lain.',
                ]);
            }

            $lockedTransaction->update(['status' => 'direservasi']);
            $lockedProduct->update(['status' => 'dipesan']);
        });

        return back()->with('success', 'Barang berhasil direservasi.');
    }

    public function waitingForHandover(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_unless($transaction->seller_id === $request->user()->id, 403);
        abort_unless(in_array($transaction->status, ['dipesan', 'direservasi'], true), 422);

        $transaction->update(['status' => 'menunggu_serah_terima']);

        return back()->with('success', 'Transaksi dipindahkan ke tahap menunggu serah terima.');
    }

    public function complete(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_unless($transaction->seller_id === $request->user()->id, 403);
        abort_unless(in_array($transaction->status, ['dipesan', 'direservasi', 'menunggu_serah_terima'], true), 422);

        DB::transaction(function () use ($transaction) {
            $lockedTransaction = Transaction::whereKey($transaction->id)->lockForUpdate()->firstOrFail();
            $lockedTransaction->update([
                'status' => 'selesai',
                'handover_at' => now(),
                'total_amount' => $lockedTransaction->product?->price,
            ]);

            if ($lockedTransaction->product_id) {
                Product::whereKey($lockedTransaction->product_id)->update(['status' => 'selesai']);
            }
        });

        return back()->with('success', 'Transaksi berhasil diselesaikan.');
    }
}
