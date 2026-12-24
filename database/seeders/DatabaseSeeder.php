<?php

namespace Database\Seeders;

use App\Models\ChatMessage;
use App\Models\Conversation;
use App\Models\LearningMaterial;
use App\Models\MaterialDownload;
use App\Models\MaterialRating;
use App\Models\MaterialReview;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with SRS mock data.
     */
    public function run(): void
    {
        // 1. Create Users
        $firdaus = User::create([
            'name' => 'Muhammad Firdaus Hakimi Bin Mohd Roohaizard',
            'username' => 'firdaus',
            'matric_no' => 'D2023101234',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'password' => Hash::make('password123'),
            'role' => 'senior',
            'semester' => 6,
            'faculty' => 'Software Engineering (AC10)',
            'bio' => 'Senior CS student specializing in Software Engineering and Networks.',
            'status_message' => 'Active 2h ago',
        ]);

        $aiman = User::create([
            'name' => 'Sayed Aiman Khaer Bin Sayed Kamaruddin',
            'username' => 'aiman',
            'matric_no' => 'D2024105678',
            'email' => 'aiman@siswa.upsi.edu.my',
            'password' => Hash::make('password123'),
            'role' => 'senior',
            'semester' => 5,
            'faculty' => 'Software Engineering (AC10)',
            'bio' => 'Project Lead for IlmuHub. Passionate about knowledge sharing.',
            'status_message' => 'Active now',
        ]);

        $nurin = User::create([
            'name' => 'Nurin Syazliyana Binti Sazali',
            'username' => 'nurin',
            'matric_no' => 'D2025109876',
            'email' => 'nurin@siswa.upsi.edu.my',
            'password' => Hash::make('password123'),
            'role' => 'junior',
            'semester' => 2,
            'faculty' => 'Information Technology (AT20)',
            'bio' => 'Year 1 student learning the fundamentals of computing.',
            'status_message' => 'Active 1h ago',
        ]);

        $balqis = User::create([
            'name' => 'Wan Nur Balqis Binti Wan Khalid',
            'username' => 'balqis',
            'matric_no' => 'D2025103456',
            'email' => 'balqis@siswa.upsi.edu.my',
            'password' => Hash::make('password123'),
            'role' => 'junior',
            'semester' => 3,
            'faculty' => 'Multimedia (AT46)',
            'bio' => 'Undergraduate student exploring data structures and algorithms.',
            'status_message' => 'Active 3h ago',
        ]);

        $amirul = User::create([
            'name' => 'Amirul Fahmi Bin Md Faizul',
            'username' => 'amirul',
            'matric_no' => 'D2021107890',
            'email' => 'amirul@alumni.upsi.edu.my',
            'password' => Hash::make('password123'),
            'role' => 'alumni',
            'semester' => null,
            'faculty' => 'Software Engineering (AC10)',
            'bio' => 'UPSI Alumni & Software Engineer. Sharing industry insights and study guides.',
            'status_message' => 'Active 4h ago',
        ]);

        // 2. Create Learning Materials (as shown in SRS diagrams)
        $m1 = LearningMaterial::create([
            'user_id' => $firdaus->id,
            'title' => 'Computer System - What is Computer System (4 Elements)',
            'topic' => 'Computer Network & Systems',
            'course_code' => 'DTN3023',
            'semester' => 'Semester 3',
            'faculty' => 'Faculty of Computing and Meta-Technology (META)',
            'description' => 'Comprehensive introduction to Computer System elements: Hardware, Software, Peopleware, Dataware & Connectivity. Highly recommended for midterm exam preparation!',
            'file_path' => 'materials/computer-system.pdf',
            'file_name' => 'DTN3023_Computer_System_Elements.pdf',
            'file_type' => 'pdf',
            'file_size' => 1250000,
            'downloads_count' => 124,
            'views_count' => 380,
        ]);

        $m2 = LearningMaterial::create([
            'user_id' => $aiman->id,
            'title' => 'Structured Programming - Complete Guide & Exercises',
            'topic' => 'Structured Programming',
            'course_code' => 'DTS3012',
            'semester' => 'Semester 2',
            'faculty' => 'Faculty of Computing and Meta-Technology (META)',
            'description' => 'Detailed notes on C++ functions, 1D & 2D arrays, pointers, memory addressing, and file I/O operations with past semester test questions.',
            'file_path' => 'materials/structured-prog.pdf',
            'file_name' => 'DTS3012_Structured_Programming_Notes.pdf',
            'file_type' => 'pdf',
            'file_size' => 2400000,
            'downloads_count' => 88,
            'views_count' => 250,
        ]);

        $m3 = LearningMaterial::create([
            'user_id' => $amirul->id,
            'title' => 'Falsafah dan Isu Semasa - Nota Lengkap Peperiksaan Akhir',
            'topic' => 'General Studies & Philosophy',
            'course_code' => 'UPU3112',
            'semester' => 'Semester 1',
            'faculty' => 'Faculty of Computing and Meta-Technology (META)',
            'description' => 'Ringkasan komprehensif bagi kursus Falsafah dan Isu Semasa merangkumi topik Epistemologi, Metafizik, Etika, dan Dekolonialisasi Ilmu.',
            'file_path' => 'materials/falsafah-nota.pdf',
            'file_name' => 'UPU3112_Falsafah_dan_Isu_Semasa.pdf',
            'file_type' => 'pdf',
            'file_size' => 980000,
            'downloads_count' => 210,
            'views_count' => 610,
        ]);

        $m4 = LearningMaterial::create([
            'user_id' => $firdaus->id,
            'title' => 'Operating System - Process Synchronization & Deadlocks',
            'topic' => 'Operating Systems',
            'course_code' => 'DES3023',
            'semester' => 'Semester 4',
            'faculty' => 'Faculty of Computing and Meta-Technology (META)',
            'description' => 'Crucial revision on Peterson Algorithm, Semaphores, Mutex Locks, Bankers Algorithm, and Deadlock Detection/Recovery techniques.',
            'file_path' => 'materials/operating-system.pdf',
            'file_name' => 'DES3023_Operating_Systems_Notes.pdf',
            'file_type' => 'pdf',
            'file_size' => 1850000,
            'downloads_count' => 95,
            'views_count' => 290,
        ]);

        $m5 = LearningMaterial::create([
            'user_id' => $aiman->id,
            'title' => 'Computer Architecture & Organization Summary',
            'topic' => 'Computer Architecture',
            'course_code' => 'DTS3013',
            'semester' => 'Semester 3',
            'faculty' => 'Faculty of Computing and Meta-Technology (META)',
            'description' => 'Von Neumann Architecture, Instruction Cycle, Pipelining hazards, cache memory hierarchies, and virtual memory mappings.',
            'file_path' => 'materials/computer-architecture.pdf',
            'file_name' => 'DTS3013_Computer_Architecture.pdf',
            'file_type' => 'pdf',
            'file_size' => 1420000,
            'downloads_count' => 67,
            'views_count' => 195,
        ]);

        // 3. Downloads (for recent downloads list)
        MaterialDownload::create(['user_id' => $firdaus->id, 'material_id' => $m3->id, 'ip_address' => '127.0.0.1']);
        MaterialDownload::create(['user_id' => $firdaus->id, 'material_id' => $m2->id, 'ip_address' => '127.0.0.1']);
        MaterialDownload::create(['user_id' => $nurin->id, 'material_id' => $m1->id, 'ip_address' => '127.0.0.1']);
        MaterialDownload::create(['user_id' => $nurin->id, 'material_id' => $m3->id, 'ip_address' => '127.0.0.1']);
        MaterialDownload::create(['user_id' => $balqis->id, 'material_id' => $m1->id, 'ip_address' => '127.0.0.1']);

        // 4. Ratings
        MaterialRating::create(['user_id' => $nurin->id, 'material_id' => $m1->id, 'rating' => 5]);
        MaterialRating::create(['user_id' => $balqis->id, 'material_id' => $m1->id, 'rating' => 5]);
        MaterialRating::create(['user_id' => $aiman->id, 'material_id' => $m1->id, 'rating' => 4]);

        MaterialRating::create(['user_id' => $nurin->id, 'material_id' => $m2->id, 'rating' => 5]);
        MaterialRating::create(['user_id' => $balqis->id, 'material_id' => $m2->id, 'rating' => 4]);

        MaterialRating::create(['user_id' => $nurin->id, 'material_id' => $m3->id, 'rating' => 5]);
        MaterialRating::create(['user_id' => $balqis->id, 'material_id' => $m3->id, 'rating' => 5]);
        MaterialRating::create(['user_id' => $firdaus->id, 'material_id' => $m3->id, 'rating' => 5]);

        // 5. Reviews (matching the SRS Diagram 3.3.2)
        MaterialReview::create([
            'user_id' => $aiman->id,
            'material_id' => $m1->id,
            'comment' => 'Terbaikkkk notes ni, senang faham dan ringkas!',
            'helpful_votes' => 12,
        ]);

        MaterialReview::create([
            'user_id' => $firdaus->id,
            'material_id' => $m1->id,
            'comment' => 'Thank you sifu, helped me score A- in test 1!',
            'helpful_votes' => 8,
        ]);

        MaterialReview::create([
            'user_id' => $balqis->id,
            'material_id' => $m1->id,
            'comment' => 'Very comprehensive diagram on 4 elements of computer system.',
            'helpful_votes' => 5,
        ]);

        // 6. Conversations & Chat Messages (matching Diagram 3.4.1 to 3.4.3)
        $conv1 = Conversation::findOrCreateBetween($firdaus->id, $aiman->id);
        ChatMessage::create([
            'conversation_id' => $conv1->id,
            'sender_id' => $firdaus->id,
            'receiver_id' => $aiman->id,
            'message' => 'Hi, any advice for internship?',
            'created_at' => now()->subMinutes(45),
        ]);
        ChatMessage::create([
            'conversation_id' => $conv1->id,
            'sender_id' => $aiman->id,
            'receiver_id' => $firdaus->id,
            'message' => 'Sure, I\'d be happy to help! Start preparing your portfolio early and review Git workflows.',
            'created_at' => now()->subMinutes(30),
        ]);

        $conv2 = Conversation::findOrCreateBetween($firdaus->id, $amirul->id);
        ChatMessage::create([
            'conversation_id' => $conv2->id,
            'sender_id' => $amirul->id,
            'receiver_id' => $firdaus->id,
            'message' => 'Salam Firdaus, let me know if you need any reference materials from my final year project.',
            'shared_material_id' => $m4->id,
            'created_at' => now()->subHours(2),
        ]);

        $conv3 = Conversation::findOrCreateBetween($firdaus->id, $nurin->id);
        ChatMessage::create([
            'conversation_id' => $conv3->id,
            'sender_id' => $nurin->id,
            'receiver_id' => $firdaus->id,
            'message' => 'Kak/Abang Firdaus, terima kasih atas nota DTN3023!',
            'created_at' => now()->subHours(5),
        ]);

        // 7. Notifications (as seen in Diagram 3.4.2)
        Notification::create([
            'user_id' => $firdaus->id,
            'title' => 'New DES3023 notes added',
            'message' => 'New revision notes for Operating System was uploaded by your faculty peer.',
            'type' => 'new_material',
            'link' => '/materials/'.$m4->id,
        ]);

        Notification::create([
            'user_id' => $firdaus->id,
            'title' => 'Downloads: DTN3023 downloaded',
            'message' => 'Your note "What is Computer System" reached over 100 student downloads!',
            'type' => 'download',
            'link' => '/materials/'.$m1->id,
        ]);
    }
}
