<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmDashboardCrew extends Model
{
    protected $table = 'b0506_crew';

    protected $fillable = ['crew_name', 'role_title', 'skill_name', 'review_on', 'badge_code', 'crew_note'];

    protected $casts = ['review_on' => 'date'];
}
