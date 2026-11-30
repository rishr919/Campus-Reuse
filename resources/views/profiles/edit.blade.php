@extends('layouts.app')

@section('title', 'Edit Profil - CampusReuse')

@section('content')
    <section class="form-card">
        <h1>Edit Profil</h1>
        <p class="muted">Perbarui informasi yang ditampilkan pada profil publikmu.</p>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @if ($profile->profile_photo_path)
                <div class="field">
                    <label>Foto profil saat ini</label>
                    <div class="profile-avatar">
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($profile->profile_photo_path) }}" alt="Foto profil {{ $profile->name }}">
                    </div>
                </div>
            @endif

            <div class="field">
                <label for="name">Nama</label>
                <input id="name" name="name" value="{{ old('name', $profile->name) }}" maxlength="255" required>
                @error('name') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $profile->email) }}" maxlength="255" required>
                @error('email') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label for="campus">Kampus</label>
                <input id="campus" name="campus" value="{{ old('campus', $profile->campus) }}" maxlength="150" placeholder="Contoh: Kampus Utama">
                @error('campus') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label for="study_program">Program studi</label>
                <input id="study_program" name="study_program" value="{{ old('study_program', $profile->study_program) }}" maxlength="150" placeholder="Contoh: Teknik Informatika">
                @error('study_program') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="field">
                <label for="profile_photo">Foto profil (JPG, PNG, atau WEBP; maks. 5 MB)</label>
                <input id="profile_photo" name="profile_photo" type="file" accept=".jpg,.jpeg,.png,.webp">
                @error('profile_photo') <span class="error">{{ $message }}</span> @enderror
            </div>
            <div class="form-actions">
                <button class="button" type="submit">Simpan Profil</button>
                <a class="button secondary" href="{{ route('users.show', $profile) }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
