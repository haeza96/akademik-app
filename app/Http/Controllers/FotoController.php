<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateFotoRequest;
use App\Models\User;
use App\Services\FileStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class FotoController extends Controller
{
    public function show(string $filename)
    {
        $disk = Storage::disk('public');
        $path = 'foto-profil/' . $filename;
        abort_unless($disk->exists($path), 404);

        return $disk->response($path, headers: ['X-Content-Type-Options' => 'nosniff']);
    }

    public function edit(Request $request)
    {
        return view('foto.edit', ['user' => $request->user()]);
    }

    public function update(UpdateFotoRequest $request, FileStorageService $files)
    {
        $meta = $files->store($request->file('foto'), 'foto-profil', 'public');
        try {
            $old = DB::transaction(function () use ($request, $meta) {
                $user = User::lockForUpdate()->findOrFail($request->user()->id);
                $old = $user->foto_path;
                $user->foto_path = $meta['path'];
                $user->save();

                return $old;
            });
        } catch (Throwable $e) {
            $files->cleanup('public', $meta['path']);
            throw $e;
        }
        $ok = ! $old || $files->cleanup('public', $old);

        return back()->with($ok ? 'success' : 'warning', $ok ? 'Foto profil diperbarui.' : 'Foto diperbarui; cleanup lama gagal.');
    }
}
