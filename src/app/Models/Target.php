<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * ドタキャン報告の対象者。
 *
 * report_count は公開ステータス(0)の報告件数のキャッシュ。mass-assign 対象外。
 */
class Target extends Model
{
    use HasFactory;

    /**
     * @var array<int, string> 一括代入可能な属性
     */
    protected $fillable = [
        'name',
        'sns_account',
        'sns_platform',
        'area',
        'instrument',
    ];

    /**
     * この対象者への報告一覧を返す。
     *
     * @return HasMany<Report>
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}
