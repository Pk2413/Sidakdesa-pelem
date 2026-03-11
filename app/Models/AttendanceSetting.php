<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceSetting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'checkin_start',
        'checkin_end',
        'checkout_start',
        'late_grace_minutes',
        'effective_workdays',
        'timezone',
        'allow_checkin_after_end',
        'require_checkout',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'late_grace_minutes' => 'integer',
            'effective_workdays' => 'array',
            'allow_checkin_after_end' => 'boolean',
            'require_checkout' => 'boolean',
        ];
    }
}
