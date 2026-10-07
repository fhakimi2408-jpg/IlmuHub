<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ChatboxTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_inbox(): void
    {
        $user = User::create([
            'name' => 'Firdaus Hakimi',
            'username' => 'firdaus',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'senior',
        ]);

        $response = $this->actingAs($user)->get(route('chat.index'));
        $response->assertStatus(200);
        $response->assertSee('Inbox & Chatbox');
    }

    public function test_user_can_send_chat_message(): void
    {
        $userA = User::create([
            'name' => 'Firdaus Hakimi',
            'username' => 'firdaus',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'senior',
        ]);

        $userB = User::create([
            'name' => 'Sayed Aiman',
            'username' => 'aiman',
            'email' => 'aiman@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'senior',
        ]);

        $conv = Conversation::findOrCreateBetween($userA->id, $userB->id);

        $response = $this->actingAs($userA)->post(route('chat.send', $conv), [
            'message' => 'Hi, any advice for internship?',
        ]);

        $response->assertRedirect(route('chat.show', $conv));
        $this->assertDatabaseHas('chat_messages', [
            'conversation_id' => $conv->id,
            'sender_id' => $userA->id,
            'receiver_id' => $userB->id,
            'message' => 'Hi, any advice for internship?',
            'is_read' => false,
        ]);
    }

    public function test_chat_message_with_attachment(): void
    {
        $userA = User::create([
            'name' => 'Firdaus Hakimi',
            'username' => 'firdaus',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'senior',
        ]);

        $userB = User::create([
            'name' => 'Sayed Aiman',
            'username' => 'aiman',
            'email' => 'aiman@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'senior',
        ]);

        $conv = Conversation::findOrCreateBetween($userA->id, $userB->id);

        Storage::fake('public');
        $file = UploadedFile::fake()->create('internship_report.pdf', 500, 'application/pdf');

        $response = $this->actingAs($userA)->post(route('chat.send', $conv), [
            'message' => 'Here is my internship sample report',
            'attachment' => $file,
        ]);

        $response->assertRedirect(route('chat.show', $conv));
        $this->assertDatabaseHas('chat_messages', [
            'conversation_id' => $conv->id,
            'attachment_name' => 'internship_report.pdf',
        ]);
    }

    public function test_opening_conversation_marks_messages_as_read(): void
    {
        $userA = User::create([
            'name' => 'Firdaus Hakimi',
            'username' => 'firdaus',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'senior',
        ]);

        $userB = User::create([
            'name' => 'Sayed Aiman',
            'username' => 'aiman',
            'email' => 'aiman@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'senior',
        ]);

        $conv = Conversation::findOrCreateBetween($userA->id, $userB->id);

        // User A sends message to User B
        $this->actingAs($userA)->post(route('chat.send', $conv), [
            'message' => 'Unread message for User B',
        ]);

        $this->assertDatabaseHas('chat_messages', [
            'conversation_id' => $conv->id,
            'receiver_id' => $userB->id,
            'is_read' => false,
        ]);

        // User B views the conversation
        $response = $this->actingAs($userB)->get(route('chat.show', $conv));
        $response->assertStatus(200);

        // Should now be marked as read
        $this->assertDatabaseHas('chat_messages', [
            'conversation_id' => $conv->id,
            'receiver_id' => $userB->id,
            'is_read' => true,
        ]);
    }

    public function test_user_can_clear_chat_history(): void
    {
        $userA = User::create([
            'name' => 'Firdaus Hakimi',
            'username' => 'firdaus',
            'email' => 'firdaus@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'senior',
        ]);

        $userB = User::create([
            'name' => 'Sayed Aiman',
            'username' => 'aiman',
            'email' => 'aiman@siswa.upsi.edu.my',
            'password' => bcrypt('password123'),
            'role' => 'senior',
        ]);

        $conv = Conversation::findOrCreateBetween($userA->id, $userB->id);

        $this->actingAs($userA)->post(route('chat.send', $conv), ['message' => 'Old message']);

        $response = $this->actingAs($userA)->post(route('chat.clear', $conv));
        $response->assertRedirect(route('chat.show', $conv));

        $this->assertDatabaseMissing('chat_messages', [
            'conversation_id' => $conv->id,
        ]);
    }
}
