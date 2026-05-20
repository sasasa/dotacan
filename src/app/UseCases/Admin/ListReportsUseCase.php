<?php

namespace App\UseCases\Admin;

use App\Models\Report;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * 報告一覧取得ユースケース（管理者用）。
 *
 * ステータス・キーワード・ソートによるフィルタリングと
 * ページネーションに対応する。デフォルトは保留中（STATUS_PENDING）の報告のみ表示。
 */
class ListReportsUseCase
{
    /**
     * フィルタ条件を元に報告一覧を取得する。
     *
     * @param  array<string, mixed>  $filters  フィルタ条件（status / keyword / sort）
     * @return LengthAwarePaginator ページネーション済みの報告一覧
     */
    public function execute(array $filters = []): LengthAwarePaginator
    {
        $query = Report::with(['user', 'target', 'rebuttal.user', 'flags'])
            ->withCount('flags')
            ->withCount('rebuttal as rebuttal_count');

        $status = $filters['status'] ?? null;
        if ($status !== null && $status !== 'all') {
            // 特定ステータスでフィルタ
            $query->where('status', $status);
        } elseif ($status === null) {
            // 初期表示（クエリパラメータなし）: デフォルトは保留中のみ表示
            $query->where('status', Report::STATUS_PENDING);
        }
        // $status === 'all': フィルタなし → 全件表示

        if (! empty($filters['keyword'])) {
            $query->whereHas('target', function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['keyword']}%")
                    ->orWhere('sns_account', 'like', "%{$filters['keyword']}%");
            });
        }

        $sort = $filters['sort'] ?? 'newest';
        match ($sort) {
            'flags' => $query->orderByDesc('flags_count'),
            'rebuttal' => $query->orderByDesc('rebuttal_count'),
            default => $query->orderByDesc('created_at'),
        };

        return $query->paginate(20)->withQueryString();
    }
}
