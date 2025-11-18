<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Http\Middleware\Authenticate;
use Dom\Attr;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Task;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected static function boot()
    {
        parent::boot();

        static::created(function ($user) {
            // Create default directory after user is created
            try {
                $user->directories()->create([
                    'name' => 'root',
                    'path' => '/',
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to create default directory: ' . $e->getMessage());
            }
        });
    }
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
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
    public function directories(){
        return $this->hasMany(DirectoryModel::class);
    }
    public function files(){
        return $this->hasMany(FileModel::class);
    }
}
