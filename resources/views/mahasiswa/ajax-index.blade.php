@extends('layouts.app')

@section('title', 'Mahasiswa AJAX')

@section('content')
    <h1>Mahasiswa AJAX</h1>
    <p id="statusAjax" role="status"></p>

    <fieldset id="panelAjax" style="border:0;padding:0;margin:0;min-width:0">
        <section class="panel">
            <legend id="judulForm" style="font-weight: 600; margin-bottom: 12px;">Tambah mahasiswa</legend>
            <form id="formAjax" action="{{ route('mahasiswa-ajax.index') }}" method="post" novalidate>
                @csrf
                <div class="filter-form">
                    @foreach (['nim'=>'NIM', 'nama'=>'Nama', 'email'=>'Email', 'telepon'=>'Telepon', 'prodi'=>'Program studi', 'semester'=>'Semester'] as $key => $label)
                        <label>{{ $label }}
                            <input name="{{ $key }}" required aria-describedby="error-{{ $key }}"
                                   type="{{ ['email'=>'email', 'semester'=>'number', 'telepon'=>'tel'][$key] ?? 'text' }}"
                                   @if ($key === 'prodi') list="daftarProdi" @endif>
                            <small class="error" id="error-{{ $key }}"></small>
                        </label>
                    @endforeach
                </div>
                <datalist id="daftarProdi"></datalist>
                <button id="simpan">Simpan data</button>
                <button type="button" class="button secondary" id="batal">Batal</button>
            </form>
        </section>

        <section class="panel">
            <h2>Daftar mahasiswa</h2>
            <div class="filter-form">
                <label>Cari mahasiswa
                    <input type="search" id="keyword" maxlength="100" placeholder="NIM, nama, email, atau telepon">
                </label>
                <label>Program studi
                    <select id="filterProdi"><option value="">Semua prodi</option></select>
                </label>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>NIM</th><th>Nama</th><th>Email</th><th>Prodi</th><th>Semester</th><th>Aksi</th></tr></thead>
                    <tbody id="hasil"></tbody>
                </table>
            </div>
            <div class="page-heading">
                <button id="prev" disabled>Sebelumnya</button>
                <span id="halaman"></span>
                <button id="next" disabled>Berikutnya</button>
            </div>
        </section>
    </fieldset>
@endsection

@push('scripts')
    <script src="{{ asset('js/mahasiswa.js') }}" defer></script>
@endpush
