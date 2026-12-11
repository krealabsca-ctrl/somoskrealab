<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;

class ContactMessage extends Model
{
    use Prunable;

    protected $fillable = [
        'name', 'email', 'service', 'message', 'locale',
        'ip_address', 'user_agent', 'mail_sent', 'read_at',
    ];

    protected function casts(): array
    {
        return [
            'mail_sent' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    /** Se borran solos a los 2 años (php artisan model:prune). */
    public function prunable(): Builder
    {
        return static::where('created_at', '<=', now()->subYears(2));
    }
}
