<?php

namespace App\Http\Controllers;

use App\Models\Target;
use App\UseCases\SearchTargetUseCase;
use App\UseCases\ShowTargetUseCase;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * ドタキャン対象者の一覧・詳細表示を担当するコントローラー。
 */
class TargetController extends Controller
{
    /**
     * 対象者一覧（ホーム画面）を表示する。
     *
     * キーワード検索・ソートに対応する。
     *
     * @param  Request  $request  キーワード・ソート条件を含むHTTPリクエスト
     * @param  SearchTargetUseCase  $useCase  対象者検索ユースケース
     */
    public function index(Request $request, SearchTargetUseCase $useCase): Response
    {
        $keyword = $request->query('keyword');
        $sort = $request->query('sort', 'report_count');

        $targets = $useCase->execute($keyword, $sort);

        return Inertia::render('Home/Index', [
            'targets' => $targets,
            'keyword' => $keyword,
            'sort' => $sort,
        ]);
    }

    /**
     * 対象者詳細画面を表示する。
     *
     * @param  Target  $target  表示対象者
     * @param  ShowTargetUseCase  $useCase  対象者詳細取得ユースケース
     */
    public function show(Target $target, ShowTargetUseCase $useCase): Response
    {
        $data = $useCase->execute($target, auth()->user());

        return Inertia::render('Target/Show', $data);
    }
}
