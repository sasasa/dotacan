<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

/**
 * 認証（ログイン・ログアウト・レート制限）の Feature テストクラス。
 *
 * ログイン画面の表示・正常ログイン・誤パスワードでの失敗・
 * ログアウト・レートリミット超過時の挙動を検証する。
 */
class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ログイン画面が正常に表示されることを確認する。
     */
    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    /**
     * 正しい認証情報でログインできることを確認する。
     * ログイン後にホーム画面にリダイレクトされることも検証する。
     */
    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('home', absolute: false));
    }

    /**
     * 誤ったパスワードではログインできないことを確認する。
     */
    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    /**
     * ログアウトするとゲスト状態になりトップページにリダイレクトされることを確認する。
     */
    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    /**
     * ログイン試行が一定回数を超えるとレートリミットがかかりエラーになることを確認する。
     */
    public function test_login_is_throttled_after_too_many_attempts(): void
    {
        $user = User::factory()->create();

        // レートリミットキーをヒット済みにする（5回超過）
        $throttleKey = strtolower($user->email).'|127.0.0.1';
        RateLimiter::hit($throttleKey);
        RateLimiter::hit($throttleKey);
        RateLimiter::hit($throttleKey);
        RateLimiter::hit($throttleKey);
        RateLimiter::hit($throttleKey);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();

        RateLimiter::clear($throttleKey);
    }
}
