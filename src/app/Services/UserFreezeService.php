<?php

namespace App\Services;

use App\Models\Report;
use App\Models\User;

/**
 * ユーザーの凍結・凍結解除と関連する報告ステータス変更を担うサービス。
 *
 * 凍結時は公開報告を非表示に、解除時は非表示報告を公開に戻し、
 * それぞれ report_count を増減する。
 */
class UserFreezeService
{
    /**
     * @param  ReportCountService  $reportCountService  報告件数管理サービス
     */
    public function __construct(private readonly ReportCountService $reportCountService) {}

    /**
     * ユーザーを凍結し、公開・保留中の報告を非表示にする。
     *
     * @param  User  $user  凍結対象のユーザー
     */
    public function freeze(User $user): void
    {
        $user->deleted_at = now();
        $user->save();

        // PUBLIC -> HIDDEN: report_count をデクリメント
        $publicReports = $user->reports()->where('status', Report::STATUS_PUBLIC)->with('target')->get();
        foreach ($publicReports as $report) {
            $this->reportCountService->decrement($report->target);
        }
        $user->reports()->where('status', Report::STATUS_PUBLIC)->update(['status' => Report::STATUS_HIDDEN]);

        // PENDING -> HIDDEN: report_count への影響なし
        $user->reports()->where('status', Report::STATUS_PENDING)->update(['status' => Report::STATUS_HIDDEN]);
    }

    /**
     * ユーザーの凍結を解除し、非表示の報告を公開に戻す。
     *
     * @param  User  $user  凍結解除対象のユーザー
     */
    public function unfreeze(User $user): void
    {
        $user->deleted_at = null;
        $user->save();

        // HIDDEN -> PUBLIC: report_count をインクリメント
        $hiddenReports = $user->reports()->where('status', Report::STATUS_HIDDEN)->with('target')->get();
        $user->reports()->where('status', Report::STATUS_HIDDEN)->update(['status' => Report::STATUS_PUBLIC]);

        foreach ($hiddenReports as $report) {
            $this->reportCountService->increment($report->target);
        }
    }
}
