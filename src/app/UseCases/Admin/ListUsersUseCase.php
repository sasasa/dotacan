<?php

namespace App\UseCases\Admin;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * ユーザー一覧取得ユースケース（管理者用）。
 *
 * キーワード・ステータス（active / frozen）によるフィルタリングと
 * ページネーションに対応する。管理者ユーザーは対象外。
 */
class ListUsersUseCase
{
    /**
     * フィルタ条件を元にユーザー一覧を取得する。
     *
     * @param  array<string, mixed>  $filters  フィルタ条件（keyword / status）
     * @return LengthAwarePaginator ページネーション済みのユーザー一覧
     */
    public function execute(array $filters = []): LengthAwarePaginator
    {
        $query = User::withTrashed()
            ->withCount('reports')
            ->where('is_admin', false)
            ->orderBy('created_at', 'desc');

        if (! empty($filters['keyword'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['keyword']}%")
                    ->orWhere('email', 'like', "%{$filters['keyword']}%");
            });
        }

        if (isset($filters['status'])) {
            match ($filters['status']) {
                'frozen' => $query->onlyTrashed(),
                'active' => $query->whereNull('deleted_at'),
                default => null,
            };
        }

        return $query->paginate(20)->withQueryString();
    }
}
