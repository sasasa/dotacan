<?php

namespace Tests\Unit\Services;

use App\Models\Flag;
use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use App\Services\FlagThresholdService;
use App\Services\ReportCountService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * FlagThresholdService の Unit テストクラス。
 *
 * 通報数が閾値に達した際の報告ステータス変更（保留化）と
 * report_count 減算の動作、既に保留・非表示の場合のスキップを検証する。
 */
class FlagThresholdServiceTest extends TestCase
{
    use RefreshDatabase;

    private FlagThresholdService $service;

    /**
     * テスト前に FlagThresholdService のインスタンスを生成する。
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new FlagThresholdService(new ReportCountService);
    }

    /**
     * 通報数が閾値未満の場合、報告ステータスが変化しないことを確認する。
     */
    public function test_below_threshold_does_not_hold_report(): void
    {
        $target = Target::factory()->create(['report_count' => 3]);
        $reporter = User::factory()->create();
        $report = Report::factory()->create([
            'target_id' => $target->id,
            'user_id' => $reporter->id,
            'status' => Report::STATUS_PUBLIC,
        ]);

        // Add 2 flags (threshold is 3)
        $flagUsers = User::factory(2)->create();
        foreach ($flagUsers as $flagUser) {
            Flag::factory()->create(['report_id' => $report->id, 'user_id' => $flagUser->id]);
        }

        $report->refresh();
        $this->service->checkAndHold($report);

        $this->assertEquals(Report::STATUS_PUBLIC, $report->fresh()->status);
        $this->assertEquals(3, $target->fresh()->report_count);
    }

    /**
     * 通報数が閾値に達した際に報告ステータスが保留中（PENDING）に変わることを確認する。
     */
    public function test_at_threshold_changes_status_to_pending(): void
    {
        $target = Target::factory()->create(['report_count' => 3]);
        $reporter = User::factory()->create();
        $report = Report::factory()->create([
            'target_id' => $target->id,
            'user_id' => $reporter->id,
            'status' => Report::STATUS_PUBLIC,
        ]);

        // Add 3 flags (equals threshold)
        $flagUsers = User::factory(3)->create();
        foreach ($flagUsers as $flagUser) {
            Flag::factory()->create(['report_id' => $report->id, 'user_id' => $flagUser->id]);
        }

        $report->refresh();
        $this->service->checkAndHold($report);

        $this->assertEquals(Report::STATUS_PENDING, $report->fresh()->status);
    }

    /**
     * 通報数が閾値に達した際に report_count が 1 減算されることを確認する。
     */
    public function test_at_threshold_decrements_report_count(): void
    {
        $target = Target::factory()->create(['report_count' => 3]);
        $reporter = User::factory()->create();
        $report = Report::factory()->create([
            'target_id' => $target->id,
            'user_id' => $reporter->id,
            'status' => Report::STATUS_PUBLIC,
        ]);

        $flagUsers = User::factory(3)->create();
        foreach ($flagUsers as $flagUser) {
            Flag::factory()->create(['report_id' => $report->id, 'user_id' => $flagUser->id]);
        }

        $report->refresh();
        $this->service->checkAndHold($report);

        $this->assertEquals(2, $target->fresh()->report_count);
    }

    /**
     * 既に保留中の報告は checkAndHold をスキップしてステータス・report_count が変化しないことを確認する。
     */
    public function test_already_pending_report_is_skipped(): void
    {
        $target = Target::factory()->create(['report_count' => 3]);
        $reporter = User::factory()->create();
        $report = Report::factory()->pending()->create([
            'target_id' => $target->id,
            'user_id' => $reporter->id,
        ]);

        $flagUsers = User::factory(3)->create();
        foreach ($flagUsers as $flagUser) {
            Flag::factory()->create(['report_id' => $report->id, 'user_id' => $flagUser->id]);
        }

        $report->refresh();
        $this->service->checkAndHold($report);

        // Status remains PENDING and report_count unchanged
        $this->assertEquals(Report::STATUS_PENDING, $report->fresh()->status);
        $this->assertEquals(3, $target->fresh()->report_count);
    }

    /**
     * 既に非表示の報告は checkAndHold をスキップしてステータス・report_count が変化しないことを確認する。
     */
    public function test_already_hidden_report_is_skipped(): void
    {
        $target = Target::factory()->create(['report_count' => 3]);
        $reporter = User::factory()->create();
        $report = Report::factory()->hidden()->create([
            'target_id' => $target->id,
            'user_id' => $reporter->id,
        ]);

        $flagUsers = User::factory(3)->create();
        foreach ($flagUsers as $flagUser) {
            Flag::factory()->create(['report_id' => $report->id, 'user_id' => $flagUser->id]);
        }

        $report->refresh();
        $this->service->checkAndHold($report);

        $this->assertEquals(Report::STATUS_HIDDEN, $report->fresh()->status);
        $this->assertEquals(3, $target->fresh()->report_count);
    }
}
