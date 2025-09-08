<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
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
        'user_type'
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

    public function profile() {
    return $this->hasOne(UserProfile::class);
}

public function educations() {
    return $this->hasMany(UserEducation::class);
}

public function experiences() {
    return $this->hasMany(UserExperience::class);
}

public function skills() {
    return $this->hasMany(UserSkill::class);
}

public function interests() {
    return $this->hasMany(UserInterest::class);
}
public function contacts() {
    return $this->hasOne(UserContact::class);
}

public function alumniInfo()
{
    return $this->hasOne(\App\Models\AlumniInfo::class);
}




public function blogs(){
    return $this->hasMany(Blog::class);
}

}
