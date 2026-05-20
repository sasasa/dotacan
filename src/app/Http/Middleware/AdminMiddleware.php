<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * 管理者権限を確認するミドルウェア。
 *
 * 認証済みかつ is_admin が true のユーザー以外は 403 を返す。
 */
class AdminMiddleware
{
    /**
     * リクエストを処理し、管理者でなければ 403 を返す。
     *
     * @param  Request  $request  HTTPリクエスト
     * @param  Closure  $next  次のミドルウェア
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->is_admin) {
            abort(403, 'アクセス権限がありません。');
        }

        return $next($request);
    }
}
