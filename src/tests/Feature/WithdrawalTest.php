<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * 退会機能の Feature テストクラス。
 *
 * 退会確認画面の表示・正常退会・パスワード誤りでの失敗・
 * メールアドレスの匿名化・退会後の同メールアドレス再利用可否を検証する。
 */
class WithdrawalTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 認証済みユーザーが退会確認画面を表示できることを確認する。
     */
    public function test_withdrawal_confirmation_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('withdrawal.confirm'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page->component('Withdraw/Confirm'));
    }

    /**
     * 正しいパスワードで退会できることを確認する。
     * 退会後にログイン画面にリダイレクトされ、論理削除されることを検証する。
     */
    public function test_user_can_withdraw(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->delete(route('withdrawal.destroy'), [
            'password' => 'password',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertNotNull(User::withTrashed()->find($user->id)->deleted_at);
        $this->assertGuest();
    }

    /**
     * 誤ったパスワードで退会しようとするとバリデーションエラーになることを確認する。
     */
    public function test_withdrawal_fails_with_wrong_password(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->delete(route('withdrawal.destroy'), [
            'password' => 'wrong_password',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertNull($user->fresh()->deleted_at);
    }

    /**
     * 退会後に同じメールアドレスで新規ユーザーを作成できることを確認する。
     */
    public function test_original_email_can_be_reused_after_withdrawal(): void
    {
        $user = User::factory()->create(['email' => 'test@example.com']);

        $this->actingAs($user)->delete(route('withdrawal.destroy'), [
            'password' => 'password',
        ]);

        // 同じメールアドレスで新規ユーザーを作成できる
        $newUser = User::factory()->create(['email' => 'test@example.com']);
        $this->assertNotNull($newUser->id);
    }

    /**
     * 退会後にメールアドレスが匿名化（`{id}_deleted@deleted`形式）されることを確認する。
     */
    public function test_email_is_anonymized_after_withdrawal(): void
    {
        $user = User::factory()->create();
        $userId = $user->id;

        $this->actingAs($user)->delete(route('withdrawal.destroy'), [
            'password' => 'password',
        ]);

        $updated = User::withTrashed()->find($userId);
        $this->assertStringContainsString('_deleted@deleted', $updated->email);
    }

    /**
     * 未認証ユーザーが退会確認画面にアクセスするとログイン画面にリダイレクトされることを確認する。
     */
    public function test_unauthenticated_user_is_redirected_from_withdrawal(): void
    {
        $response = $this->get(route('withdrawal.confirm'));

        $response->assertRedirect(route('login'));
    }
}
