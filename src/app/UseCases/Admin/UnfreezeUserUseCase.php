<?php

namespace App\UseCases\Admin;

use App\Models\User;
use App\Services\UserFreezeService;

/**
 * ユーザー凍結解除ユースケース（管理者用）。
 *
 * UserFreezeService の unfreeze を利用してユーザーを凍結解除し、報告を公開に戻す。
 */
class UnfreezeUserUseCase
{
    /**
     * @param  UserFreezeService  $userFreezeService  ユーザー凍結サービス
     */
    public function __construct(private readonly UserFreezeService $userFreezeService) {}

    /**
     * ユーザーの凍結を解除する。
     *
     * @param  User  $user  凍結解除対象のユーザー
     */
    public function execute(User $user): void
    {
        $this->userFreezeService->unfreeze($user);
    }
}
