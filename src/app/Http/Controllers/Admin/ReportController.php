<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\UseCases\Admin\DestroyReportUseCase;
use App\UseCases\Admin\ListReportsUseCase;
use App\UseCases\Admin\UpdateReportStatusUseCase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * 管理者向け報告管理を担当するコントローラー。
 */
class ReportController extends Controller
{
    /**
     * 報告一覧を表示する（管理者用）。
     *
     * ステータス・キーワード・ソートのフィルタに対応する。
     *
     * @param  Request  $request  フィルタ条件を含むHTTPリクエスト
     * @param  ListReportsUseCase  $useCase  報告一覧取得ユースケース
     */
    public function index(Request $request, ListReportsUseCase $useCase): Response
    {
        $filters = [
            'status' => $request->input('status'),
            'keyword' => $request->input('keyword'),
            'sort' => $request->input('sort'),
        ];
        $reports = $useCase->execute($filters);

        return Inertia::render('Admin/Report/Index', [
            'reports' => $reports,
            'filters' => $filters,
        ]);
    }

    /**
     * 報告のステータスを更新する（管理者用）。
     *
     * @param  Request  $request  新ステータスを含むHTTPリクエスト
     * @param  Report  $report  対象の報告
     * @param  UpdateReportStatusUseCase  $useCase  ステータス更新ユースケース
     */
    public function updateStatus(Request $request, Report $report, UpdateReportStatusUseCase $useCase): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'integer', 'in:0,1,2'],
        ]);

        $useCase->execute($report, (int) $request->input('status'));

        return back()->with('flash', ['success' => 'ステータスを更新しました。']);
    }

    /**
     * 報告を削除する（管理者用）。
     *
     * @param  Report  $report  削除対象の報告
     * @param  DestroyReportUseCase  $useCase  報告削除ユースケース
     */
    public function destroy(Report $report, DestroyReportUseCase $useCase): RedirectResponse
    {
        $useCase->execute($report);

        return back()->with('flash', ['success' => '報告を削除しました。']);
    }
}
