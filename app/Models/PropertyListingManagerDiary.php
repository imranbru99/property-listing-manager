<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyListingManagerDiary extends Model
{
    protected $table = 'b0401_diary';

    protected $fillable = ['location_name', 'entry_body', 'witness_name', 'attachment_ref', 'minutes_spent', 'cost_impact'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
