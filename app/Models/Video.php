<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Video extends Model
{
    protected $fillable = [
        'topic',
        'slug',
        'cate_id',
        'author',
        'image',
        'status',
        'title',
        'link',
        'description',
        'created_by',
        'updated_by'
    ];

    protected $table = 'videos';

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

  public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    public function categories()
    {
        return $this->belongsTo(Category::class, 'cate_id'); // Ensure 'cate_id' matches your column
    }

    // Static method to count videos in a category
    public static function catVideoCount($cate_id)
    {
        return self::where('cate_id', $cate_id)
                   ->where('status', 1)  // Optional: Only count active videos
                   ->count();
    }
}

