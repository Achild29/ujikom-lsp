<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SPP extends Model
{
    protected $table = 'SPP';

    protected $fillable = [
        // Define the fillable attributes for the SPP model
        'tahun',
        'nominal'
    ];
}
