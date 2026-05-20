<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * アプリケーションユーザー。
 *
 * SoftDeletes で論理削除（凍結・退会）を管理する。is_admin は mass-assign 対象外。
 */
class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * @var array<int, string> 一括代入可能な属性
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'area',
        'instrument',
        'sns_url',
    ];

    /**
     * @var array<int, string> シリアライズ時に非表示にする属性
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * 属性のキャスト定義を返す。
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    /**
     * このユーザーが投稿した報告一覧を返す。
     *
     * @return HasMany<Report>
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    /**
     * このユーザーが投稿した反論一覧を返す。
     *
     * @return HasMany<Rebuttal>
     */
    public function rebuttals(): HasMany
    {
        return $this->hasMany(Rebuttal::class);
    }

    /**
     * このユーザーが行った通報一覧を返す。
     *
     * @return HasMany<Flag>
     */
    public function flags(): HasMany
    {
        return $this->hasMany(Flag::class);
    }
}
