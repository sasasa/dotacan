<?php

namespace App\UseCases\Admin;

use App\Models\User;
use App\Services\UserFreezeService;

/**
 * ユーザー凍結ユースケース（管理者用）。
 *
 * UserFreezeService の freeze を利用してユーザーを凍結し、報告を非表示にする。
 */
class FreezeUserUseCase
{
    /**
     * @param  UserFreezeService  $userFreezeService  ユーザー凍結サービス
     */
    public function __construct(private readonly UserFreezeService $userFreezeService) {}

    /**
     * ユーザーを凍結する。
     *
     * @param  User  $user  凍結対象のユーザー
     */
    public function execute(User $user): void
    {
        $this->userFreezeService->freeze($user);
    }
}
