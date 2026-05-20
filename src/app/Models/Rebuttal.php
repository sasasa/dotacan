<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * 反論モデル。
 *
 * 1つの報告に対して最大1件の反論が登録される。
 */
class Rebuttal extends Model
{
    use HasFactory;

    /**
     * @var array<int, string> 一括代入可能な属性
     */
    protected $fillable = [
        'report_id',
        'user_id',
        'body',
    ];

    /**
     * この反論が属する報告を返す。
     *
     * @return BelongsTo<Report, Rebuttal>
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    /**
     * この反論を投稿したユーザーを返す。
     *
     * @return BelongsTo<User, Rebuttal>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
