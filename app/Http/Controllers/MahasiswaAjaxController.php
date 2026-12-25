<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaAjaxController extends Controller
{
    public function data(Request $request): JsonResponse
    {
        $request->validate([
            'q' => 'nullable|string|max:100',
            'prodi' => 'nullable|string|max:100',
            'page' => 'sometimes|integer|min:1',
        ]);

        $page = Mahasiswa::search($request->input('q'))
            ->when($request->filled('prodi'), fn ($query) => $query->where('prodi', $request->prodi))
            ->latest('id')
            ->paginate(10);

        return response()->json([
            'data' => $page->items(),
            'page' => $page->currentPage(),
            'last' => $page->lastPage(),
            'total' => $page->total(),
            'prodi' => Mahasiswa::distinct()->orderBy('prodi')->pluck('prodi'),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $student = Mahasiswa::create($this->validated($request));

        return response()->json($student, 201);
    }

    public function update(Request $request, Mahasiswa $mahasiswa): JsonResponse
    {
        $mahasiswa->update($this->validated($request, $mahasiswa));

        return response()->json($mahasiswa);
    }

    private function validated(Request $request, ?Mahasiswa $student = null): array
    {
        $data = $request->validate([
            'nim' => ['required', 'string', 'max:20', Rule::unique('mahasiswas')->ignore($student)],
            'nama' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:255', Rule::unique('mahasiswas')->ignore($student)],
            'telepon' => 'required|string|max:30',
            'prodi' => 'required|string|max:100',
            'semester' => 'required|integer|between:1,14',
        ]);

        if ($student?->prodi !== $data['prodi']) {
            $data['program_studi_id'] = ProgramStudi::where('nama', $data['prodi'])->value('id');
        }

        return $data;
    }

    public function destroy(Mahasiswa $mahasiswa): JsonResponse
    {
        abort_if($mahasiswa->krs()->exists(), 409, 'Mahasiswa masih memiliki KRS.');
        $mahasiswa->delete();

        return response()->json(['message' => 'Data mahasiswa dihapus.']);
    }
}
