<?php

namespace Tests\Unit\Services;

use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use App\Services\ReportCountService;
use App\Services\UserFreezeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * UserFreezeService の Unit テストクラス。
 *
 * ユーザー凍結（freeze）・凍結解除（unfreeze）時の
 * deleted_at 設定・報告ステータス変更・report_count の増減を検証する。
 */
class UserFreezeServiceTest extends TestCase
{
    use RefreshDatabase;

    private UserFreezeService $service;

    /**
     * テスト前に UserFreezeService のインスタンスを生成する。
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new UserFreezeService(new ReportCountService);
    }

    /**
     * freeze() を呼ぶとユーザーの deleted_at が設定されることを確認する。
     */
    public function test_freeze_sets_deleted_at(): void
    {
        $user = User::factory()->create();

        $this->service->freeze($user);

        $this->assertNotNull($user->fresh()->deleted_at);
    }

    /**
     * freeze() を呼ぶと公開中の報告が非表示（HIDDEN）に変わることを確認する。
     */
    public function test_freeze_changes_public_reports_to_hidden(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 2]);
        $report1 = Report::factory()->create(['user_id' => $user->id, 'target_id' => $target->id, 'status' => Report::STATUS_PUBLIC]);
        $report2 = Report::factory()->create(['user_id' => $user->id, 'target_id' => $target->id, 'status' => Report::STATUS_PUBLIC]);

        $this->service->freeze($user);

        $this->assertEquals(Report::STATUS_HIDDEN, $report1->fresh()->status);
        $this->assertEquals(Report::STATUS_HIDDEN, $report2->fresh()->status);
    }

    /**
     * freeze() を呼ぶと保留中の報告も非表示（HIDDEN）に変わることを確認する。
     */
    public function test_freeze_changes_pending_reports_to_hidden(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 0]);
        $report = Report::factory()->pending()->create(['user_id' => $user->id, 'target_id' => $target->id]);

        $this->service->freeze($user);

        $this->assertEquals(Report::STATUS_HIDDEN, $report->fresh()->status);
    }

    /**
     * freeze() を呼ぶと公開中の報告分だけ report_count が減算されることを確認する（保留中分は対象外）。
     */
    public function test_freeze_decrements_report_count_for_public_reports_only(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 3]);
        Report::factory()->create(['user_id' => $user->id, 'target_id' => $target->id, 'status' => Report::STATUS_PUBLIC]);
        Report::factory()->create(['user_id' => $user->id, 'target_id' => $target->id, 'status' => Report::STATUS_PUBLIC]);
        Report::factory()->pending()->create(['user_id' => $user->id, 'target_id' => $target->id]);

        $this->service->freeze($user);

        // 2 public reports => report_count decremented by 2: 3 - 2 = 1
        $this->assertEquals(1, $target->fresh()->report_count);
    }

    /**
     * unfreeze() を呼ぶとユーザーの deleted_at が null になることを確認する。
     */
    public function test_unfreeze_clears_deleted_at(): void
    {
        $user = User::factory()->frozen()->create();

        $this->service->unfreeze($user);

        $this->assertNull($user->fresh()->deleted_at);
    }

    /**
     * unfreeze() を呼ぶと非表示の報告が公開（PUBLIC）に戻ることを確認する。
     */
    public function test_unfreeze_changes_hidden_reports_to_public(): void
    {
        $user = User::factory()->frozen()->create();
        $target = Target::factory()->create(['report_count' => 0]);
        $report1 = Report::factory()->hidden()->create(['user_id' => $user->id, 'target_id' => $target->id]);
        $report2 = Report::factory()->hidden()->create(['user_id' => $user->id, 'target_id' => $target->id]);

        $this->service->unfreeze($user);

        $this->assertEquals(Report::STATUS_PUBLIC, $report1->fresh()->status);
        $this->assertEquals(Report::STATUS_PUBLIC, $report2->fresh()->status);
    }

    /**
     * unfreeze() を呼ぶと非表示の報告分だけ report_count が増加することを確認する。
     */
    public function test_unfreeze_increments_report_count(): void
    {
        $user = User::factory()->frozen()->create();
        $target = Target::factory()->create(['report_count' => 1]);
        Report::factory()->hidden()->create(['user_id' => $user->id, 'target_id' => $target->id]);
        Report::factory()->hidden()->create(['user_id' => $user->id, 'target_id' => $target->id]);

        $this->service->unfreeze($user);

        // 2 hidden reports => report_count incremented by 2: 1 + 2 = 3
        $this->assertEquals(3, $target->fresh()->report_count);
    }
}
