<?php

namespace Tests\Unit\UseCases\Admin;

use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use App\Services\ReportCountService;
use App\UseCases\Admin\UpdateReportStatusUseCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * UpdateReportStatusUseCase の Unit テストクラス。
 *
 * 報告ステータスの変更パターンに応じた report_count の増減（または変化なし）を検証する。
 * 公開⇔非公開の遷移で count が変わり、非公開間の遷移では変わらないことを確認する。
 */
class UpdateReportStatusUseCaseTest extends TestCase
{
    use RefreshDatabase;

    private UpdateReportStatusUseCase $useCase;

    /**
     * テスト前に UpdateReportStatusUseCase のインスタンスを生成する。
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->useCase = new UpdateReportStatusUseCase(new ReportCountService);
    }

    /**
     * テスト用に指定ステータスの報告と対象者を生成するヘルパーメソッド。
     *
     * @param  int  $status  報告の初期ステータス
     * @param  int  $reportCount  対象者の初期 report_count
     * @return array{0: Target, 1: Report}
     */
    private function makeReport(int $status, int $reportCount = 3): array
    {
        $user = User::factory()->create();
        $target = Target::factory()->create(['report_count' => $reportCount]);
        $report = Report::factory()->create(['user_id' => $user->id, 'target_id' => $target->id, 'status' => $status]);

        return [$target, $report];
    }

    /**
     * 公開 → 保留に変更すると report_count が 1 減少することを確認する。
     */
    public function test_public_to_pending_decrements_report_count(): void
    {
        [$target, $report] = $this->makeReport(Report::STATUS_PUBLIC);

        $this->useCase->execute($report, Report::STATUS_PENDING);

        $this->assertEquals(2, $target->fresh()->report_count);
    }

    /**
     * 公開 → 非表示に変更すると report_count が 1 減少することを確認する。
     */
    public function test_public_to_hidden_decrements_report_count(): void
    {
        [$target, $report] = $this->makeReport(Report::STATUS_PUBLIC);

        $this->useCase->execute($report, Report::STATUS_HIDDEN);

        $this->assertEquals(2, $target->fresh()->report_count);
    }

    /**
     * 保留 → 公開に変更すると report_count が 1 増加することを確認する。
     */
    public function test_pending_to_public_increments_report_count(): void
    {
        [$target, $report] = $this->makeReport(Report::STATUS_PENDING, 2);

        $this->useCase->execute($report, Report::STATUS_PUBLIC);

        $this->assertEquals(3, $target->fresh()->report_count);
    }

    /**
     * 非表示 → 公開に変更すると report_count が 1 増加することを確認する。
     */
    public function test_hidden_to_public_increments_report_count(): void
    {
        [$target, $report] = $this->makeReport(Report::STATUS_HIDDEN, 2);

        $this->useCase->execute($report, Report::STATUS_PUBLIC);

        $this->assertEquals(3, $target->fresh()->report_count);
    }

    /**
     * 保留 → 非表示に変更しても report_count が変化しないことを確認する。
     */
    public function test_pending_to_hidden_does_not_change_report_count(): void
    {
        [$target, $report] = $this->makeReport(Report::STATUS_PENDING, 2);

        $this->useCase->execute($report, Report::STATUS_HIDDEN);

        $this->assertEquals(2, $target->fresh()->report_count);
    }

    /**
     * 非表示 → 保留に変更しても report_count が変化しないことを確認する。
     */
    public function test_hidden_to_pending_does_not_change_report_count(): void
    {
        [$target, $report] = $this->makeReport(Report::STATUS_HIDDEN, 2);

        $this->useCase->execute($report, Report::STATUS_PENDING);

        $this->assertEquals(2, $target->fresh()->report_count);
    }

    /**
     * 同一ステータスを指定した場合、report_count もステータスも変化しないことを確認する。
     */
    public function test_same_status_does_nothing(): void
    {
        [$target, $report] = $this->makeReport(Report::STATUS_PUBLIC, 3);

        $this->useCase->execute($report, Report::STATUS_PUBLIC);

        $this->assertEquals(3, $target->fresh()->report_count);
        $this->assertEquals(Report::STATUS_PUBLIC, $report->fresh()->status);
    }
}
