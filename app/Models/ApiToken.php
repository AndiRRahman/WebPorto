<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ApiToken extends Model
{
    protected $fillable = ['user_id', 'name', 'token', 'abilities', 'last_used_at', 'expires_at'];

    protected $hidden = ['token'];

    protected $casts = [
        'abilities' => 'array',
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Issue a new Bearer token for a user and return both model and plain-text token.
     *
     * @return array{model: self, plain_text_token: string}
     */
    public static function issue(User $user, string $name = 'api-client', ?array $abilities = ['*']): array
    {
        $plain = Str::random(64);

        $model = static::create([
            'user_id' => $user->id,
            'name' => $name,
            'token' => hash('sha256', $plain),
            'abilities' => $abilities,
        ]);

        return [
            'model' => $model,
            'plain_text_token' => $model->id . '|' . $plain,
        ];
    }

    public static function findByPlainText(string $bearer): ?self
    {
        $raw = str_contains($bearer, '|') ? explode('|', $bearer, 2)[1] : $bearer;
        if ($raw === '') {
            return null;
        }

        $record = static::with('user')->where('token', hash('sha256', $raw))->first();
        if (!$record) {
            return null;
        }

        if ($record->expires_at && $record->expires_at->isPast()) {
            return null;
        }

        return $record;
    }
}
