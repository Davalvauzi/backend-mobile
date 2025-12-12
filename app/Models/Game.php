<?php

// app/Models/Game.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $guarded = ['id']; // Biar aman mass assignment

    // Relasi: Satu Game punya banyak Achievement
    public function achievements()
    {
        return $this->hasMany(Achievement::class);
    }
}
