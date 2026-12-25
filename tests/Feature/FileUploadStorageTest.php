<?php

namespace Tests\Feature;

use App\Models\Dokumen;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileUploadStorageTest extends TestCase
{
    use RefreshDatabase;

    public function test_dokumen_upload_validation_download_replace_and_delete(): void
    {
        Storage::fake('local');

        $owner = User::factory()->create(['role' => 'user']);
        $other = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        // Validation fails for oversized/invalid file
        $badFile = UploadedFile::fake()->image('foto.jpg')->size(7000);
        $this->actingAs($owner)
            ->post(route('dokumen.store'), [
                'judul' => 'File Salah',
                'kategori' => 'Proposal',
                'file' => $badFile,
            ])
            ->assertSessionHasErrors('file');

        // Valid upload
        $pdf = UploadedFile::fake()->create('proposal.pdf', 500, 'application/pdf');
        $this->actingAs($owner)
            ->post(route('dokumen.store'), [
                'judul' => 'Proposal Skripsi',
                'kategori' => 'Proposal',
                'file' => $pdf,
            ])
            ->assertSessionHasNoErrors();

        $dokumen = Dokumen::firstOrFail();
        $oldPath = $dokumen->path;
        Storage::disk('local')->assertExists($oldPath);

        // Authorization: other user gets 403, owner and admin can download
        $this->actingAs($other)->get(route('dokumen.download', $dokumen))->assertForbidden();
        $this->actingAs($owner)->get(route('dokumen.download', $dokumen))->assertOk();
        $this->actingAs($admin)->get(route('dokumen.download', $dokumen))->assertOk();

        // Replace file
        $newPdf = UploadedFile::fake()->create('revisi.pdf', 300, 'application/pdf');
        $this->actingAs($owner)
            ->put(route('dokumen.update', $dokumen), [
                'judul' => 'Proposal Revisi',
                'kategori' => 'Proposal',
                'file' => $newPdf,
            ])
            ->assertSessionHasNoErrors();

        $dokumen->refresh();
        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($dokumen->path);

        // Multiple attachments
        $this->actingAs($owner)
            ->post(route('lampiran.store', $dokumen), [
                'files' => [
                    UploadedFile::fake()->create('lampiran1.pdf', 100, 'application/pdf'),
                    UploadedFile::fake()->image('lampiran2.png'),
                ],
            ])
            ->assertSessionHasNoErrors();

        $this->assertCount(2, $dokumen->lampirans);

        // Delete document & attachments
        $lampiranPaths = $dokumen->lampirans->pluck('path')->all();
        $docPath = $dokumen->path;

        $this->actingAs($owner)->delete(route('dokumen.destroy', $dokumen))->assertRedirect(route('dokumen.index'));
        Storage::disk('local')->assertMissing($docPath);
        foreach ($lampiranPaths as $path) {
            Storage::disk('local')->assertMissing($path);
        }
    }

    public function test_foto_profil_upload_and_public_route(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $avatar = UploadedFile::fake()->image('avatar.png', 400, 400);

        $this->actingAs($user)
            ->patch(route('foto.update'), ['foto' => $avatar])
            ->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertNotNull($user->foto_path);
        Storage::disk('public')->assertExists($user->foto_path);
    }
}
