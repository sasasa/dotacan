<?php

namespace App\UseCases;

use App\Models\Report;
use App\Models\Target;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * 対象者検索ユースケース。
 *
 * キーワード検索とソート（report_count / latest）に対応したページネーション結果を返す。
 */
class SearchTargetUseCase
{
    /**
     * 対象者一覧をキーワード・ソート条件で検索してページネーション結果を返す。
     *
     * @param  string|null  $keyword  検索キーワード（name または sns_account に部分一致）
     * @param  string  $sort  ソート方法（'report_count': 報告数降順 / 'latest': 最新報告日降順）
     * @return LengthAwarePaginator ページネーション済みの対象者一覧
     */
    public function execute(?string $keyword, string $sort = 'report_count'): LengthAwarePaginator
    {
        $latestReportSubquery = Report::selectRaw('MAX(created_at)')
            ->whereColumn('target_id', 'targets.id')
            ->where('status', Report::STATUS_PUBLIC)
            ->where(function ($q) {
                $q->whereNull('archived_at')->orWhere('archived_at', '>', now());
            });

        $query = Target::select('targets.*')
            ->addSelect(['latest_report_at' => $latestReportSubquery]);

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('sns_account', 'like', "%{$keyword}%");
            });
        }

        if ($sort === 'latest') {
            $query->orderByDesc('latest_report_at');
        } else {
            $query->orderBy('report_count', 'desc');
        }

        return $query->paginate(20)->withQueryString();
    }
}
