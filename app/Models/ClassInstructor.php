<?php

namespace App\Models;

use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Filament\Models\Contracts\FilamentUser;

class ClassInstructor  extends Authenticatable implements FilamentUser
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'full_name',
        'gender',
		'email',
        'phone_number',
        'description',
        'google_id', 
        'avatar',
        'last_login_at'        
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        // kalau kamu cuma punya 1 panel admin:
        return $panel->getId() === 'admin';
    }

    public function getFilamentName(): string
    {
        return $this->full_name
            ?? $this->name
            ?? $this->email
            ?? 'Instructor';
    } 
    public function getNameAttribute(): string
    {
        return $this->full_name
            ?? $this->email
            ?? 'Instructor';
    }  
}