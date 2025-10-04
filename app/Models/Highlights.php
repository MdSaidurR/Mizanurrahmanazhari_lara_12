<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Highlights extends Model
{
     protected $fillable = [
        'title',
        'author',
        'category',
        'status',
        'slug',
        'content',
        'created_by',
        'updated_by'
    ];

protected $table = 'highlights';
public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
