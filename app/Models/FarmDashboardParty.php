<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmDashboardParty extends Model
{
    protected $table = 'b0506_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'quantity_count', 'window_end', 'sequence_no'];

    protected $casts = ['credit_ok' => 'boolean', 'window_end' => 'datetime'];
}
