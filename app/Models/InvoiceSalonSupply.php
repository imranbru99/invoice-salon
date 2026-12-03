<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceSalonSupply extends Model
{
    protected $table = 'b0689_supply';

    protected $fillable = ['item_name', 'pack_qty', 'warehouse_name', 'supply_note', 'tax_number', 'currency_code'];

    protected $casts = [];
}
