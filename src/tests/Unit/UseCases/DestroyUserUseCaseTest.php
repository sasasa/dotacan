<?php

namespace Tests\Unit\UseCases;

use App\Exceptions\BusinessException;
use App\Models\User;
use App\UseCases\DestroyUserUseCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * DestroyUserUseCase の Unit テストクラス。
 *
 * パスワード誤り時の例外・正常退会時の論理削除・
 * メールアドレス匿名化・退会後の同メールアドレス再利用可否を検証する。
 */
class DestroyUserUseCaseTest extends TestCase
{
    use RefreshDatabase;

    private DestroyUserUseCase $useCase;

    /**
     * テスト前に DestroyUserUseCase のインスタンスを生成する。
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->useCase = new DestroyUserUseCase;
    }

    /**
     * 誤ったパスワードで execute() を呼ぶと BusinessException がスローされることを確認する。
     */
    public function test_throws_exception_when_password_is_wrong(): void
    {
        $user = User::factory()->create();

        $this->expectException(BusinessException::class);
        $this->useCase->execute($user, 'wrong_password');
    }

    /**
     * 正しいパスワードで execute() を呼ぶとユーザーが論理削除されることを確認する。
     */
    public function test_sets_deleted_at_on_successful_withdrawal(): void
    {
        $user = User::factory()->create();

        $this->useCase->execute($user, 'password');

        $this->assertNotNull(User::withTrashed()->find($user->id)->deleted_at);
    }

    /**
     * 退会後にメールアドレスが `{id}_deleted@deleted` 形式に書き換えられることを確認する。
     */
    public function test_rewrites_email_to_prevent_reregistration(): void
    {
        $user = User::factory()->create();
        $originalEmail = $user->email;
        $userId = $user->id;

        $this->useCase->execute($user, 'password');

        $updated = User::withTrashed()->find($userId);
        $this->assertNotEquals($originalEmail, $updated->email);
        $this->assertStringContainsString('_deleted@deleted', $updated->email);
        $this->assertStringStartsWith("{$userId}_", $updated->email);
    }

    /**
     * 退会後に同じメールアドレスで新規ユーザーを登録できることを確認する。
     */
    public function test_original_email_can_be_reused_after_withdrawal(): void
    {
        $user = User::factory()->create(['email' => 'original@example.com']);

        $this->useCase->execute($user, 'password');

        // 同じメールアドレスで新規登録が可能なことを確認
        $newUser = User::factory()->create(['email' => 'original@example.com']);
        $this->assertNotNull($newUser->id);
    }
}
