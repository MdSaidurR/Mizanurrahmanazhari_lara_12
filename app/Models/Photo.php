<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{

    protected $fillable = [
        'image',
        'category',
        'caption',
        'position',
        'status',
        'created_by',
        'updated_by'
    ];

protected $table = 'photos';
public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
