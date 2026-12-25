<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaAjaxTest extends TestCase
{
    use RefreshDatabase;

    public function test_ajax_crud_and_validation(): void
    {
        $this->get('/mahasiswa-ajax')->assertRedirect('/login');
        $this->actingAs(User::factory()->create());
        $this->get('/mahasiswa-ajax')->assertOk()->assertSee('js/mahasiswa.js');

        $data = [
            'nim' => '001',
            'nama' => 'Nina',
            'email' => 'nina@example.org',
            'telepon' => '0812',
            'prodi' => 'TI',
            'semester' => 2,
        ];

        $id = $this->postJson('/mahasiswa-ajax', $data)->assertCreated()->json('id');
        $this->postJson('/mahasiswa-ajax', $data)->assertJsonValidationErrors(['nim', 'email']);

        $data['nama'] = 'Nina Sari';
        $this->putJson("/mahasiswa-ajax/$id", $data)->assertOk();
        $this->getJson('/mahasiswa-ajax/data?q=Sari&prodi=TI')->assertJsonPath('data.0.id', $id);
        $this->getJson('/mahasiswa-ajax/data?q=Sari&prodi=SI')->assertJsonPath('total', 0);

        $this->deleteJson("/mahasiswa-ajax/$id")->assertOk();
        $this->assertDatabaseMissing('mahasiswas', ['id' => $id]);
        $this->deleteJson("/mahasiswa-ajax/$id")->assertNotFound();
    }

    public function test_ajax_pagination(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (range(1, 11) as $i) {
            Mahasiswa::create([
                'nim' => "M$i",
                'nama' => "Nama $i",
                'email' => "m$i@example.org",
                'telepon' => '0812',
                'prodi' => 'TI',
                'semester' => 1,
            ]);
        }

        $this->getJson('/mahasiswa-ajax/data?page=2')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nim', 'M1');
    }
}
