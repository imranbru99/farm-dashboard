<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmDashboardRecord extends Model
{
    protected $table = 'b0506_record';

    protected $fillable = ['field_code', 'crop_name', 'irrigated', 'channel_name', 'balance_due', 'sequence_no'];

    protected $casts = ['irrigated' => 'boolean', 'balance_due' => 'decimal:2'];
}
