<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLampiranRequest;
use App\Models\Dokumen;
use App\Models\Lampiran;
use App\Services\FileStorageService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Throwable;

class LampiranController extends Controller
{
    public function store(StoreLampiranRequest $request, Dokumen $dokumen, FileStorageService $files)
    {
        Gate::authorize('update', $dokumen);
        $stored = [];
        try {
            foreach ($request->file('files') as $file) {
                $stored[] = $files->store($file, 'lampiran', 'local');
            }
            DB::transaction(function () use ($dokumen, $stored) {
                $current = Dokumen::lockForUpdate()->findOrFail($dokumen->id);
                $current->lampirans()->createMany($stored);
            });
        } catch (Throwable $e) {
            foreach ($stored as $meta) {
                $files->cleanup($meta['disk'], $meta['path']);
            }
            throw $e;
        }

        return back()->with('success', 'Lampiran berhasil diunggah.');
    }

    public function download(Dokumen $dokumen, Lampiran $lampiran, FileStorageService $files)
    {
        Gate::authorize('download', $dokumen);
        abort_unless((int) $lampiran->dokumen_id === (int) $dokumen->id, 404);
        $disk = Storage::disk($lampiran->disk);
        abort_unless($disk->exists($lampiran->path), 404);

        return $disk->download($lampiran->path, $files->downloadName($lampiran->original_name));
    }

    public function destroy(Dokumen $dokumen, Lampiran $lampiran, FileStorageService $files)
    {
        Gate::authorize('update', $dokumen);
        $old = DB::transaction(function () use ($dokumen, $lampiran) {
            $current = Dokumen::lockForUpdate()->findOrFail($dokumen->id);
            $item = $current->lampirans()->findOrFail($lampiran->id);
            $old = [$item->disk, $item->path];
            $item->delete();

            return $old;
        });
        $ok = $files->cleanup(...$old);

        return back()->with($ok ? 'success' : 'warning', $ok ? 'Lampiran dihapus.' : 'Record dihapus; cleanup gagal.');
    }
}
