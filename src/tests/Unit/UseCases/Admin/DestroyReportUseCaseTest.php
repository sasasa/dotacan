<?php

namespace Tests\Unit\UseCases\Admin;

use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use App\Services\ReportCountService;
use App\UseCases\Admin\DestroyReportUseCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * DestroyReportUseCase の Unit テストクラス。
 *
 * 報告の削除時に公開中かどうかによって report_count が
 * 変化するかしないかを検証する。
 */
class DestroyReportUseCaseTest extends TestCase
{
    use RefreshDatabase;

    private DestroyReportUseCase $useCase;

    /**
     * テスト前に DestroyReportUseCase のインスタンスを生成する。
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->useCase = new DestroyReportUseCase(new ReportCountService);
    }

    /**
     * 公開中の報告を削除すると report_count が 1 減算されることを確認する。
     */
    public function test_deleting_public_report_decrements_report_count(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 3]);
        $report = Report::factory()->create(['user_id' => $user->id, 'target_id' => $target->id, 'status' => Report::STATUS_PUBLIC]);

        $this->useCase->execute($report);

        $this->assertEquals(2, $target->fresh()->report_count);
        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
    }

    /**
     * 保留中の報告を削除しても report_count が変化しないことを確認する。
     */
    public function test_deleting_pending_report_does_not_change_report_count(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 2]);
        $report = Report::factory()->pending()->create(['user_id' => $user->id, 'target_id' => $target->id]);

        $this->useCase->execute($report);

        $this->assertEquals(2, $target->fresh()->report_count);
        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
    }

    /**
     * 非表示の報告を削除しても report_count が変化しないことを確認する。
     */
    public function test_deleting_hidden_report_does_not_change_report_count(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 2]);
        $report = Report::factory()->hidden()->create(['user_id' => $user->id, 'target_id' => $target->id]);

        $this->useCase->execute($report);

        $this->assertEquals(2, $target->fresh()->report_count);
        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
    }
}
