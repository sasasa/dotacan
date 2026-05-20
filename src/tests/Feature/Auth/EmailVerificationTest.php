<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/**
 * メールアドレス確認機能の Feature テストクラス。
 *
 * 確認画面の表示・正常な確認・不正なハッシュでの失敗・
 * 認証済みユーザーのリダイレクト・確認メールの再送信を検証する。
 */
class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 未確認ユーザーがメール確認案内画面を表示できることを確認する。
     */
    public function test_email_verification_screen_can_be_rendered(): void
    {
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)->get('/verify-email');

        $response->assertStatus(200);
    }

    /**
     * 有効な署名付き URL でメールアドレスを確認できることを確認する。
     * Verified イベントが発火し、ホーム画面にリダイレクトされることを検証する。
     */
    public function test_email_can_be_verified(): void
    {
        $user = User::factory()->unverified()->create();

        Event::fake();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $response = $this->actingAs($user)->get($verificationUrl);

        Event::assertDispatched(Verified::class);
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $response->assertRedirect(route('home', absolute: false).'?verified=1');
    }

    /**
     * 不正なハッシュを含む確認 URL では認証が完了しないことを確認する。
     */
    public function test_email_is_not_verified_with_invalid_hash(): void
    {
        $user = User::factory()->unverified()->create();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1('wrong-email')]
        );

        $this->actingAs($user)->get($verificationUrl);

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    /**
     * すでにメール認証済みのユーザーが確認画面にアクセスするとリダイレクトされることを確認する。
     */
    public function test_already_verified_user_is_redirected_from_verify_email_page(): void
    {
        $user = User::factory()->create(); // email_verified_at はデフォルトで設定済み

        $response = $this->actingAs($user)->get('/verify-email');

        $response->assertRedirect();
    }

    /**
     * メール確認通知を再送信できることを確認する。
     * レスポンスに `verification-link-sent` ステータスが含まれることを検証する。
     */
    public function test_verification_notification_can_be_resent(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)->post('/email/verification-notification');

        $response->assertRedirect();
        $response->assertSessionHas('status', 'verification-link-sent');
    }

    /**
     * すでに認証済みのユーザーが確認通知を再送信しようとするとリダイレクトされることを確認する。
     */
    public function test_already_verified_user_is_redirected_when_resending_notification(): void
    {
        $user = User::factory()->create(); // 認証済み

        $response = $this->actingAs($user)->post('/email/verification-notification');

        $response->assertRedirect();
    }
}
