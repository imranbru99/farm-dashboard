<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmDashboardCash extends Model
{
    protected $table = 'b0506_cash';

    protected $fillable = ['money_title', 'payer_name', 'paid_amount', 'money_state', 'approved_flag', 'money_note'];

    protected $casts = ['paid_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
