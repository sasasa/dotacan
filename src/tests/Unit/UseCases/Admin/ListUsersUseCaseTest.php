<?php

namespace Tests\Unit\UseCases\Admin;

use App\Models\User;
use App\UseCases\Admin\ListUsersUseCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ListUsersUseCase の Unit テストクラス。
 *
 * フィルターなし・キーワード（名前・メール）・ステータス（active / frozen / 空文字）・
 * 管理者除外などのケースで正しくユーザー一覧が返ることを検証する。
 */
class ListUsersUseCaseTest extends TestCase
{
    use RefreshDatabase;

    private ListUsersUseCase $useCase;

    /**
     * テスト前に ListUsersUseCase のインスタンスを生成する。
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->useCase = new ListUsersUseCase;
    }

    /**
     * フィルターなしで実行すると管理者を除く全ユーザーが返ることを確認する。
     */
    public function test_returns_all_non_admin_users_without_filters(): void
    {
        User::factory()->admin()->create();
        User::factory()->count(3)->create();

        $result = $this->useCase->execute([]);

        $this->assertEquals(3, $result->total());
    }

    /**
     * keyword フィルターで名前に一致するユーザーが絞り込まれることを確認する。
     */
    public function test_keyword_filter_matches_name(): void
    {
        User::factory()->create(['name' => '田中太郎']);
        User::factory()->create(['name' => '鈴木花子']);

        $result = $this->useCase->execute(['keyword' => '田中']);

        $this->assertEquals(1, $result->total());
        $this->assertEquals('田中太郎', $result->items()[0]->name);
    }

    /**
     * keyword フィルターでメールアドレスに一致するユーザーが絞り込まれることを確認する。
     */
    public function test_keyword_filter_matches_email(): void
    {
        User::factory()->create(['email' => 'tanaka@example.com']);
        User::factory()->create(['email' => 'suzuki@example.com']);

        $result = $this->useCase->execute(['keyword' => 'tanaka']);

        $this->assertEquals(1, $result->total());
    }

    /**
     * status=active フィルターで凍結ユーザーが除外されることを確認する。
     */
    public function test_status_active_filter_excludes_frozen_users(): void
    {
        User::factory()->count(2)->create();
        User::factory()->frozen()->create();

        $result = $this->useCase->execute(['status' => 'active']);

        $this->assertEquals(2, $result->total());
    }

    /**
     * status=frozen フィルターで凍結ユーザーのみ返ることを確認する。
     */
    public function test_status_frozen_filter_returns_only_frozen_users(): void
    {
        User::factory()->count(2)->create();
        User::factory()->frozen()->create();

        $result = $this->useCase->execute(['status' => 'frozen']);

        $this->assertEquals(1, $result->total());
    }

    /**
     * status が空文字の場合に全ユーザー（凍結含む）が返ることを確認する。
     */
    public function test_status_empty_string_returns_all_users(): void
    {
        User::factory()->count(2)->create();
        User::factory()->frozen()->create();

        // status='' は default 分岐に入り、全件返す
        $result = $this->useCase->execute(['status' => '']);

        $this->assertEquals(3, $result->total());
    }

    /**
     * 管理者ユーザーが結果から除外されることを確認する。
     */
    public function test_admin_users_are_excluded(): void
    {
        User::factory()->admin()->create();
        User::factory()->count(2)->create();

        $result = $this->useCase->execute([]);

        $this->assertEquals(2, $result->total());
    }
}
