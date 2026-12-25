<aside class="sidebar">
    <div class="sidebar-brand">Akademik App</div>
    <a href="{{ route('mahasiswa-ajax.index') }}" @if (request()->routeIs('mahasiswa-ajax.*')) aria-current="page" @endif>Mahasiswa AJAX</a>
    <a href="{{ route('dokumen.index') }}" @if (request()->routeIs('dokumen.*')) aria-current="page" @endif>Dokumen Akademik</a>
    <a href="{{ route('foto.edit') }}" @if (request()->routeIs('foto.*')) aria-current="page" @endif>Foto Profil</a>

    <div class="sidebar-footer">
        <div style="margin-bottom: 10px;">
            {{ auth()->user()->name }} ({{ auth()->user()->role }})
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="secondary" style="width: 100%;">Keluar</button>
        </form>
    </div>
</aside>
