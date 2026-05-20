<?php

namespace App\UseCases;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * パスワード変更ユースケース。
 *
 * 新しいパスワードをハッシュ化してユーザーレコードを更新する。
 */
class UpdatePasswordUseCase
{
    /**
     * パスワードを変更する。
     *
     * @param  User  $user  パスワードを変更するユーザー
     * @param  string  $newPassword  新しい平文パスワード
     */
    public function execute(User $user, string $newPassword): void
    {
        $user->update([
            'password' => Hash::make($newPassword),
        ]);
    }
}
