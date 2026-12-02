<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyHabit extends Model
{
    protected $table = 'daily_habits';

    protected $fillable = ['habit', 'for_date', 'done', 'daypart'];

    protected $casts = ['for_date' => 'date', 'done' => 'boolean'];
}
