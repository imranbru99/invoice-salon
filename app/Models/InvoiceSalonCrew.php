<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceSalonCrew extends Model
{
    protected $table = 'b0689_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'hours_week', 'overtime_ok', 'crew_note', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'overtime_ok' => 'boolean'];
}
