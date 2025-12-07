<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    /** @use HasFactory<\Database\Factories\ItemFactory> */
    use HasFactory;
    protected $fillable = ['user_id','name','price','status'];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class); // ✅ fixed
    }

    public function scopeActive($query)
        {
          return $query->where('status',1);
        }
}


