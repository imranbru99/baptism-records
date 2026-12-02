<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BaptismRow extends Model
{
    protected $table = 'baptism_rows';

    protected $fillable = ['candidate', 'baptized_on', 'minister', 'godparents', 'infant', 'register_no', 'margin'];

    protected $casts = ['baptized_on' => 'date', 'infant' => 'boolean'];
}
