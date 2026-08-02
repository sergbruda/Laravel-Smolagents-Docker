<?php

namespace App\Models;

use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'xp',
        'streak',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | FILAMENT ACCESS
    |--------------------------------------------------------------------------
    */
    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */
    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ГЕЙМИФИКАЦИЯ (Твоя формула с квадратным корнем)
    |--------------------------------------------------------------------------
    */
    public function getLevelAttribute(): int
    {
        return floor(sqrt(($this->xp ?? 0) / 50)) + 1;
    }

    public function getXpPercentAttribute(): float
    {
        $lvl = $this->level;
        $currXp = ($lvl - 1) * ($lvl - 1) * 50;
        $nextXp = $lvl * $lvl * 50;
        
        if ($nextXp == $currXp) return 100.0;
        
        return (($this->xp ?? 0) - $currXp) / ($nextXp - $currXp) * 100;
    }

    // Адаптеры для красивой верстки (чтобы не ломать index.blade.php)
    public function getXpProgressAttribute(): int
    {
        return (int) round($this->xp_percent);
    }

    public function getXpForNextLevelAttribute(): int
    {
        $lvl = $this->level;
        return $lvl * $lvl * 50;
    }

    public function getXpRemainingAttribute(): int
    {
        return max(0, $this->xp_for_next_level - ($this->xp ?? 0));
    }
}
