<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collection extends Model {
    use HasFactory;

    protected $fillable = ['title', 'description', 'color', 'user_id'];

    public function trainings() {
        return $this->belongsToMany(Training::class);
    }
}