<?php

namespace App\UseCases\Admin;

use App\Models\Report;
use App\Services\ReportCountService;

/**
 * 報告削除ユースケース（管理者用）。
 *
 * 公開中の報告を削除する場合は report_count をデクリメントする。
 */
class DestroyReportUseCase
{
    /**
     * @param  ReportCountService  $reportCountService  報告件数管理サービス
     */
    public function __construct(private readonly ReportCountService $reportCountService) {}

    /**
     * 報告を削除する。
     *
     * @param  Report  $report  削除対象の報告
     */
    public function execute(Report $report): void
    {
        if ($report->status === Report::STATUS_PUBLIC) {
            $this->reportCountService->decrement($report->target);
        }

        $report->delete();
    }
}
