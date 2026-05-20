<?php

namespace App\Services;

use Carbon\Carbon;

/**
 * 報告アーカイブ日時を算出するサービス。
 *
 * 環境変数 REPORT_ARCHIVE_YEARS で保持年数を設定する（デフォルト: 2）。
 */
class ReportArchiveService
{
    /**
     * 現在日時から REPORT_ARCHIVE_YEARS 年後の Carbon インスタンスを返す。
     *
     * @return Carbon アーカイブ日時
     */
    public function archivedAt(): Carbon
    {
        $years = (int) env('REPORT_ARCHIVE_YEARS', 2);

        return now()->addYears($years);
    }
}
