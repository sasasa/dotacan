<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * 管理者向け報告管理機能のテストクラス。
 *
 * 管理者による報告一覧の閲覧・ステータス変更・削除、
 * および report_count の増減が正しく動作することを検証する。
 */
class AdminReportTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 非管理者ユーザーが報告管理一覧にアクセスすると 403 が返ることを確認する。
     */
    public function test_non_admin_user_gets_403_on_reports_index(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.reports.index'));

        $response->assertForbidden();
    }

    /**
     * 管理者ユーザーが報告管理一覧にアクセスできることを確認する。
     */
    public function test_admin_can_access_reports_index(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.reports.index'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page->component('Admin/Report/Index'));
    }

    /**
     * 管理者が報告のステータスを更新できることを確認する。
     * 公開中の報告を非表示にすると report_count が 1 減少することも検証する。
     */
    public function test_admin_can_update_report_status(): void
    {
        $admin = User::factory()->admin()->create();
        $reporter = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 3]);
        $report = Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id, 'status' => Report::STATUS_PUBLIC]);

        $response = $this->actingAs($admin)->patch(route('admin.reports.status', $report), [
            'status' => Report::STATUS_HIDDEN,
        ]);

        $response->assertRedirect();
        $this->assertEquals(Report::STATUS_HIDDEN, $report->fresh()->status);
        $this->assertEquals(2, $target->fresh()->report_count);
    }

    /**
     * 保留中の報告を公開に変更すると report_count が 1 増加することを確認する。
     */
    public function test_status_change_from_pending_to_public_increments_report_count(): void
    {
        $admin = User::factory()->admin()->create();
        $reporter = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 2]);
        $report = Report::factory()->pending()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        $this->actingAs($admin)->patch(route('admin.reports.status', $report), [
            'status' => Report::STATUS_PUBLIC,
        ]);

        $this->assertEquals(Report::STATUS_PUBLIC, $report->fresh()->status);
        $this->assertEquals(3, $target->fresh()->report_count);
    }

    /**
     * 非公開ステータス間（保留 ⇔ 非表示）の変更では report_count が変化しないことを確認する。
     */
    public function test_status_change_between_non_public_statuses_does_not_change_report_count(): void
    {
        $admin = User::factory()->admin()->create();
        $reporter = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 2]);
        $report = Report::factory()->pending()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        $this->actingAs($admin)->patch(route('admin.reports.status', $report), [
            'status' => Report::STATUS_HIDDEN,
        ]);

        $this->assertEquals(2, $target->fresh()->report_count);
    }

    /**
     * 管理者が報告を削除できることを確認する。
     * 公開中の報告を削除すると report_count が 1 減少することも検証する。
     */
    public function test_admin_can_delete_report(): void
    {
        $admin = User::factory()->admin()->create();
        $reporter = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 3]);
        $report = Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id, 'status' => Report::STATUS_PUBLIC]);

        $response = $this->actingAs($admin)->delete(route('admin.reports.destroy', $report));

        $response->assertRedirect();
        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
        $this->assertEquals(2, $target->fresh()->report_count);
    }

    /**
     * 非公開の報告を削除しても report_count が変化しないことを確認する。
     */
    public function test_deleting_non_public_report_does_not_decrement_report_count(): void
    {
        $admin = User::factory()->admin()->create();
        $reporter = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 2]);
        $report = Report::factory()->pending()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        $this->actingAs($admin)->delete(route('admin.reports.destroy', $report));

        $this->assertEquals(2, $target->fresh()->report_count);
    }

    /**
     * 非管理者ユーザーが報告ステータスを変更しようとすると 403 が返ることを確認する。
     */
    public function test_non_admin_cannot_update_report_status(): void
    {
        $user = User::factory()->create();
        $reporter = User::factory()->create();
        $target = Target::factory()->create();
        $report = Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        $response = $this->actingAs($user)->patch(route('admin.reports.status', $report), [
            'status' => Report::STATUS_HIDDEN,
        ]);

        $response->assertForbidden();
    }

    /**
     * 報告管理一覧がデフォルトで保留中の報告のみ表示することを確認する。
     */
    public function test_reports_index_shows_pending_by_default(): void
    {
        $admin = User::factory()->admin()->create();
        $reporter = User::factory()->create();
        $target = Target::factory()->create();
        Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id, 'status' => Report::STATUS_PUBLIC]);
        Report::factory()->pending()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        $response = $this->actingAs($admin)->get(route('admin.reports.index'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Report/Index')
            ->where('reports.total', 1)
        );
    }

    /**
     * ステータスパラメータで報告一覧をフィルタリングできることを確認する。
     */
    public function test_reports_index_can_filter_by_status(): void
    {
        $admin = User::factory()->admin()->create();
        $reporter = User::factory()->create();
        $target = Target::factory()->create();
        Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id, 'status' => Report::STATUS_PUBLIC]);
        Report::factory()->pending()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        $response = $this->actingAs($admin)->get(route('admin.reports.index', ['status' => '0']));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->where('reports.total', 1)
        );
    }

    /**
     * キーワードで対象者名を絞り込んで報告一覧をフィルタリングできることを確認する。
     */
    public function test_reports_index_can_filter_by_keyword(): void
    {
        $admin = User::factory()->admin()->create();
        $reporter = User::factory()->create();
        $target1 = Target::factory()->create(['name' => '田中太郎']);
        $target2 = Target::factory()->create(['name' => '鈴木花子']);
        Report::factory()->pending()->create(['user_id' => $reporter->id, 'target_id' => $target1->id]);
        Report::factory()->pending()->create(['user_id' => $reporter->id, 'target_id' => $target2->id]);

        $response = $this->actingAs($admin)->get(route('admin.reports.index', ['status' => '1', 'keyword' => '田中']));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->where('reports.total', 1)
        );
    }
}
