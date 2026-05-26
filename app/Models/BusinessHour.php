<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessHour extends Model
{
    use HasFactory;

    protected $fillable = [
        'day_of_week',
        'start_time',
        'end_time',
        'lunch_start',
        'lunch_end',
        'is_closed',
    ];

    public static function ensureDefaults(): void
    {
        if (self::count() > 0) {
            return;
        }

        $defaults = [
            ['day_of_week' => 0, 'start_time' => '09:00:00', 'end_time' => '18:00:00', 'lunch_start' => '12:00:00', 'lunch_end' => '13:00:00', 'is_closed' => false],
            ['day_of_week' => 1, 'start_time' => '09:00:00', 'end_time' => '18:00:00', 'lunch_start' => '12:00:00', 'lunch_end' => '13:00:00', 'is_closed' => false],
            ['day_of_week' => 2, 'start_time' => '09:00:00', 'end_time' => '18:00:00', 'lunch_start' => '12:00:00', 'lunch_end' => '13:00:00', 'is_closed' => false],
            ['day_of_week' => 3, 'start_time' => '09:00:00', 'end_time' => '18:00:00', 'lunch_start' => '12:00:00', 'lunch_end' => '13:00:00', 'is_closed' => false],
            ['day_of_week' => 4, 'start_time' => '09:00:00', 'end_time' => '18:00:00', 'lunch_start' => '12:00:00', 'lunch_end' => '13:00:00', 'is_closed' => false],
            ['day_of_week' => 5, 'start_time' => '09:00:00', 'end_time' => '18:00:00', 'lunch_start' => '12:00:00', 'lunch_end' => '13:00:00', 'is_closed' => false],
            ['day_of_week' => 6, 'start_time' => '09:00:00', 'end_time' => '16:00:00', 'lunch_start' => null, 'lunch_end' => null, 'is_closed' => false],
        ];

        foreach ($defaults as $default) {
            self::create($default);
        }
    }
}
