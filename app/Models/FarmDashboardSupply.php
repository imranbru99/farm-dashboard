<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmDashboardSupply extends Model
{
    protected $table = 'b0506_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'next_delivery', 'preferred', 'contact_name'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
