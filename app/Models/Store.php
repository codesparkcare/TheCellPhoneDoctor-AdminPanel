<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Store extends Model
{
    use HasFactory;

    protected $table = 'store';

    protected $fillable = ['title', 'store_url', 'map', 'image', 'city', 'status', 'sequence', 'phone', 'timing', 'address', 'landmark', 'description'];
}
