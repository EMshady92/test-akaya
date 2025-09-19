<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlmacenesModel extends Model
{
    use HasFactory;

     protected $table = 'almacenes';

     protected $fillable = [
        'name'
    ];

}
