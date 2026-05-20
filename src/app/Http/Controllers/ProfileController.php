<?php

namespace App\Http\Controllers;

use App\Exceptions\BusinessException;
use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\UseCases\UpdatePasswordUseCase;
use App\UseCases\UpdateProfileUseCase;
use App\UseCases\DestroyUserUseCase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * プロフィール管理（閲覧・更新・退会）を担当するコントローラー。
 */
class ProfileController extends Controller
{
    /**
     * プロフィール編集画面を表示する。
     *
     * ログインユーザーの報告一覧（ページネーション付き）も渡す。
     *
     * @param  Request  $request  HTTPリクエスト
     */
    public function edit(Request $request): Response
    {
        $user = $request->user();
        $reports = $user->reports()
            ->with('target')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Profile/Edit', [
            'user' => $user,
            'reports' => $reports,
        ]);
    }

    /**
     * プロフィール情報を更新する。
     *
     * @param  UpdateProfileRequest  $request  バリデーション済みリクエスト
     * @param  UpdateProfileUseCase  $useCase  プロフィール更新ユースケース
     */
    public function update(UpdateProfileRequest $request, UpdateProfileUseCase $useCase): RedirectResponse
    {
        $useCase->execute($request->user(), $request->validated());

        return back()->with('flash', ['success' => '保存しました。']);
    }

    /**
     * パスワードを変更する。
     *
     * @param  UpdatePasswordRequest  $request  バリデーション済みリクエスト
     * @param  UpdatePasswordUseCase  $useCase  パスワード変更ユースケース
     */
    public function updatePassword(UpdatePasswordRequest $request, UpdatePasswordUseCase $useCase): RedirectResponse
    {
        $useCase->execute($request->user(), $request->validated()['password']);

        return back()->with('flash', ['success' => 'パスワードを変更しました。']);
    }

    /**
     * 退会確認画面を表示する。
     */
    public function confirmWithdrawal(): Response
    {
        return Inertia::render('Withdraw/Confirm');
    }

    /**
     * 退会処理を実行し、ログアウトしてログイン画面へリダイレクトする。
     *
     * @param  Request  $request  パスワードを含むHTTPリクエスト
     * @param  DestroyUserUseCase  $useCase  退会ユースケース
     *
     * @throws BusinessException パスワードが正しくない場合
     */
    public function destroy(Request $request, DestroyUserUseCase $useCase): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        try {
            $useCase->execute($request->user(), $request->input('password'));
        } catch (BusinessException $e) {
            return back()->withErrors([$e->getField() => $e->getMessage()]);
        }

        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('flash', ['success' => '退会が完了しました。']);
    }
}
