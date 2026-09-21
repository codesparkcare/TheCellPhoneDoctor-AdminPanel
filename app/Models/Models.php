<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

class Models extends Model
{
    use HasFactory;

    protected $table = 'model';

    protected $fillable = ['slug', 'logo_url', 'status', 'sequence', 'category', 'brand', 'series'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
