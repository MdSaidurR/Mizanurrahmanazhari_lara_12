<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
protected $fillable = [
        'image',
        'author',
        'category',
        'title',
        'subtitle',
        'slug',
        'inputDate',
        'content',
        'status',
        'created_by',
        'updated_by'
    ];

protected $table = 'blogs';
public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
