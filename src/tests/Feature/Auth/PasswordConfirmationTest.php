<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * パスワード再確認機能の Feature テストクラス。
 *
 * パスワード確認画面の表示・正常な確認・誤ったパスワードでの失敗を検証する。
 */
class PasswordConfirmationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * パスワード確認画面が正常に表示されることを確認する。
     */
    public function test_confirm_password_screen_can_be_rendered(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/confirm-password');

        $response->assertStatus(200);
    }

    /**
     * 正しいパスワードを入力するとパスワード確認が成功することを確認する。
     */
    public function test_password_can_be_confirmed(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/confirm-password', [
            'password' => 'password',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
    }

    /**
     * 誤ったパスワードを入力するとパスワード確認が失敗してエラーが返ることを確認する。
     */
    public function test_password_is_not_confirmed_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/confirm-password', [
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors();
    }
}
