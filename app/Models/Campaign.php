<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'name',
        'description',
        'banner',
        'start_date',
        'end_date',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function getStatusAttribute(): string
    {
        $today = now()->startOfDay();

        if ($today->lt($this->start_date->copy()->startOfDay())) {
            return 'scheduled';
        }

        if ($today->gt($this->end_date->copy()->startOfDay())) {
            return 'ended';
        }

        return 'live';
    }
}
