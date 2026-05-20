<?php

namespace App\UseCases;

use App\Exceptions\BusinessException;
use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use App\Services\ReportArchiveService;
use App\Services\ReportCountService;
use Illuminate\Support\Facades\DB;

/**
 * ドタキャン報告作成ユースケース。
 *
 * 必要に応じて対象者を新規作成し、報告を登録して report_count をインクリメントする。
 * トランザクション内で対象者と報告の作成を行う。
 */
class StoreReportUseCase
{
    /**
     * @param  ReportCountService  $reportCountService  報告件数管理サービス
     * @param  ReportArchiveService  $reportArchiveService  アーカイブ日時算出サービス
     */
    public function __construct(
        private readonly ReportCountService $reportCountService,
        private readonly ReportArchiveService $reportArchiveService,
    ) {}

    /**
     * 報告を作成する。
     *
     * @param  User  $user  報告を投稿するユーザー
     * @param  array<string, mixed>  $data  バリデーション済みフォームデータ
     * @return Report 作成した報告
     *
     * @throws BusinessException 同一対象者への30日以内の重複報告の場合
     */
    public function execute(User $user, array $data): Report
    {
        $targetId = $data['target_id'] ?? null;

        // 30日以内の同一ユーザー・同一対象者への報告チェック
        if ($targetId) {
            $exists = Report::where('user_id', $user->id)
                ->where('target_id', $targetId)
                ->where('created_at', '>=', now()->subDays(30))
                ->exists();

            if ($exists) {
                throw new BusinessException('同一の対象者に対して30日以内に報告済みです。', 'target_id');
            }
        }

        return DB::transaction(function () use ($user, $data, $targetId) {
            // 新規対象者の作成
            if (! $targetId) {
                $target = Target::create([
                    'name' => $data['target_name'],
                    'sns_account' => $data['target_sns_account'],
                    'sns_platform' => $data['target_sns_platform'],
                    'area' => $data['target_area'] ?? null,
                    'instrument' => $data['target_instrument'] ?? null,
                ]);
                $targetId = $target->id;
            } else {
                $target = Target::findOrFail($targetId);
            }

            $report = Report::create([
                'user_id' => $user->id,
                'target_id' => $targetId,
                'cancelled_on' => $data['cancelled_on'],
                'notice_hours' => $data['notice_hours'] ?? null,
                'detail' => $data['detail'],
                'is_anonymous' => $data['is_anonymous'] ?? false,
                'status' => Report::STATUS_PUBLIC,
                'archived_at' => $this->reportArchiveService->archivedAt(),
            ]);

            $this->reportCountService->increment($target);

            return $report;
        });
    }
}
