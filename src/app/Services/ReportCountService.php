<?php

namespace App\Services;

use App\Models\Target;

/**
 * 対象者の公開報告件数キャッシュ（report_count）を管理するサービス。
 *
 * 報告の作成・非公開化・公開化に伴いカウントを増減する。
 */
class ReportCountService
{
    /**
     * 対象者の report_count を 1 増やす。
     *
     * @param  Target  $target  カウントを増やす対象者
     */
    public function increment(Target $target): void
    {
        $target->increment('report_count');
    }

    /**
     * 対象者の report_count を 1 減らす（最小値は 0）。
     *
     * @param  Target  $target  カウントを減らす対象者
     */
    public function decrement(Target $target): void
    {
        $target->report_count = max(0, $target->report_count - 1);
        $target->save();
    }
}
