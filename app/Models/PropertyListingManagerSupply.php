<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyListingManagerSupply extends Model
{
    protected $table = 'b0401_supply';

    protected $fillable = ['warehouse_name', 'supply_note', 'last_cost', 'next_delivery', 'preferred', 'min_order'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'preferred' => 'boolean'];
}
