<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_upload_valid_file(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->post('/files', [
            'title' => '上傳測試',
            'content' => '測試內容',
            'file' => UploadedFile::fake()->image('test.jpg'),
            'donation' => '測試捐贈資料',
        ])
            ->assertRedirect(route('file.index'));

        $this->assertDatabaseCount('files', 1);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'points' => 10,
        ]);
    }

    public function test_user_cannot_upload_executable_file(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->post('/files', [
            'title' => '上傳測試',
            'content' => '測試內容',
            'file' => UploadedFile::fake()->create('malware.exe', 100, 'application/x-msdownload'),
        ])
            ->assertSessionHasErrors('file');

        $this->assertDatabaseCount('files', 0);
    }
}
