<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TodoItem extends Model {
    use HasFactory;

    protected $fillable = [
        'user_id',
        'training_id',
        'date',
        'completed', 
    ];

    protected $casts = [
        'date' => 'date',
        'completed' => 'boolean',
    ];

    public function training() {
        return $this->belongsTo(Training::class);
    }
}