@extends('layouts.app')

@section('title', 'Dokumen Akademik')

@section('content')
    <div class="page-heading" style="margin-top: 0; margin-bottom: 16px;">
        <h1 style="margin: 0;">Dokumen Akademik</h1>
        <a class="btn" href="{{ route('dokumen.create') }}">Upload Dokumen</a>
    </div>

    <section class="panel">
        <form method="GET" class="filter-form">
            <label>Cari dokumen
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Judul atau nama file...">
            </label>
            <label>Kategori
                <select name="kategori">
                    <option value="">Semua kategori</option>
                    @foreach (\App\Models\Dokumen::KATEGORI as $kat)
                        <option value="{{ $kat }}" @selected(request('kategori') === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
            </label>
            <div style="display: flex; align-items: flex-end; gap: 8px;">
                <button type="submit">Cari</button>
                <a class="button secondary" href="{{ route('dokumen.index') }}">Reset</a>
            </div>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>File</th>
                        <th>Ukuran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($dokumens as $dokumen)
                    <tr>
                        <td><a href="{{ route('dokumen.show', $dokumen) }}">{{ $dokumen->judul }}</a></td>
                        <td>{{ $dokumen->kategori }}</td>
                        <td>{{ $dokumen->original_name }}</td>
                        <td>{{ number_format($dokumen->size / 1024, 1) }} KB</td>
                        <td class="actions">
                            <a class="button secondary" href="{{ route('dokumen.show', $dokumen) }}">Detail</a>
                            @can('download', $dokumen)
                                <a class="btn" href="{{ route('dokumen.download', $dokumen) }}">Download</a>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada dokumen.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 14px;">
            {{ $dokumens->links() }}
        </div>
    </section>
@endsection
