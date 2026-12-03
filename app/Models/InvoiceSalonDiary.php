<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceSalonDiary extends Model
{
    protected $table = 'b0689_diary';

    protected $fillable = ['location_name', 'closed_flag', 'entry_body', 'witness_name', 'public_flag', 'happened_on'];

    protected $casts = ['closed_flag' => 'boolean', 'public_flag' => 'boolean', 'happened_on' => 'date'];
}
