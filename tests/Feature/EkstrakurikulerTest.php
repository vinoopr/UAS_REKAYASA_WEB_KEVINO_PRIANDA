<?php

namespace Tests\Feature;

use App\Models\Ekstrakurikuler;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EkstrakurikulerTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['username' => 'admin']);
    }

    private function fields(array $overrides = []): array
    {
        return array_merge(['id_kegiatan' => 'EKS-099', 'nama_kegiatan' => 'Fotografi', 'hari' => 'Senin', 'waktu' => '15.00 - 17.00 WIB', 'pembina' => 'Ibu Rina'], $overrides);
    }

    public function test_seed_is_repeatable_and_public_cards_have_local_images(): void
    {
        $this->seed();
        $this->seed();
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('ekstrakurikulers', 5);
        $this->get('/')->assertOk()->assertSee('Futsal')->assertSee('EKS-001')->assertSee('storage/ekskul/eks-001.png');
        foreach (Ekstrakurikuler::all() as $item) {
            $this->assertFileExists(public_path('storage/'.$item->gambar));
        }
    }

    public function test_all_admin_routes_require_authentication(): void
    {
        foreach (['/ekskul', '/ekskul/create', '/ekskul/export-pdf', '/ekskul/EKS-001', '/ekskul/EKS-001/edit'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
        $this->post('/ekskul', [])->assertRedirect('/login');
        $this->put('/ekskul/EKS-001', [])->assertRedirect('/login');
        $this->delete('/ekskul/EKS-001')->assertRedirect('/login');
    }

    public function test_manual_login_rejects_invalid_credentials_and_accepts_seed_admin(): void
    {
        $this->seed();
        $this->get('/login')->assertOk();
        $this->post('/login', ['username' => 'admin', 'password' => 'wrong'])->assertSessionHasErrors('username');
        $this->assertGuest();
        $this->post('/login', ['username' => 'admin', 'password' => 'admin123'])->assertRedirect('/ekskul');
        $this->assertAuthenticated();
        $this->get('/login')->assertRedirect('/ekskul');
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_admin_can_create_view_and_edit_activity(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $this->get('/ekskul/create')->assertOk();
        $this->post('/ekskul', $this->fields(['gambar' => UploadedFile::fake()->image('foto.png')]))->assertRedirect('/ekskul')->assertSessionHas('success');
        $item = Ekstrakurikuler::findOrFail('EKS-099');
        Storage::disk('public')->assertExists($item->gambar);
        $this->get('/ekskul')->assertOk()->assertSee('Fotografi')->assertSee('kegiatan-table');
        $this->get('/ekskul/EKS-099')->assertOk()->assertSee('Fotografi');
        $this->get('/ekskul/EKS-099/edit')->assertOk();
        $image = $item->gambar;
        $this->put('/ekskul/EKS-099', $this->fields(['id_kegiatan' => 'EKS-100', 'nama_kegiatan' => 'Fotografi Baru']))->assertRedirect('/ekskul');
        $this->assertDatabaseMissing('ekstrakurikulers', ['id_kegiatan' => 'EKS-099']);
        $this->assertDatabaseHas('ekstrakurikulers', ['id_kegiatan' => 'EKS-100', 'gambar' => $image]);
        $this->get('/ekskul/EKS-100')->assertOk();
    }

    public function test_replacing_and_deleting_activity_removes_old_images(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $this->post('/ekskul', $this->fields(['gambar' => UploadedFile::fake()->image('first.png')]));
        $old = Ekstrakurikuler::findOrFail('EKS-099')->gambar;
        $this->put('/ekskul/EKS-099', $this->fields(['gambar' => UploadedFile::fake()->image('next.png')]))->assertRedirect('/ekskul');
        $new = Ekstrakurikuler::findOrFail('EKS-099')->gambar;
        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($new);
        $this->delete('/ekskul/EKS-099')->assertRedirect('/ekskul');
        Storage::disk('public')->assertMissing($new);
        $this->assertDatabaseMissing('ekstrakurikulers', ['id_kegiatan' => 'EKS-099']);
    }

    public function test_validation_rejects_missing_duplicate_invalid_and_oversized_fields(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $this->post('/ekskul', [])->assertSessionHasErrors(['id_kegiatan', 'nama_kegiatan', 'hari', 'waktu', 'pembina', 'gambar']);
        $this->post('/ekskul', $this->fields(['gambar' => UploadedFile::fake()->image('valid.png')]));
        $this->post('/ekskul', $this->fields(['gambar' => UploadedFile::fake()->image('duplicate.png')]))->assertSessionHasErrors('id_kegiatan');
        $this->post('/ekskul', $this->fields(['id_kegiatan' => 'EKS-101', 'gambar' => UploadedFile::fake()->image('big.png')->size(2049)]))->assertSessionHasErrors('gambar');
        $this->post('/ekskul', $this->fields(['id_kegiatan' => 'invalid/id', 'hari' => 'Invalid', 'gambar' => UploadedFile::fake()->create('file.txt', 10, 'text/plain')]))->assertSessionHasErrors(['id_kegiatan', 'hari', 'gambar']);
        $this->post('/ekskul', $this->fields(['id_kegiatan' => 'EKS-102', 'gambar' => UploadedFile::fake()->image('other.png')]));
        $this->put('/ekskul/EKS-099', $this->fields(['id_kegiatan' => 'EKS-102']))->assertSessionHasErrors('id_kegiatan');
        $this->assertDatabaseCount('ekstrakurikulers', 2);
    }

    public function test_pdf_download_is_landscape_and_embeds_all_five_images(): void
    {
        $this->seed();
        $this->actingAs(User::first());
        $response = $this->get('/ekskul/export-pdf');
        $response->assertOk()->assertDownload('laporan-kegiatan-ekstrakurikuler.pdf')->assertHeader('content-type', 'application/pdf');
        $pdf = $response->getContent();
        $this->assertStringStartsWith('%PDF-', $pdf);
        $this->assertMatchesRegularExpression('/MediaBox\s*\[0\.000 0\.000 841\.890 595\.280\]/', $pdf);
        $this->assertGreaterThanOrEqual(5, substr_count($pdf, '/Subtype /Image'));
    }

    public function test_missing_activity_returns_404(): void
    {
        $this->actingAs($this->admin())->get('/ekskul/UNKNOWN')->assertNotFound();
    }
}
