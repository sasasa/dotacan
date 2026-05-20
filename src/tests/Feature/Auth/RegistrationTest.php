<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ユーザー新規登録機能の Feature テストクラス。
 *
 * 登録画面の表示・必須項目を揃えた正常登録（メール認証案内へのリダイレクト）を検証する。
 */
class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 新規登録画面が正常に表示されることを確認する。
     */
    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    /**
     * 必要な情報を入力して新規登録できることを確認する。
     * 登録後にメール認証案内画面にリダイレクトされ、認証状態になることを検証する。
     */
    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => true,
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('verification.notice', absolute: false));
    }
}
