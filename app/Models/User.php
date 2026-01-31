<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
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

    // Check if the user has admin, teacher or coordinator role
    public function isAdmin(): bool
    {
        return $this->role === \App\Enums\UserRole::ADMIN->value;
    }

    public function isCoordinator(): bool
    {
        return $this->role === \App\Enums\UserRole::COORDINATOR->value;
    }

    public function isTeacher(): bool
    {
        return $this->role === \App\Enums\UserRole::TEACHER->value;
    }

    // Coordinators - get all teachers assigned to the coordinator
    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'coordinator_teacher', 'coordinator_id', 'teacher_id');
    }

    // Teacher - get all coordinators assigned to the teacher
    public function coordinators(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'coordinator_teacher', 'teacher_id', 'coordinator_id');
    }

    // Teacher - get all students assigned to the teacher
    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'teacher_id');    
    }
}
