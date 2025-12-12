<?php

// app/Models/Achievement.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $guarded = ['id'];

    // Relasi: Achievement milik satu Game
    public function game()
    {
        return $this->belongsTo(Game::class);
    }
}
