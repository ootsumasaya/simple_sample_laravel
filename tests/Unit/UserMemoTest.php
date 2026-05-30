<?php

namespace Tests\Unit;

use App\Models\UserMemo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tests\TestCase; // Laravelの機能を使うため、Unitでもこちらを推奨

class UserMemoTest extends TestCase
{
    /**
     * userリレーションがBelongsToインスタンスを返すかテスト
     */
    public function test_user_relation_is_belongs_to(): void
    {
        $memo = new UserMemo();

        // user() メソッドが BelongsTo リレーションを返すか検証
        $this->assertInstanceOf(BelongsTo::class, $memo->user());
    }
}