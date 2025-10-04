<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = [
        'image',
        'category',
        'title',
        'subtitle',
        'status',
        'name',
        'link',
        'created_by',
        'updated_by'
    ];

protected $table = 'media';
public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
