<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * ドタキャン報告。
 *
 * archived_at が過去になったものは scopeActive で除外される。
 */
class Report extends Model
{
    use HasFactory;

    /** @var int 公開 */
    const STATUS_PUBLIC = 0;

    /** @var int 保留（通報閾値超過） */
    const STATUS_PENDING = 1;

    /** @var int 非表示（管理者操作・凍結） */
    const STATUS_HIDDEN = 2;

    /**
     * @var array<int, string> 一括代入可能な属性
     */
    protected $fillable = [
        'user_id',
        'target_id',
        'cancelled_on',
        'notice_hours',
        'detail',
        'is_anonymous',
        'status',
        'archived_at',
    ];

    /**
     * 属性のキャスト定義を返す。
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cancelled_on' => 'datetime',
            'is_anonymous' => 'boolean',
            'archived_at' => 'datetime',
        ];
    }

    /**
     * 公開ステータスの報告のみに絞り込むスコープ。
     *
     * @param  Builder<Report>  $query
     * @return Builder<Report>
     */
    public function scopePublic(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLIC);
    }

    /**
     * アーカイブされていない（有効な）報告のみに絞り込むスコープ。
     *
     * @param  Builder<Report>  $query
     * @return Builder<Report>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->whereNull('archived_at')
                ->orWhere('archived_at', '>', now());
        });
    }

    /**
     * この報告が紐付く対象者を返す。
     *
     * @return BelongsTo<Target, Report>
     */
    public function target(): BelongsTo
    {
        return $this->belongsTo(Target::class);
    }

    /**
     * この報告を投稿したユーザーを返す。
     *
     * @return BelongsTo<User, Report>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * この報告に対する反論を返す。
     *
     * @return HasOne<Rebuttal>
     */
    public function rebuttal(): HasOne
    {
        return $this->hasOne(Rebuttal::class);
    }

    /**
     * この報告に対する通報一覧を返す。
     *
     * @return HasMany<Flag>
     */
    public function flags(): HasMany
    {
        return $this->hasMany(Flag::class);
    }
}
