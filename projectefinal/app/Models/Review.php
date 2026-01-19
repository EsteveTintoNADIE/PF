<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;   // 👈 AIXÒ FALTAVA
use App\Models\Pizza;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pizza_id',
        'rating',
        'comment'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function pizza(){
        return $this->belongsTo(Pizza::class);
    }
}
