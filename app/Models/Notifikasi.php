<?php
// app/Models/Notifikasi.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tipe',
        'judul',
        'pesan',
        'data',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'data' => 'array',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByTipe($query, $tipe)
    {
        return $query->where('tipe', $tipe);
    }

    // Helper Methods
    public function markAsRead()
    {
        $this->update(['is_read' => true]);
    }

    public function getIconAttribute()
    {
        return match($this->tipe) {
            'jadwal_hari_ini' => 'bi-calendar-check',
            'reminder_input' => 'bi-exclamation-circle',
            'alert_alpa' => 'bi-person-x',
            default => 'bi-bell',
        };
    }

    public function getColorAttribute()
    {
        return match($this->tipe) {
            'jadwal_hari_ini' => 'primary',
            'reminder_input' => 'warning',
            'alert_alpa' => 'danger',
            default => 'info',
        };
    }
}