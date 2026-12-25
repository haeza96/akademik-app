<div style="display: grid; gap: 14px;">
    <div>
        <label for="judul">Judul dokumen</label>
        <input id="judul" name="judul" required maxlength="150" value="{{ old('judul', $dokumen->judul ?? '') }}" style="width: 100%;">
        @error('judul')
            <small class="error">{{ $message }}</small>
        @enderror
    </div>

    <div>
        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori" required style="width: 100%;">
            <option value="">Pilih kategori</option>
            @foreach(\App\Models\Dokumen::KATEGORI as $k)
                <option @selected(old('kategori', $dokumen->kategori ?? '') === $k)>{{ $k }}</option>
            @endforeach
        </select>
        @error('kategori')
            <small class="error">{{ $message }}</small>
        @enderror
    </div>

    <div>
        <label for="file">File dokumen</label>
        <input type="file" id="file" name="file" accept=".pdf,.doc,.docx" @required(!isset($dokumen)) style="width: 100%;">
        <small style="color: #64748b; display: block; margin-top: 4px;">
            PDF, DOC, DOCX maksimal 5 MB.
            @isset($dokumen)
                Kosongkan jika tidak ingin mengganti file {{ $dokumen->original_name }}.
            @endisset
        </small>
        @error('file')
            <small class="error">{{ $message }}</small>
        @enderror
    </div>

    <div class="toolbar">
        <button>Simpan</button>
        <a class="button secondary" href="{{ route('dokumen.index') }}">Batal</a>
    </div>
</div>
