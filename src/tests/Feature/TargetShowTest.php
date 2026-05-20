<?php

namespace Tests\Feature;

use App\Models\Flag;
use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * 対象者詳細画面（TargetShow）の Feature テストクラス。
 *
 * 詳細画面のアクセス制御・保留中・非表示・アーカイブ済み報告の除外、
 * および通報済みレポート ID の渡し方を検証する。
 */
class TargetShowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 認証済みユーザーが対象者詳細画面にアクセスできることを確認する。
     */
    public function test_target_show_page_is_accessible(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create();

        $response = $this->actingAs($user)->get(route('targets.show', $target));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page->component('Target/Show'));
    }

    /**
     * 保留中（pending）の報告が対象者詳細に表示されないことを確認する。
     */
    public function test_pending_reports_are_not_shown(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create();
        $reporter = User::factory()->create();

        Report::factory()->pending()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        $response = $this->actingAs($user)->get(route('targets.show', $target));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Target/Show')
            ->where('reports.total', 0)
        );
    }

    /**
     * 非表示（hidden）の報告が対象者詳細に表示されないことを確認する。
     */
    public function test_hidden_reports_are_not_shown(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create();
        $reporter = User::factory()->create();

        Report::factory()->hidden()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        $response = $this->actingAs($user)->get(route('targets.show', $target));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Target/Show')
            ->where('reports.total', 0)
        );
    }

    /**
     * アーカイブ済みの報告が対象者詳細に表示されないことを確認する。
     */
    public function test_archived_reports_are_not_shown(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create();
        $reporter = User::factory()->create();

        Report::factory()->create([
            'user_id' => $reporter->id,
            'target_id' => $target->id,
            'status' => Report::STATUS_PUBLIC,
            'archived_at' => now()->subDay(),
        ]);

        $response = $this->actingAs($user)->get(route('targets.show', $target));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Target/Show')
            ->where('reports.total', 0)
        );
    }

    /**
     * 自分が通報した報告の ID が flaggedReportIds として画面に渡されることを確認する。
     */
    public function test_flagged_report_ids_are_passed_to_view(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create();
        $reporter = User::factory()->create();

        $report = Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);
        Flag::factory()->create(['report_id' => $report->id, 'user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('targets.show', $target));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Target/Show')
            ->has('flaggedReportIds', 1)
        );
    }
}
