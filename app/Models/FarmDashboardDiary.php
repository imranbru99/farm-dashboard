<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmDashboardDiary extends Model
{
    protected $table = 'b0506_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'follow_up_on', 'entry_body', 'attachment_ref'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
