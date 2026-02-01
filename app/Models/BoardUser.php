<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoardUser extends Model
{
    use HasFactory;
   
    protected $table = 'boards_users';

    protected $fillable = [
        'user_id',
        'board_id'
    ];

    public function board()
    {
        return $this->belongsTo(Board::class);
    }
}
