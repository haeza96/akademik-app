<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDokumenRequest;
use App\Http\Requests\UpdateDokumenRequest;
use App\Models\Dokumen;
use App\Services\FileStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Throwable;

class DokumenController extends Controller
{
    public function __construct(private FileStorageService $files) {}

    public function index(Request $request)
    {
        $dokumens = Dokumen::query()
            ->with('user')
            ->when(
                ! $request->user()->hasRole('admin'),
                fn ($query) => $query->where('user_id', $request->user()->id)
            )
            ->when(
                $request->filled('search'),
                fn ($query) => $query->where(function ($q) use ($request) {
                    $term = '%' . $request->string('search')->toString() . '%';
                    $q->where('judul', 'like', $term)
                        ->orWhere('original_name', 'like', $term);
                })
            )
            ->when(
                $request->filled('kategori'),
                fn ($query) => $query->where('kategori', $request->string('kategori')->toString())
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dokumen.index', compact('dokumens'));
    }

    public function create()
    {
        return view('dokumen.create');
    }

    public function store(StoreDokumenRequest $request)
    {
        $meta = $this->files->store($request->file('file'), 'dokumen', 'local');
        try {
            $dokumen = Dokumen::create($request->safe()->only(['judul', 'kategori']) + $meta + ['user_id' => $request->user()->id]);
        } catch (Throwable $e) {
            $this->files->cleanup($meta['disk'], $meta['path']);
            throw $e;
        }

        return to_route('dokumen.show', $dokumen)->with('success', 'Dokumen berhasil diunggah.');
    }

    public function show(Dokumen $dokumen)
    {
        Gate::authorize('view', $dokumen);
        $dokumen->load(['user', 'lampirans']);

        return view('dokumen.show', compact('dokumen'));
    }

    public function edit(Dokumen $dokumen)
    {
        Gate::authorize('update', $dokumen);

        return view('dokumen.edit', compact('dokumen'));
    }

    public function update(UpdateDokumenRequest $request, Dokumen $dokumen)
    {
        Gate::authorize('update', $dokumen);
        $data = $request->safe()->only(['judul', 'kategori']);
        $meta = $request->hasFile('file') ? $this->files->store($request->file('file'), 'dokumen', 'local') : null;
        try {
            $old = DB::transaction(function () use ($dokumen, $data, $meta) {
                $current = Dokumen::lockForUpdate()->findOrFail($dokumen->id);
                $old = $meta ? [$current->disk, $current->path] : null;
                $current->update($data + ($meta ?? []));

                return $old;
            });
        } catch (Throwable $e) {
            if ($meta) {
                $this->files->cleanup($meta['disk'], $meta['path']);
            }
            throw $e;
        }
        $ok = ! $old || $this->files->cleanup(...$old);

        return to_route('dokumen.show', $dokumen)->with($ok ? 'success' : 'warning', $ok ? 'Dokumen diperbarui.' : 'Metadata diperbarui; cleanup file lama gagal, hubungi admin.');
    }

    public function download(Dokumen $dokumen)
    {
        Gate::authorize('download', $dokumen);
        $disk = Storage::disk($dokumen->disk);
        abort_unless($disk->exists($dokumen->path), 404);

        return $disk->download($dokumen->path, $this->files->downloadName($dokumen->original_name));
    }

    public function destroy(Dokumen $dokumen)
    {
        Gate::authorize('delete', $dokumen);
        $paths = DB::transaction(function () use ($dokumen) {
            $current = Dokumen::lockForUpdate()->findOrFail($dokumen->id);
            $paths = $current->lampirans()->get()->map(fn ($l) => [$l->disk, $l->path])->all();
            $paths[] = [$current->disk, $current->path];
            $current->delete(); // FK menghapus metadata lampiran.

            return $paths;
        });
        $ok = true;
        foreach ($paths as [$disk, $path]) {
            if (! $this->files->cleanup($disk, $path)) {
                $ok = false;
            }
        }

        return to_route('dokumen.index')->with($ok ? 'success' : 'warning', $ok ? 'Dokumen dan lampiran dihapus.' : 'Record dihapus; sebagian cleanup gagal, hubungi admin.');
    }
}
