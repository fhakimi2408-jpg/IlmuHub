<?php

namespace Tests\Feature;

use App\Models\LearningMaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LearningMaterialTest extends TestCase
{
    use RefreshDatabase;

    public function test_junior_user_cannot_upload_material(): void
    {
        $junior = User::create([
            'name' => 'Nurin Sazali',
            'username' => 'nurin',
            'email' => 'nurin@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'junior',
            'semester' => 2,
        ]);

        Storage::fake('public');
        $file = UploadedFile::fake()->create('notes.pdf', 1000, 'application/pdf');

        $response = $this->actingAs($junior)->post(route('materials.upload'), [
            'title' => 'Discrete Mathematics Summary',
            'course_code' => 'DTN3013',
            'file' => $file,
        ]);

        $response->assertSessionHasErrors('upload');
        $this->assertDatabaseMissing('learning_materials', [
            'title' => 'Discrete Mathematics Summary',
        ]);
    }

    public function test_senior_user_can_upload_material(): void
    {
        $senior = User::create([
            'name' => 'Firdaus Hakimi',
            'username' => 'firdaus',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'senior',
            'semester' => 6,
        ]);

        Storage::fake('public');
        $file = UploadedFile::fake()->create('lecture.pdf', 2048, 'application/pdf');

        $response = $this->actingAs($senior)->post(route('materials.upload'), [
            'title' => 'Operating System Threading',
            'course_code' => 'DES3023',
            'topic' => 'Processes and Threads',
            'semester' => 'Semester 4',
            'description' => 'Detailed revision guide on multithreading',
            'file' => $file,
        ]);

        $response->assertRedirect(route('materials.my-files'));
        $this->assertDatabaseHas('learning_materials', [
            'title' => 'Operating System Threading',
            'course_code' => 'DES3023',
            'user_id' => $senior->id,
        ]);
    }

    public function test_upload_rejects_files_exceeding_50mb(): void
    {
        $senior = User::create([
            'name' => 'Firdaus Hakimi',
            'username' => 'firdaus',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'senior',
            'semester' => 6,
        ]);

        Storage::fake('public');
        // 55MB file (exceeds 50MB limit)
        $file = UploadedFile::fake()->create('heavy_video.pdf', 55 * 1024, 'application/pdf');

        $response = $this->actingAs($senior)->post(route('materials.upload'), [
            'title' => 'Oversized Document',
            'course_code' => 'DES3023',
            'file' => $file,
        ]);

        $response->assertSessionHasErrors('file');
    }

    public function test_user_can_search_materials_by_course_code(): void
    {
        $senior = User::create([
            'name' => 'Firdaus Hakimi',
            'username' => 'firdaus',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'senior',
        ]);

        LearningMaterial::create([
            'user_id' => $senior->id,
            'title' => 'Computer Networks Basics',
            'course_code' => 'DTN3023',
            'file_path' => 'materials/dummy.pdf',
            'file_name' => 'dummy.pdf',
            'file_type' => 'pdf',
            'file_size' => 1024,
        ]);

        LearningMaterial::create([
            'user_id' => $senior->id,
            'title' => 'Philosophy Essay',
            'course_code' => 'UPU3112',
            'file_path' => 'materials/dummy2.pdf',
            'file_name' => 'dummy2.pdf',
            'file_type' => 'pdf',
            'file_size' => 1024,
        ]);

        $response = $this->actingAs($senior)->get(route('materials.search', ['course_code' => 'DTN3023']));
        $response->assertStatus(200);
        $response->assertSee('Computer Networks Basics');
        $response->assertDontSee('Philosophy Essay');
    }

    public function test_view_material_increments_views_count(): void
    {
        $senior = User::create([
            'name' => 'Firdaus Hakimi',
            'username' => 'firdaus',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'senior',
        ]);

        $material = LearningMaterial::create([
            'user_id' => $senior->id,
            'title' => 'Data Structures',
            'course_code' => 'DTS3012',
            'file_path' => 'materials/dummy.pdf',
            'file_name' => 'dummy.pdf',
            'file_type' => 'pdf',
            'file_size' => 1024,
            'views_count' => 5,
        ]);

        $response = $this->actingAs($senior)->get(route('materials.show', $material));
        $response->assertStatus(200);
        $response->assertSee('Data Structures');

        $material->refresh();
        $this->assertEquals(6, $material->views_count);
    }

    public function test_download_increments_count_and_logs_history(): void
    {
        $senior = User::create([
            'name' => 'Firdaus Hakimi',
            'username' => 'firdaus',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'senior',
        ]);

        Storage::fake('public');
        Storage::disk('public')->put('materials/dummy.pdf', 'Sample test content');

        $material = LearningMaterial::create([
            'user_id' => $senior->id,
            'title' => 'Algorithms',
            'course_code' => 'DTS3012',
            'file_path' => 'materials/dummy.pdf',
            'file_name' => 'dummy.pdf',
            'file_type' => 'pdf',
            'file_size' => 1024,
            'downloads_count' => 0,
        ]);

        $response = $this->actingAs($senior)->get(route('materials.download', $material));
        $response->assertOk();

        $material->refresh();
        $this->assertEquals(1, $material->downloads_count);
        $this->assertDatabaseHas('material_downloads', [
            'user_id' => $senior->id,
            'material_id' => $material->id,
        ]);
    }

    public function test_uploader_can_delete_own_material(): void
    {
        $senior = User::create([
            'name' => 'Firdaus Hakimi',
            'username' => 'firdaus',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'senior',
        ]);

        Storage::fake('public');
        Storage::disk('public')->put('materials/to_delete.pdf', 'dummy content');

        $material = LearningMaterial::create([
            'user_id' => $senior->id,
            'title' => 'Obsolete Notes',
            'course_code' => 'DTS3012',
            'file_path' => 'materials/to_delete.pdf',
            'file_name' => 'to_delete.pdf',
            'file_type' => 'pdf',
            'file_size' => 1024,
        ]);

        $response = $this->actingAs($senior)->delete(route('materials.destroy', $material));
        $response->assertRedirect(route('materials.my-files'));
        $this->assertDatabaseMissing('learning_materials', ['id' => $material->id]);
    }

    public function test_other_user_cannot_delete_material(): void
    {
        $uploader = User::create([
            'name' => 'Firdaus Hakimi',
            'username' => 'firdaus',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'senior',
        ]);

        $other = User::create([
            'name' => 'Amirul Fahmi',
            'username' => 'amirul',
            'email' => 'amirul@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'senior',
        ]);

        $material = LearningMaterial::create([
            'user_id' => $uploader->id,
            'title' => 'Protected Notes',
            'course_code' => 'DTS3012',
            'file_path' => 'materials/protected.pdf',
            'file_name' => 'protected.pdf',
            'file_type' => 'pdf',
            'file_size' => 1024,
        ]);

        $response = $this->actingAs($other)->delete(route('materials.destroy', $material));
        $response->assertSessionHasErrors('delete');
        $this->assertDatabaseHas('learning_materials', ['id' => $material->id]);
    }
}
