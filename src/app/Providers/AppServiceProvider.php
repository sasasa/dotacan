<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

/**
 * アプリケーションサービスの登録・起動を担うプロバイダー。
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * アプリケーションサービスを登録する。
     */
    public function register(): void
    {
        //
    }

    /**
     * アプリケーションサービスの起動処理を行う。
     *
     * Vite のプリフェッチを有効化する。
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);
    }
}
