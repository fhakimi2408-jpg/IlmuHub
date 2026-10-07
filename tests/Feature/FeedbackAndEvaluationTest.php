<?php

namespace Tests\Feature;

use App\Models\LearningMaterial;
use App\Models\MaterialReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeedbackAndEvaluationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_rate_and_review_material(): void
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
            'title' => 'Operating Systems Notes',
            'course_code' => 'DES3023',
            'file_path' => 'materials/dummy.pdf',
            'file_name' => 'dummy.pdf',
            'file_type' => 'pdf',
            'file_size' => 1024,
        ]);

        $student = User::create([
            'name' => 'Nurin Sazali',
            'username' => 'nurin',
            'email' => 'nurin@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'junior',
        ]);

        $response = $this->actingAs($student)->post(route('materials.reviews.store', $material), [
            'rating' => 5,
            'comment' => 'Terbaikkkk notes ni, sangat membantu!',
        ]);

        $response->assertRedirect(route('materials.show', $material));
        $this->assertDatabaseHas('material_ratings', [
            'user_id' => $student->id,
            'material_id' => $material->id,
            'rating' => 5,
        ]);
        $this->assertDatabaseHas('material_reviews', [
            'user_id' => $student->id,
            'material_id' => $material->id,
            'comment' => 'Terbaikkkk notes ni, sangat membantu!',
        ]);

        $material->refresh();
        $this->assertEquals(5.0, $material->average_rating);
    }

    public function test_offensive_language_is_blocked(): void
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
            'title' => 'Operating Systems Notes',
            'course_code' => 'DES3023',
            'file_path' => 'materials/dummy.pdf',
            'file_name' => 'dummy.pdf',
            'file_type' => 'pdf',
            'file_size' => 1024,
        ]);

        $student = User::create([
            'name' => 'Nurin Sazali',
            'username' => 'nurin',
            'email' => 'nurin@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'junior',
        ]);

        // Attempt submission with prohibited offensive word
        $response = $this->actingAs($student)->post(route('materials.reviews.store', $material), [
            'rating' => 1,
            'comment' => 'Nota ni sangat bodoh dan tak lengkap!',
        ]);

        $response->assertSessionHasErrors('comment');
        $this->assertDatabaseMissing('material_reviews', [
            'user_id' => $student->id,
            'material_id' => $material->id,
        ]);
    }

    public function test_alumni_cannot_rate_or_review_material(): void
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
            'title' => 'Operating Systems Notes',
            'course_code' => 'DES3023',
            'file_path' => 'materials/dummy.pdf',
            'file_name' => 'dummy.pdf',
            'file_type' => 'pdf',
            'file_size' => 1024,
        ]);

        $alumni = User::create([
            'name' => 'Amirul Fahmi',
            'username' => 'amirul',
            'email' => 'amirul@alumni.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'alumni',
        ]);

        $response = $this->actingAs($alumni)->post(route('materials.reviews.store', $material), [
            'rating' => 5,
            'comment' => 'Great notes from senior!',
        ]);

        $response->assertSessionHasErrors('review');
    }

    public function test_user_can_vote_review_as_helpful(): void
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
            'title' => 'Operating Systems Notes',
            'course_code' => 'DES3023',
            'file_path' => 'materials/dummy.pdf',
            'file_name' => 'dummy.pdf',
            'file_type' => 'pdf',
            'file_size' => 1024,
        ]);

        $review = MaterialReview::create([
            'user_id' => $senior->id,
            'material_id' => $material->id,
            'comment' => 'Excellent breakdown of page replacement.',
            'helpful_votes' => 2,
        ]);

        $student = User::create([
            'name' => 'Nurin Sazali',
            'username' => 'nurin',
            'email' => 'nurin@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'junior',
        ]);

        $response = $this->actingAs($student)->post(route('reviews.helpful', $review));
        $response->assertRedirect();

        $review->refresh();
        $this->assertEquals(3, $review->helpful_votes);
    }
}
