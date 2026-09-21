<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Video extends Model
{
    use HasFactory;

    protected $table = 'video';

    protected $fillable = ['url', 'type', 'status'];
}
