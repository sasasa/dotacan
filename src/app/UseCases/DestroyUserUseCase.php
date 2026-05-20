<?php

namespace App\UseCases;

use App\Exceptions\BusinessException;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * ユーザー退会ユースケース。
 *
 * パスワード照合後、メールアドレスを匿名化してソフトデリートする。
 */
class DestroyUserUseCase
{
    /**
     * 退会処理を実行する。
     *
     * @param  User  $user  退会するユーザー
     * @param  string  $password  確認用の平文パスワード
     *
     * @throws BusinessException パスワードが正しくない場合
     */
    public function execute(User $user, string $password): void
    {
        if (! Hash::check($password, $user->password)) {
            throw new BusinessException('パスワードが正しくありません。', 'password');
        }

        DB::transaction(function () use ($user) {
            $timestamp = now()->timestamp;
            $user->email = "{$user->id}_{$timestamp}_deleted@deleted";
            $user->deleted_at = now();
            $user->save();
        });
    }
}
