<?php

namespace App\Http\Controllers;

use App\Exceptions\BusinessException;
use App\Http\Requests\StoreRebuttalRequest;
use App\Models\Report;
use App\UseCases\StoreRebuttalUseCase;
use Illuminate\Http\RedirectResponse;

/**
 * 反論操作を担当するコントローラー。
 */
class RebuttalController extends Controller
{
    /**
     * 反論を新規作成する。
     *
     * @param  StoreRebuttalRequest  $request  バリデーション済みリクエスト
     * @param  Report  $report  反論対象の報告
     * @param  StoreRebuttalUseCase  $useCase  反論作成ユースケース
     *
     * @throws BusinessException 既に反論が存在する場合
     */
    public function store(StoreRebuttalRequest $request, Report $report, StoreRebuttalUseCase $useCase): RedirectResponse
    {
        try {
            $useCase->execute($request->user(), $report, $request->validated());
        } catch (BusinessException $e) {
            return back()->withErrors([$e->getField() => $e->getMessage()]);
        }

        return back()->with('flash', ['success' => '反論を投稿しました。']);
    }
}
