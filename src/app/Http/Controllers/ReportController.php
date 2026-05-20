<?php

namespace App\Http\Controllers;

use App\Exceptions\BusinessException;
use App\Http\Requests\StoreReportRequest;
use App\Models\Target;
use App\UseCases\StoreReportUseCase;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * ドタキャン報告の作成・表示を担当するコントローラー。
 */
class ReportController extends Controller
{
    /**
     * 報告作成フォームを表示する。
     *
     * クエリパラメータ target_id・keyword を受け取り、フォームの初期値として渡す。
     */
    public function create(): Response
    {
        $targetId = request()->query('target_id');
        $target = $targetId ? Target::find($targetId) : null;

        return Inertia::render('Report/Create', [
            'targetId' => $targetId ? (int) $targetId : null,
            'target' => $target,
            'keyword' => request()->query('keyword'),
        ]);
    }

    /**
     * 報告を新規作成し、対象者詳細画面へリダイレクトする。
     *
     * @param  StoreReportRequest  $request  バリデーション済みリクエスト
     * @param  StoreReportUseCase  $useCase  報告作成ユースケース
     *
     * @throws BusinessException 同一対象者への30日以内の重複報告の場合
     */
    public function store(StoreReportRequest $request, StoreReportUseCase $useCase): RedirectResponse
    {
        try {
            $report = $useCase->execute($request->user(), $request->validated());
        } catch (BusinessException $e) {
            return back()->withErrors([$e->getField() => $e->getMessage()]);
        }

        return redirect()->route('targets.show', $report->target_id)
            ->with('flash', ['success' => '報告を投稿しました。']);
    }
}
