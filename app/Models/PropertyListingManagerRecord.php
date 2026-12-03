<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyListingManagerRecord extends Model
{
    protected $table = 'b0401_record';

    protected $fillable = ['property_code', 'address_line', 'unit_count', 'handler_name', 'external_ref', 'condition_note'];

    protected $casts = [];
}
