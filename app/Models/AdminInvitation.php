<?php

namespace App\Models;

use App\Mail\AdminInvite;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AdminInvitation extends Model
{
    public const DAYS = 7;

    protected $fillable = ['email', 'invited_by', 'token_hash', 'expires_at', 'accepted_at'];

    protected $hidden = ['token_hash'];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'accepted_at' => 'datetime'];
    }

    public function inviter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    public function status(): string
    {
        return $this->accepted_at ? 'Accepted' : ($this->expires_at->isPast() ? 'Expired' : 'Pending');
    }

    public static function findByToken(string $token): ?self
    {
        return self::where('token_hash', hash('sha256', $token))->first();
    }

    /** Issues a fresh link (the old one stops working) and queues the email. Only the hash is stored. */
    public function send(): void
    {
        $token = Str::random(64);
        $this->fill(['token_hash' => hash('sha256', $token), 'expires_at' => now()->addDays(self::DAYS)])->save();
        Mail::to($this->email)->queue(new AdminInvite($this, $token));
    }
}
