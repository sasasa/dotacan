<?php

namespace App\UseCases;

use App\Models\Flag;
use App\Models\Target;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * 対象者詳細表示ユースケース。
 *
 * 対象者の公開・有効な報告一覧と、ログインユーザーが通報済みの報告ID一覧を返す。
 */
class ShowTargetUseCase
{
    /**
     * 対象者の詳細情報を取得する。
     *
     * @param  Target  $target  表示する対象者
     * @param  User|null  $currentUser  ログイン中のユーザー（未ログインの場合は null）
     * @return array{
     *     target: Target,
     *     reports: LengthAwarePaginator,
     *     flaggedReportIds: int[],
     *     myUserId: int|null
     * }
     */
    public function execute(Target $target, ?User $currentUser): array
    {
        $reports = $target->reports()
            ->public()
            ->active()
            ->with(['user', 'rebuttal.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $flaggedReportIds = [];
        if ($currentUser) {
            $flaggedReportIds = Flag::where('user_id', $currentUser->id)
                ->whereIn('report_id', $reports->pluck('id'))
                ->pluck('report_id')
                ->toArray();
        }

        return [
            'target' => $target,
            'reports' => $reports,
            'flaggedReportIds' => $flaggedReportIds,
            'myUserId' => $currentUser?->id,
        ];
    }
}
