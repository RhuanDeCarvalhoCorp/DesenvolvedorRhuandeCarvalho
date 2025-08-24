<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasFactory;

    // Permite que a coluna 'description' seja preenchida
    protected $fillable = [
        'description',
        'user_id',
    ];

    // Define a relação com o usuário
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}