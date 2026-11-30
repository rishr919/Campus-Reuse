@extends('layouts.app')

@section('title', 'Permintaan Barang - CampusReuse')

@section('content')
    <section class="catalog-panel">
        <div class="page-heading">
            <div>
                <h1>Permintaan Barang</h1>
                <p class="muted">Kelola permintaan masuk dan permintaan yang kamu ajukan.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="notice">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="notice error">{{ $errors->first() }}</div>
        @endif

        <h2 class="transaction-section-title">Permintaan Masuk</h2>
        <div class="transaction-list">
            @forelse ($incoming as $transaction)
                <article class="transaction-card">
                    <div>
                        <h3>{{ $transaction->product_name }}</h3>
                        <p class="muted">Pemohon: {{ $transaction->buyer->name }}</p>
                        <span class="badge status">{{ $transaction->status_label }}</span>
                    </div>
                    @if ($transaction->status === 'diminta')
                        <div class="listing-actions">
                            <form method="POST" action="{{ route('transactions.accept', $transaction) }}">
                                @csrf
                                @method('PATCH')
                                <button class="button" type="submit">Terima</button>
                            </form>
                            <form method="POST" action="{{ route('transactions.reject', $transaction) }}">
                                @csrf
                                @method('PATCH')
                                <button class="button secondary" type="submit">Tolak</button>
                            </form>
                        </div>
                    @endif
                    @if (in_array($transaction->status, ['dipesan', 'direservasi']))
                        <form method="POST" action="{{ route('transactions.handover', $transaction) }}">
                            @csrf
                            @method('PATCH')
                            <button class="button" type="submit">Mulai Serah Terima</button>
                        </form>
                    @elseif ($transaction->status === 'menunggu_serah_terima')
                        <form method="POST" action="{{ route('transactions.complete', $transaction) }}">
                            @csrf
                            @method('PATCH')
                            <button class="button" type="submit">Selesaikan Transaksi</button>
                        </form>
                    @endif
                </article>
            @empty
                <div class="profile-empty">Belum ada permintaan masuk.</div>
            @endforelse
        </div>

        <h2 class="transaction-section-title">Permintaan Saya</h2>
        <div class="transaction-list">
            @forelse ($outgoing as $transaction)
                <article class="transaction-card">
                    <div>
                        <h3>{{ $transaction->product_name }}</h3>
                        <p class="muted">Pemilik: {{ $transaction->seller->name }}</p>
                        <span class="badge status">{{ $transaction->status_label }}</span>
                    </div>
                    <div class="listing-actions">
                        @if (in_array($transaction->status, ['diminta', 'diterima', 'dipesan', 'direservasi', 'menunggu_serah_terima']))
                            <form method="POST" action="{{ route('transactions.cancel', $transaction) }}">
                                @csrf
                                @method('PATCH')
                                <button class="button secondary" type="submit">Batalkan</button>
                            </form>
                        @endif
                        @if ($transaction->status === 'diterima')
                            <form method="POST" action="{{ route('transactions.reserve', $transaction) }}">
                                @csrf
                                @method('PATCH')
                                <button class="button" type="submit">Reservasi Barang</button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="profile-empty">Kamu belum mengajukan permintaan barang.</div>
            @endforelse
        </div>
    </section>
@endsection
