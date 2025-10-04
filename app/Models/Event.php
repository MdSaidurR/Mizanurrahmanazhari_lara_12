<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
        protected $fillable = [
        'image',
        'title',
        'event_date',
        'event_cate',
        'vanue',
        'slug',
        'link',
        'time',
        'description',
        'status',
        'created_by',
        'updated_by'
    ];

    protected $table = 'events';
    public function creator()
        {
            return $this->belongsTo(User::class, 'created_by');
        }

    public function editor()
        {
            return $this->belongsTo(User::class, 'updated_by');
        }
}
