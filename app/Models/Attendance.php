<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'check_in_time',
        'check_in_photo',
        'check_in_lat',
        'check_in_lng',
        'check_out_time',
        'check_out_photo',
        'check_out_lat',
        'check_out_lng',
        'status',
        'face_matched_score',
        'is_location_valid',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_location_valid' => 'boolean',
            'face_matched_score' => 'float',
            'check_in_lat' => 'float',
            'check_in_lng' => 'float',
            'check_out_lat' => 'float',
            'check_out_lng' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
