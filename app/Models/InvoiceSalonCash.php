<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceSalonCash extends Model
{
    protected $table = 'b0689_cash';

    protected $fillable = ['payer_name', 'due_on', 'tax_amount', 'money_state', 'reference_code', 'late_fee'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
