<?php

namespace App\Services;

use App\Models\Report;

/**
 * 通報数の閾値チェックと報告の自動保留を担うサービス。
 *
 * 環境変数 FLAG_AUTO_HOLD_THRESHOLD で閾値を設定する（デフォルト: 3）。
 */
class FlagThresholdService
{
    /**
     * @param  ReportCountService  $reportCountService  報告件数管理サービス
     */
    public function __construct(private readonly ReportCountService $reportCountService) {}

    /**
     * 通報数が閾値に達した場合、報告を保留状態に変更する。
     *
     * すでに保留・非表示の場合は何もしない。
     *
     * @param  Report  $report  チェック対象の報告
     */
    public function checkAndHold(Report $report): void
    {
        if ($report->status !== Report::STATUS_PUBLIC) {
            return;
        }

        $threshold = (int) env('FLAG_AUTO_HOLD_THRESHOLD', 3);
        $flagCount = $report->flags()->count();

        if ($flagCount >= $threshold) {
            $this->reportCountService->decrement($report->target);
            $report->update(['status' => Report::STATUS_PENDING]);
        }
    }
}
