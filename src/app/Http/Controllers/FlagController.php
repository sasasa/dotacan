<?php

namespace App\Http\Controllers;

use App\Exceptions\BusinessException;
use App\Http\Requests\StoreFlagRequest;
use App\Models\Report;
use App\UseCases\StoreFlagUseCase;
use Illuminate\Http\RedirectResponse;

/**
 * 通報（フラグ）操作を担当するコントローラー。
 */
class FlagController extends Controller
{
    /**
     * 通報を新規作成する。
     *
     * @param  StoreFlagRequest  $request  バリデーション済みリクエスト
     * @param  Report  $report  通報対象の報告
     * @param  StoreFlagUseCase  $useCase  通報作成ユースケース
     *
     * @throws BusinessException 既に通報済みの場合
     */
    public function store(StoreFlagRequest $request, Report $report, StoreFlagUseCase $useCase): RedirectResponse
    {
        try {
            $useCase->execute($request->user(), $report, $request->validated());
        } catch (BusinessException $e) {
            return back()->withErrors([$e->getField() => $e->getMessage()]);
        }

        return back()->with('flash', ['success' => '通報しました。']);
    }
}
