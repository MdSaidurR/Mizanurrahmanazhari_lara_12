<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Jetstream\HasTeams;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasProfilePhoto;
    use HasTeams;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function createdCategory()
        {
            return $this->hasMany(Category::class, 'created_by');
        }

   public function editedCategory()
        {
            return $this->hasMany(Category::class, 'updated_by');
        }

    public function createdVideo()
        {
            return $this->hasMany(Video::class, 'created_by');
        }

   public function editedVideo()
        {
            return $this->hasMany(Video::class, 'updated_by');
        }

    public function createdBlog()
        {
            return $this->hasMany(Blog::class, 'created_by');
        }

    public function editedBlog()
        {
            return $this->hasMany(Blog::class, 'updated_by');
        }

    public function createdMedia()
        {
            return $this->hasMany(Media::class, 'created_by');
        }
    public function editedMedia()
        {
            return $this->hasMany(Media::class, 'updated_by');
        }
     public function createdPhoto()
        {
            return $this->hasMany(Photo::class, 'created_by');
        }
    public function editedPhoto()
        {
            return $this->hasMany(Photo::class, 'updated_by');
        }

    public function createdBook()
        {
            return $this->hasMany(Book::class, 'created_by');
        }
    public function editedBook()
        {
            return $this->hasMany(Book::class, 'updated_by');
        }

    public function createdEvent()
        {
            return $this->hasMany(Event::class, 'created_by');
        }
    public function editedEvent()
        {
            return $this->hasMany(Event::class, 'updated_by');
        }
    public function createdHighlight()
        {
            return $this->hasMany(Highlights::class, 'created_by');
        }
    public function editedHighlight()
        {
            return $this->hasMany(Highlights::class, 'updated_by');
        }
}
