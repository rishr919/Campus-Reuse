@extends('layouts.app')

@section('title', 'Profil ' . $profile->name . ' - CampusReuse')

@section('content')
    @if (session('success'))
        <div class="notice">{{ session('success') }}</div>
    @endif

    <div class="profile-page-heading">
        <div>
            <h1>Profil Pengguna</h1>
            <p class="muted">Informasi mahasiswa dan aktivitas berbagi di CampusReuse.</p>
        </div>
        @auth
            @if (auth()->id() === $profile->id)
                <a class="button secondary" href="{{ route('profile.edit') }}">Edit profil</a>
            @endif
        @endauth
    </div>

    <section class="profile-summary">
        <div class="profile-avatar">
            @if ($profile->profile_photo_path)
                <img src="{{ \Illuminate\Support\Facades\Storage::url($profile->profile_photo_path) }}" alt="Foto profil {{ $profile->name }}">
            @else
                {{ mb_strtoupper(mb_substr($profile->name, 0, 1)) }}
            @endif
        </div>
        <div class="profile-identity">
            <div class="profile-name-row">
                <h2>{{ $profile->name }}</h2>
                <span class="badge">Mahasiswa</span>
            </div>
            <p>{{ $profile->email }}</p>
            <strong>{{ $profile->campus ?: 'Informasi kampus belum ditambahkan' }}</strong>
            <p>
                {{ $profile->study_program ?: 'Program studi belum ditambahkan' }}
                <span aria-hidden="true"> · </span>
                Bergabung sejak {{ $profile->created_at->translatedFormat('F Y') }}
            </p>
        </div>
        <div class="profile-summary-stats">
            @if ($reviewCount > 0)
                <strong class="profile-average">{{ number_format((float) $averageRating, 1, ',', '.') }} / 5</strong>
                <span class="review-rating" aria-label="Rating {{ number_format((float) $averageRating, 1) }} dari 5">
                    @for ($star = 1; $star <= 5; $star++)
                        {{ $star <= round($averageRating) ? '★' : '☆' }}
                    @endfor
                </span>
            @else
                <strong class="profile-average">Belum ada rating</strong>
            @endif
            <span>{{ $reviewCount }} ulasan pengguna</span>
            <span><strong>{{ $activeListingCount }}</strong> barang aktif</span>
            <span>{{ $completedTransactionCount }} transaksi selesai</span>
        </div>
    </section>

    <section class="profile-section">
        <div class="profile-section-heading">
            <div>
                <h2>Barang yang ditawarkan</h2>
                <p class="muted">{{ $activeListingCount }} barang aktif · Dijual dan didonasikan</p>
            </div>
            @auth
                @if (auth()->id() === $profile->id)
                    <a class="button" href="{{ route('products.create') }}">Tawarkan barang</a>
                @endif
            @endauth
        </div>

        @if ($products->isNotEmpty())
            <div class="grid profile-products">
                @foreach ($products as $product)
                    <article class="card profile-product-card">
                        <div class="profile-product-image">
                            @if ($product->photos)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($product->photos[0]) }}" alt="Foto {{ $product->name }}">
                            @else
                                <span>Foto belum tersedia</span>
                            @endif
                        </div>
                        <div class="profile-product-body">
                            <div class="profile-product-meta">
                                <span class="badge">{{ ucfirst($product->offer_type ?: 'dijual') }}</span>
                                <span>{{ $product->campus_location ?: 'Lokasi tidak dicantumkan' }}</span>
                            </div>
                            <h3>{{ $product->name }}</h3>
                            <p>{{ $product->category }} · Kondisi {{ strtolower($product->condition) }}</p>
                            <div class="profile-product-price">
                                @if ($product->offer_type === 'donasi' || $product->price === null || (float) $product->price === 0.0)
                                    Gratis
                                @else
                                    Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                                @endif
                                @if ($product->status !== 'tersedia')
                                    <span class="badge status">{{ ucfirst($product->status) }}</span>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="pagination">{{ $products->links() }}</div>
        @else
            <div class="profile-empty">Pengguna ini belum menawarkan barang.</div>
        @endif
    </section>

    <section class="profile-section">
        <div class="profile-section-heading">
            <div>
                <h2>Riwayat transaksi</h2>
                <p class="muted">{{ $transactions->count() }} transaksi terbaru dari {{ $transactionCount }} transaksi</p>
            </div>
        </div>
        @if ($transactions->isNotEmpty())
            <div class="profile-table-wrap">
                <table class="profile-table">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Aktivitas</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $transaction)
                            @php
                                $isBuyer = $transaction->buyer_id === $profile->id;
                                $totalAmount = $transaction->total_amount ?? $transaction->product?->price;
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $transaction->product?->name ?? $transaction->product_name }}</strong>
                                    <span>{{ $isBuyer ? 'Penjual' : 'Pembeli' }}: {{ $isBuyer ? $transaction->seller->name : $transaction->buyer->name }}</span>
                                </td>
                                <td>{{ $isBuyer ? 'Pembelian' : 'Penjualan' }}</td>
                                <td>{{ $transaction->created_at->format('d M Y') }}</td>
                                <td>
                                    @if ($totalAmount === null || (float) $totalAmount === 0.0)
                                        Gratis
                                    @else
                                        Rp{{ number_format((float) $totalAmount, 0, ',', '.') }}
                                    @endif
                                </td>
                                <td><span class="badge status">{{ $transaction->status_label }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="profile-empty">Belum ada riwayat transaksi.</div>
        @endif
    </section>

    <section class="profile-section">
        <div class="profile-section-heading">
            <div>
                <h2>Rating dan ulasan</h2>
                <p class="muted">Ulasan dari mahasiswa yang pernah bertransaksi.</p>
            </div>
        </div>
        <div class="profile-reviews">
            <aside class="profile-rating-summary">
                @if ($reviewCount > 0)
                    <strong class="profile-average">{{ number_format((float) $averageRating, 1, ',', '.') }} / 5</strong>
                    <div class="review-rating" aria-label="Rating {{ number_format((float) $averageRating, 1) }} dari 5">
                        @for ($star = 1; $star <= 5; $star++)
                            {{ $star <= round($averageRating) ? '★' : '☆' }}
                        @endfor
                    </div>
                    <p>{{ $reviewCount }} ulasan pengguna</p>
                    <div class="rating-breakdown">
                        @for ($rating = 5; $rating >= 1; $rating--)
                            <div>
                                <span>{{ $rating }} bintang</span>
                                <span>{{ $ratingCounts[$rating] ?? 0 }}</span>
                            </div>
                        @endfor
                    </div>
                @else
                    <strong class="profile-average">Belum ada rating</strong>
                    <p>Belum ada ulasan dari pengguna yang bertransaksi.</p>
                @endif
            </aside>

            @if ($reviews->isNotEmpty())
                <div class="profile-review-list">
                    @foreach ($reviews as $review)
                        <article class="profile-review-card">
                            <div class="profile-review-heading">
                                <strong>{{ $review->reviewer->name }}</strong>
                                <time datetime="{{ $review->created_at->toDateString() }}">{{ $review->created_at->format('d M Y') }}</time>
                            </div>
                            <div class="profile-review-stars" aria-label="Rating {{ $review->rating }} dari 5">
                                @for ($star = 1; $star <= 5; $star++)
                                    {{ $star <= $review->rating ? '★' : '☆' }}
                                @endfor
                                <span>{{ $review->rating }} / 5</span>
                            </div>
                            @if ($review->comment)
                                <p>{{ $review->comment }}</p>
                            @endif
                            @if ($review->transaction)
                                @php
                                    $reviewIsPurchase = $review->reviewer_id === $review->transaction->buyer_id;
                                @endphp
                                <span class="muted">
                                    {{ $reviewIsPurchase ? 'Pembelian' : 'Penjualan' }}
                                    · {{ $review->transaction->product?->name ?? $review->transaction->product_name }}
                                </span>
                            @endif
                        </article>
                    @endforeach
                </div>
            @else
                <div class="profile-empty">Pengguna ini belum menerima ulasan.</div>
            @endif
        </div>
    </section>
@endsection
