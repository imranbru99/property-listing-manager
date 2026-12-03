<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyListingManagerCash extends Model
{
    protected $table = 'b0401_cash';

    protected $fillable = ['currency_code', 'late_fee', 'approved_flag', 'money_note', 'due_on', 'money_state'];

    protected $casts = ['late_fee' => 'decimal:2', 'approved_flag' => 'boolean', 'due_on' => 'date'];
}
