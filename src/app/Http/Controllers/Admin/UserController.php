<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\UseCases\Admin\ForceWithdrawUserUseCase;
use App\UseCases\Admin\FreezeUserUseCase;
use App\UseCases\Admin\ListUsersUseCase;
use App\UseCases\Admin\UnfreezeUserUseCase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * 管理者向けユーザー管理を担当するコントローラー。
 */
class UserController extends Controller
{
    /**
     * ユーザー一覧を表示する（管理者用）。
     *
     * キーワード・ステータスのフィルタに対応する。
     *
     * @param  Request  $request  フィルタ条件を含むHTTPリクエスト
     * @param  ListUsersUseCase  $useCase  ユーザー一覧取得ユースケース
     */
    public function index(Request $request, ListUsersUseCase $useCase): Response
    {
        $filters = [
            'keyword' => $request->input('keyword'),
            'status' => $request->input('status'),
        ];
        $users = $useCase->execute($filters);

        return Inertia::render('Admin/User/Index', [
            'users' => $users,
            'filters' => $filters,
        ]);
    }

    /**
     * ユーザーを凍結する（管理者用）。
     *
     * @param  User  $user  凍結対象のユーザー
     * @param  FreezeUserUseCase  $useCase  ユーザー凍結ユースケース
     */
    public function freeze(User $user, FreezeUserUseCase $useCase): RedirectResponse
    {
        $useCase->execute($user);

        return back()->with('flash', ['success' => 'ユーザーを凍結しました。']);
    }

    /**
     * ユーザーの凍結を解除する（管理者用）。
     *
     * ソフトデリートされたユーザーも対象とするため withTrashed で取得する。
     *
     * @param  Request  $request  HTTPリクエスト（ルートパラメータ user を使用）
     * @param  FreezeUserUseCase  $freezeUseCase  未使用（依存解決用）
     * @param  UnfreezeUserUseCase  $useCase  ユーザー凍結解除ユースケース
     */
    public function unfreeze(Request $request, FreezeUserUseCase $freezeUseCase, UnfreezeUserUseCase $useCase): RedirectResponse
    {
        $user = User::withTrashed()->findOrFail($request->route('user'));
        $useCase->execute($user);

        return back()->with('flash', ['success' => 'ユーザーの凍結を解除しました。']);
    }

    /**
     * ユーザーを強制退会させる（管理者用）。
     *
     * ソフトデリートされたユーザーも対象とするため withTrashed で取得する。
     *
     * @param  Request  $request  HTTPリクエスト（ルートパラメータ user を使用）
     * @param  ForceWithdrawUserUseCase  $useCase  強制退会ユースケース
     */
    public function destroy(Request $request, ForceWithdrawUserUseCase $useCase): RedirectResponse
    {
        $user = User::withTrashed()->findOrFail($request->route('user'));
        $useCase->execute($user);

        return back()->with('flash', ['success' => 'ユーザーを強制退会させました。']);
    }
}
