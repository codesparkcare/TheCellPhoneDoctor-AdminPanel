<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class LiveBanner extends Model
{
    use HasFactory;

    protected $table = 'livebanner';

    protected $fillable = ['name', 'sequence', 'url', 'status'];
}
