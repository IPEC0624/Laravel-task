<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Training extends Model {
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'weight',
        'reps',
        'sets',
        'pr',
        'type',
        'image_path',
        'is_public',
        'last_edited_at'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function collections() {
        return $this->belongsToMany(Collection::class);
    }
}
