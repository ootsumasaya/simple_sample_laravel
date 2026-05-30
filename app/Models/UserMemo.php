<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class UserMemo extends Model
{
    /** @use HasFactory<\Database\Factories\UserMemoFactory> */
    use HasFactory;

    protected $fillable = ['content', 'user_id'];

    public function validated_data(){
        $validated = $this->validateWithBag([
            'content' => 'required|string',
        ]);
        $validated['user_id'] = Auth::id();
    }

    public function user()
    {
        return $this -> belongsTo(User::class);
    }
}
