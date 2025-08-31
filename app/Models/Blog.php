<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'image',
        'user_id',
    ];

    // თუ გინდა ავტორის სახელი გამოიტანო
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
