<?php

namespace App\UseCases;

use App\Models\User;

/**
 * プロフィール更新ユースケース。
 *
 * name・area・instrument・sns_url を更新する。
 */
class UpdateProfileUseCase
{
    /**
     * プロフィールを更新する。
     *
     * @param  User  $user  更新対象のユーザー
     * @param  array<string, mixed>  $data  バリデーション済みフォームデータ
     */
    public function execute(User $user, array $data): void
    {
        $user->update([
            'name' => $data['name'],
            'area' => $data['area'] ?? null,
            'instrument' => $data['instrument'] ?? null,
            'sns_url' => $data['sns_url'] ?? null,
        ]);
    }
}
