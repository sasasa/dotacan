<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * 通報（フラグ）モデル。
 *
 * 1ユーザーが1報告に対して1件のみ登録可能。
 */
class Flag extends Model
{
    use HasFactory;

    /** @var int 通報理由: 虚偽報告 */
    const REASON_FALSE = 0;

    /** @var int 通報理由: 嫌がらせ */
    const REASON_HARASS = 1;

    /** @var int 通報理由: その他 */
    const REASON_OTHER = 2;

    /** @var bool タイムスタンプ（updated_at）は不使用 */
    public $timestamps = false;

    /**
     * @var array<int, string> 一括代入可能な属性
     */
    protected $fillable = [
        'report_id',
        'user_id',
        'reason',
        'note',
    ];

    /**
     * 属性のキャスト定義を返す。
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    /**
     * この通報が属する報告を返す。
     *
     * @return BelongsTo<Report, Flag>
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }
}
