<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Video;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'image',
        'status',
        'created_by',
        'updated_by'
    ];

    protected $table = 'categories';

public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

  public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function videos()
        {
            return $this->hasMany(Video::class, 'cate_id'); // Ensure 'cate_id' matches your foreign key column
        }
}
