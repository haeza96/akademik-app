@extends('layouts.app')

@section('title', 'Foto Profil')

@section('content')
    <h1>Foto Profil</h1>

    <section class="panel">
        @php($fotoUrl = $user->foto_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->foto_path) ? route('foto.show', ['filename' => basename($user->foto_path)]) : asset('images/default-avatar.svg'))

        <img class="avatar" id="preview" src="{{ $fotoUrl }}" alt="Foto profil">

        <form method="POST" action="{{ route('foto.update') }}" enctype="multipart/form-data" style="display: grid; gap: 12px; max-width: 420px;">
            @csrf
            @method('PATCH')

            <label for="foto">Pilih foto baru</label>
            <input id="foto" type="file" name="foto" accept="image/jpeg,image/png,image/webp" required>

            <small style="color: #64748b;">JPG, PNG, WebP; maksimal 2 MB; minimal 300 × 300 piksel. Foto disimpan pada disk public dan dapat diakses tanpa login.</small>

            @error('foto')
                <small class="error">{{ $message }}</small>
            @enderror

            <div>
                <button>Perbarui foto</button>
            </div>
        </form>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/document-manager.js') }}" defer></script>
@endpush
