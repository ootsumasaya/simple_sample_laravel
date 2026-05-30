<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserMemo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserMemoControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_authenticated_user_can_view_memo_index(): void
    {
        $user = User::factory()->create();
        UserMemo::create([
            'content' => 'テストメモ',
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->get(route('user_memos.index'));

        $response->assertStatus(200);
        $response->assertSee('テストメモ');
    }

    public function test_authenticated_user_can_store_memo(): void
    {
        $user = User::factory()->create();
        $content = $this->faker->sentence();

        $response = $this->actingAs($user)->post(route('user_memos.store'), [
            'content' => $content,
        ]);

        $response->assertRedirect(route('user_memos.index'));
        $this->assertDatabaseHas('user_memos', [
            'content' => $content,
            'user_id' => $user->id,
        ]);
    }

    public function test_authenticated_user_can_update_memo(): void
    {
        $user = User::factory()->create();
        $memo = UserMemo::create([
            'content' => '古いメモ',
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->patch(route('user_memos.update', $memo), [
            'content' => '更新したメモ',
        ]);

        $response->assertRedirect(route('user_memos.index'));
        $this->assertDatabaseHas('user_memos', [
            'id' => $memo->id,
            'content' => '更新したメモ',
        ]);
    }

    public function test_authenticated_user_can_delete_memo(): void
    {
        $user = User::factory()->create();
        $memo = UserMemo::create([
            'content' => '削除するメモ',
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->delete(route('user_memos.destroy', $memo));

        $response->assertRedirect(route('user_memos.index'));
        $this->assertDatabaseMissing('user_memos', [
            'id' => $memo->id,
        ]);
    }
}
