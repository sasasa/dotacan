<?php

namespace App\UseCases\Admin;

use App\Models\Report;
use App\Services\ReportCountService;

/**
 * 報告ステータス更新ユースケース（管理者用）。
 *
 * ステータスの変化に応じて report_count を増減する。
 */
class UpdateReportStatusUseCase
{
    /**
     * @param  ReportCountService  $reportCountService  報告件数管理サービス
     */
    public function __construct(private readonly ReportCountService $reportCountService) {}

    /**
     * 報告のステータスを更新し、必要に応じて report_count を増減する。
     *
     * - 公開 → 非公開（保留/非表示）: デクリメント
     * - 非公開 → 公開: インクリメント
     *
     * @param  Report  $report  ステータスを更新する報告
     * @param  int  $newStatus  新しいステータス（Report::STATUS_* 定数）
     */
    public function execute(Report $report, int $newStatus): void
    {
        $oldStatus = $report->status;

        if ($oldStatus === $newStatus) {
            return;
        }

        $report->update(['status' => $newStatus]);

        // report_count の更新
        if ($oldStatus === Report::STATUS_PUBLIC && $newStatus !== Report::STATUS_PUBLIC) {
            $this->reportCountService->decrement($report->target);
        } elseif ($oldStatus !== Report::STATUS_PUBLIC && $newStatus === Report::STATUS_PUBLIC) {
            $this->reportCountService->increment($report->target);
        }
    }
}
