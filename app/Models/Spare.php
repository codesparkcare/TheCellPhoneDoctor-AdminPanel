<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Spare extends Model
{
    use HasFactory;

    protected $table = 'spare';

    protected $fillable = ['title', 'image_url', 'logo_url', 'status', 'type', 'sequence', 'is_featured'];
}
