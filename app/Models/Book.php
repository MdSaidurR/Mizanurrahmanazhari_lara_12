<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'image',
        'title',
        'link',
        'category',
        'shortDes',
        'status',
        'created_by',
        'updated_by'
    ];

protected $table = 'books';
public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
