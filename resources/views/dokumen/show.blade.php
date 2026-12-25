@extends('layouts.app')

@section('title', 'Detail Dokumen')

@section('content')
    <h1>Detail Dokumen</h1>

    <section class="panel">
        <h2>{{ $dokumen->judul }}</h2>

        <dl>
            <dt>Kategori</dt>
            <dd>{{ $dokumen->kategori }}</dd>

            <dt>Owner</dt>
            <dd>{{ $dokumen->user->name }}</dd>

            <dt>Nama asli</dt>
            <dd>{{ $dokumen->original_name }}</dd>

            <dt>MIME</dt>
            <dd>{{ $dokumen->mime_type }}</dd>

            <dt>Ukuran</dt>
            <dd>{{ number_format($dokumen->size / 1024, 2) }} KB</dd>

            <dt>Disk</dt>
            <dd>{{ $dokumen->disk }} (privat)</dd>

            <dt>Path relatif</dt>
            <dd>{{ $dokumen->path }}</dd>

            <dt>Status file</dt>
            <dd>
                {{ \Illuminate\Support\Facades\Storage::disk($dokumen->disk)->exists($dokumen->path) ? 'Tersedia' : 'Tidak ditemukan' }}
            </dd>
        </dl>

        <div class="toolbar">
            @can('download', $dokumen)
                <a class="btn" href="{{ route('dokumen.download', $dokumen) }}">Download</a>
            @endcan

            @can('update', $dokumen)
                <a class="button secondary" href="{{ route('dokumen.edit', $dokumen) }}">Edit</a>
            @endcan

            @can('delete', $dokumen)
                <form method="POST" action="{{ route('dokumen.destroy', $dokumen) }}" onsubmit="return confirm('Hapus dokumen ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="danger">Hapus</button>
                </form>
            @endcan

            <a class="button secondary" href="{{ route('dokumen.index') }}">Kembali</a>
        </div>
    </section>

    <section class="panel">
        <h2>Lampiran</h2>

        @foreach ($errors->get('files.*') as $messages)
            @foreach ($messages as $message)
                <p class="error" role="alert">{{ $message }}</p>
            @endforeach
        @endforeach

        @can('update', $dokumen)
            <form method="POST" action="{{ route('lampiran.store', $dokumen) }}" enctype="multipart/form-data" style="display: grid; gap: 10px;">
                @csrf

                <label for="files">Upload beberapa lampiran</label>
                <input id="files" type="file" name="files[]" multiple required accept=".pdf,.jpg,.jpeg,.png">

                <small style="color: #64748b;">Maksimal 5 file sekali submit; masing-masing maksimal 5 MB.</small>

                @error('files')
                    <small class="error">{{ $message }}</small>
                @enderror

                <div>
                    <button>Upload lampiran</button>
                </div>
            </form>
        @endcan

        <ul class="attachments">
            @forelse($dokumen->lampirans as $lampiran)
                <li>
                    <span>{{ $lampiran->original_name }} ({{ number_format($lampiran->size / 1024, 1) }} KB)</span>

                    <a class="btn" href="{{ route('lampiran.download', [$dokumen, $lampiran]) }}">Download</a>

                    @can('update', $dokumen)
                        <form method="POST" action="{{ route('lampiran.destroy', [$dokumen, $lampiran]) }}" onsubmit="return confirm('Hapus lampiran?')">
                            @csrf
                            @method('DELETE')
                            <button class="danger">Hapus</button>
                        </form>
                    @endcan
                </li>
            @empty
                <li>Belum ada lampiran.</li>
            @endforelse
        </ul>
    </section>
@endsection
