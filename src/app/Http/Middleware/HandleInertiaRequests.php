<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

/**
 * Inertia.js リクエストを処理するミドルウェア。
 *
 * 全ページに共通する props（認証情報・フラッシュメッセージ）を共有する。
 */
class HandleInertiaRequests extends Middleware
{
    /**
     * 最初のページ訪問時に読み込むルートテンプレート名。
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * 現在のアセットバージョンを返す。
     *
     * @param  Request  $request  HTTPリクエスト
     * @return string|null アセットバージョン文字列
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * 全ページで共有するデフォルト props を定義する。
     *
     * auth.user（認証ユーザー情報）と flash（フラッシュメッセージ）を含む。
     *
     * @param  Request  $request  HTTPリクエスト
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
            ],
            'flash' => $request->session()->get('flash'),
        ];
    }
}
