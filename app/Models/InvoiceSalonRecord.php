<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceSalonRecord extends Model
{
    protected $table = 'b0689_record';

    protected $fillable = ['service_name', 'stylist_name', 'service_price', 'due_on', 'money_amount', 'renewal_on'];

    protected $casts = ['service_price' => 'decimal:2', 'due_on' => 'date', 'money_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
