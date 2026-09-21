<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Review extends Model
{
    use HasFactory;

    protected $table = 'review';

    protected $fillable = ['name', 'rating', 'image', 'description', 'status'];
}
