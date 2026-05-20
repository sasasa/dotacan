<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * 管理者向けユーザー管理機能のテストクラス。
 *
 * 管理者によるユーザー一覧の閲覧・凍結・凍結解除・強制退会、
 * および凍結時の報告非表示・カウント減算が正しく動作することを検証する。
 */
class AdminUserTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 非管理者ユーザーがユーザー管理一覧にアクセスすると 403 が返ることを確認する。
     */
    public function test_non_admin_user_gets_403_on_users_index(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.users.index'));

        $response->assertForbidden();
    }

    /**
     * 管理者ユーザーがユーザー管理一覧にアクセスできることを確認する。
     */
    public function test_admin_can_access_users_index(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page->component('Admin/User/Index'));
    }

    /**
     * 管理者がユーザーを凍結できることを確認する。
     * 凍結後にユーザーの deleted_at が設定されることを検証する。
     */
    public function test_admin_can_freeze_user(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($admin)->patch(route('admin.users.freeze', $user));

        $response->assertRedirect();
        $this->assertNotNull(User::withTrashed()->find($user->id)->deleted_at);
    }

    /**
     * ユーザーを凍結すると公開中の報告が非表示になり report_count が減算されることを確認する。
     */
    public function test_freeze_hides_public_reports(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 2]);
        $report = Report::factory()->create(['user_id' => $user->id, 'target_id' => $target->id, 'status' => Report::STATUS_PUBLIC]);

        $this->actingAs($admin)->patch(route('admin.users.freeze', $user));

        $this->assertEquals(Report::STATUS_HIDDEN, $report->fresh()->status);
        $this->assertEquals(1, $target->fresh()->report_count);
    }

    /**
     * 管理者が凍結ユーザーの凍結を解除できることを確認する。
     * 解除後に deleted_at が null になることを検証する。
     */
    public function test_admin_can_unfreeze_user(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->frozen()->create();

        $response = $this->actingAs($admin)->patch(route('admin.users.unfreeze', $user->id));

        $response->assertRedirect();
        $this->assertNull(User::find($user->id)->deleted_at);
    }

    /**
     * ユーザーの凍結を解除すると非表示の報告が公開に戻り report_count が増加することを確認する。
     */
    public function test_unfreeze_restores_hidden_reports_to_public(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->frozen()->create();
        $target = Target::factory()->create(['report_count' => 1]);
        $report = Report::factory()->hidden()->create(['user_id' => $user->id, 'target_id' => $target->id]);

        $this->actingAs($admin)->patch(route('admin.users.unfreeze', $user->id));

        $this->assertEquals(Report::STATUS_PUBLIC, $report->fresh()->status);
        $this->assertEquals(2, $target->fresh()->report_count);
    }

    /**
     * 管理者がユーザーを強制退会（論理削除）できることを確認する。
     */
    public function test_admin_can_force_withdraw_user(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $user->id));

        $response->assertRedirect();
        $this->assertNotNull(User::withTrashed()->find($user->id)->deleted_at);
    }

    /**
     * 非管理者ユーザーがユーザー凍結を実行しようとすると 403 が返ることを確認する。
     */
    public function test_non_admin_cannot_freeze_user(): void
    {
        $user = User::factory()->create();
        $target = User::factory()->create();

        $response = $this->actingAs($user)->patch(route('admin.users.freeze', $target));

        $response->assertForbidden();
    }

    /**
     * キーワードでユーザーを名前絞り込みできることを確認する。
     */
    public function test_users_index_can_filter_by_keyword(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create(['name' => '田中太郎', 'email' => 'tanaka@example.com']);
        User::factory()->create(['name' => '鈴木花子', 'email' => 'suzuki@example.com']);

        $response = $this->actingAs($admin)->get(route('admin.users.index', ['keyword' => '田中']));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/User/Index')
            ->where('users.total', 1)
        );
    }

    /**
     * ステータスフィルター「active」でアクティブユーザーのみ表示されることを確認する。
     */
    public function test_users_index_can_filter_active_users(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create();
        User::factory()->frozen()->create();

        $response = $this->actingAs($admin)->get(route('admin.users.index', ['status' => 'active']));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->where('users.total', 1)
        );
    }

    /**
     * ステータスフィルター「frozen」で凍結ユーザーのみ表示されることを確認する。
     */
    public function test_users_index_can_filter_frozen_users(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create();
        User::factory()->frozen()->create();

        $response = $this->actingAs($admin)->get(route('admin.users.index', ['status' => 'frozen']));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->where('users.total', 1)
        );
    }

    /**
     * ユーザー管理一覧から管理者自身が除外されることを確認する。
     */
    public function test_admin_is_excluded_from_users_index(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->count(2)->create();

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->where('users.total', 2) // 管理者自身は含まない
        );
    }

    /**
     * ステータスが空文字の場合に全ユーザー（凍結含む）が返ることを確認する。
     */
    public function test_users_index_with_empty_status_returns_all_users(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create();
        User::factory()->frozen()->create();

        // status='' (空文字) を明示的に送った場合は全件返す（default分岐）
        $response = $this->actingAs($admin)->get(route('admin.users.index', ['status' => '']));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->where('users.total', 2)
        );
    }
}
