<?php

namespace App\UseCases;

use App\Exceptions\BusinessException;
use App\Models\Rebuttal;
use App\Models\Report;
use App\Models\User;

/**
 * 反論作成ユースケース。
 *
 * 1報告につき1件のみ反論を投稿できる。
 */
class StoreRebuttalUseCase
{
    /**
     * 反論を作成する。
     *
     * @param  User  $user  反論を投稿するユーザー
     * @param  Report  $report  反論対象の報告
     * @param  array<string, mixed>  $data  バリデーション済みフォームデータ（body）
     * @return Rebuttal 作成した反論
     *
     * @throws BusinessException 既に反論が存在する場合
     */
    public function execute(User $user, Report $report, array $data): Rebuttal
    {
        if ($report->rebuttal()->exists()) {
            throw new BusinessException('この報告にはすでに反論が投稿されています。', 'report_id');
        }

        return Rebuttal::create([
            'report_id' => $report->id,
            'user_id' => $user->id,
            'body' => $data['body'],
        ]);
    }
}
