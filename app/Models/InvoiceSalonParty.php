<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceSalonParty extends Model
{
    protected $table = 'b0689_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'window_end', 'external_ref', 'sequence_no'];

    protected $casts = ['window_end' => 'datetime'];
}
