<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyListingManagerCrew extends Model
{
    protected $table = 'b0401_crew';

    protected $fillable = ['phone_no', 'hired_on', 'active_crew', 'skill_name', 'review_on', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean', 'review_on' => 'date'];
}
