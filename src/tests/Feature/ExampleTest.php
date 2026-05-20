<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Feature テストの基本動作確認クラス。
 *
 * 未認証ユーザーのルートアクセス時にログインページへリダイレクトされることを確認する。
 */
class ExampleTest extends TestCase
{
    /**
     * 未認証ユーザーがホームにアクセスするとログイン画面にリダイレクトされることを確認する。
     */
    public function test_the_application_redirects_unauthenticated_users(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }
}
