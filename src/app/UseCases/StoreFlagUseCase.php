<?php

namespace App\UseCases;

use App\Exceptions\BusinessException;
use App\Models\Flag;
use App\Models\Report;
use App\Models\User;
use App\Services\FlagThresholdService;

/**
 * 通報（フラグ）作成ユースケース。
 *
 * 重複チェック後に通報を作成し、閾値超過時は報告を自動保留にする。
 */
class StoreFlagUseCase
{
    /**
     * @param  FlagThresholdService  $flagThresholdService  通報閾値チェックサービス
     */
    public function __construct(private readonly FlagThresholdService $flagThresholdService) {}

    /**
     * 通報を作成する。
     *
     * @param  User  $user  通報するユーザー
     * @param  Report  $report  通報対象の報告
     * @param  array<string, mixed>  $data  バリデーション済みフォームデータ（reason, note）
     * @return Flag 作成した通報
     *
     * @throws BusinessException 同一報告への重複通報の場合
     */
    public function execute(User $user, Report $report, array $data): Flag
    {
        $exists = Flag::where('report_id', $report->id)->where('user_id', $user->id)->exists();
        if ($exists) {
            throw new BusinessException('この報告はすでに通報済みです。', 'report_id');
        }

        $flag = Flag::create([
            'report_id' => $report->id,
            'user_id' => $user->id,
            'reason' => $data['reason'],
            'note' => $data['note'] ?? null,
        ]);

        // 既に保留または非表示の場合はスキップ
        if (in_array($report->status, [Report::STATUS_PENDING, Report::STATUS_HIDDEN])) {
            return $flag;
        }

        $report->refresh();
        $this->flagThresholdService->checkAndHold($report);

        return $flag;
    }
}
