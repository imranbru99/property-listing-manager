<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyListingManagerParty extends Model
{
    protected $table = 'b0401_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'opened_on', 'tax_amount', 'renewal_on'];

    protected $casts = ['since_on' => 'date', 'opened_on' => 'date', 'tax_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
