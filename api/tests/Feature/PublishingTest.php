<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PublishingTest extends TestCase {
    use DatabaseTransactions;

    public function test_manager_can_publish_music_and_menu_but_cannot_manage_staff(): void {
        $manager = new User(['name'=>'Demo Manager','email'=>'manager@example.test','password'=>'temporary-test-password']);
        $manager->role_id = 2;
        $manager->save();
        $this->actingAs($manager);
        $this->getJson('/api/manage/staff')->assertNotFound();
        $item = $this->getJson('/api/manage/products')->assertOk()->json('0');
        $this->postJson('/api/manage/products', array_replace($item, ['published'=>false]))->assertOk();
        $this->getJson('/api/catalog')->assertJsonCount(23, 'products');
        $event = $this->getJson('/api/manage/music')->assertOk()->json('0');
        $this->postJson('/api/manage/music', array_replace($event, ['genre'=>'Sample jazz programme']))->assertOk();
        $this->getJson('/api/catalog')->assertJsonPath('music.0.genre', 'Sample jazz programme');
    }
}