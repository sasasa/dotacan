<?php

namespace App\UseCases\Admin;

use App\Models\User;
use App\Services\UserFreezeService;

/**
 * ユーザー強制退会ユースケース（管理者用）。
 *
 * UserFreezeService の freeze を利用してユーザーをソフトデリートする。
 */
class ForceWithdrawUserUseCase
{
    /**
     * @param  UserFreezeService  $userFreezeService  ユーザー凍結サービス
     */
    public function __construct(private readonly UserFreezeService $userFreezeService) {}

    /**
     * ユーザーを強制退会させる。
     *
     * @param  User  $user  強制退会対象のユーザー
     */
    public function execute(User $user): void
    {
        $this->userFreezeService->freeze($user);
    }
}
