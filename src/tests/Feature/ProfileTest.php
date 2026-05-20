<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * プロフィール編集機能の Feature テストクラス。
 *
 * プロフィール表示・更新・パスワード変更・未認証リダイレクトなど、
 * マイページに関連する操作を検証する。
 */
class ProfileTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 認証済みユーザーがプロフィール編集画面を表示できることを確認する。
     */
    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('profile.edit'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page->component('Profile/Edit'));
    }

    /**
     * プロフィール（名前・地域）を更新できることを確認する。
     */
    public function test_profile_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('profile.edit'))
            ->patch(route('profile.update'), [
                'name' => '新しい名前',
                'area' => '東京都',
                'instrument' => 'ギター',
                'sns_url' => null,
            ]);

        $response->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertEquals('新しい名前', $user->name);
        $this->assertEquals('東京都', $user->area);
    }

    /**
     * 名前が空でプロフィール更新するとバリデーションエラーになることを確認する。
     */
    public function test_profile_update_validation_error_when_name_is_missing(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->patch(route('profile.update'), [
            'name' => '',
        ]);

        $response->assertSessionHasErrors('name');
    }

    /**
     * 不正な URL 形式の SNS URL を入力するとバリデーションエラーになることを確認する。
     */
    public function test_profile_update_validation_error_when_sns_url_is_invalid(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'テストユーザー',
            'sns_url' => 'not-a-url',
        ]);

        $response->assertSessionHasErrors('sns_url');
    }

    /**
     * 現在のパスワードが正しい場合にパスワードを変更できることを確認する。
     */
    public function test_password_can_be_changed(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from(route('profile.edit'))
            ->patch(route('profile.password'), [
                'current_password' => 'password',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ]);

        $response->assertSessionHasNoErrors();
    }

    /**
     * 現在のパスワードが誤っている場合にパスワード変更が失敗することを確認する。
     */
    public function test_password_change_fails_with_wrong_current_password(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->patch(route('profile.password'), [
            'current_password' => 'wrong_password',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertSessionHasErrors('current_password');
    }

    /**
     * 未認証ユーザーがプロフィール画面にアクセスするとログイン画面にリダイレクトされることを確認する。
     */
    public function test_unauthenticated_user_is_redirected_from_profile(): void
    {
        $response = $this->get(route('profile.edit'));

        $response->assertRedirect(route('login'));
    }
}
