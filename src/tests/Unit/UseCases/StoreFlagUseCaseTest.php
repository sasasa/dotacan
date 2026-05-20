<?php

namespace Tests\Unit\UseCases;

use App\Exceptions\BusinessException;
use App\Models\Flag;
use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use App\Services\FlagThresholdService;
use App\Services\ReportCountService;
use App\UseCases\StoreFlagUseCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * StoreFlagUseCase の Unit テストクラス。
 *
 * 通報の正常作成・二重通報時の例外・閾値到達による保留化・
 * 既に保留/非表示の報告への通報スキップを検証する。
 */
class StoreFlagUseCaseTest extends TestCase
{
    use RefreshDatabase;

    private StoreFlagUseCase $useCase;

    /**
     * テスト前に StoreFlagUseCase のインスタンスを生成する。
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->useCase = new StoreFlagUseCase(
            new FlagThresholdService(new ReportCountService)
        );
    }

    /**
     * execute() を呼ぶと通報が正常に作成されることを確認する。
     */
    public function test_creates_flag_successfully(): void
    {
        $flagger = User::factory()->create();
        $reporter = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 1]);
        $report = Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        $data = ['reason' => Flag::REASON_FALSE, 'note' => null];

        $flag = $this->useCase->execute($flagger, $report, $data);

        $this->assertDatabaseHas('flags', [
            'report_id' => $report->id,
            'user_id' => $flagger->id,
        ]);
        $this->assertNotNull($flag->id);
    }

    /**
     * 同一ユーザーが同一報告に二重通報しようとすると BusinessException がスローされることを確認する。
     */
    public function test_throws_exception_on_duplicate_flag(): void
    {
        $flagger = User::factory()->create();
        $reporter = User::factory()->create();
        $target = Target::factory()->create();
        $report = Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        // 既存の通報
        Flag::factory()->create(['report_id' => $report->id, 'user_id' => $flagger->id]);

        $this->expectException(BusinessException::class);
        $this->useCase->execute($flagger, $report, ['reason' => Flag::REASON_FALSE]);
    }

    /**
     * 3件目の通報（閾値到達）で報告が保留中になり report_count が減算されることを確認する。
     */
    public function test_report_becomes_pending_when_threshold_reached(): void
    {
        config(['FLAG_AUTO_HOLD_THRESHOLD' => 3]);

        $reporter = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 3]);
        $report = Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        // Add 2 flags first
        $flagUsers = User::factory(2)->create();
        foreach ($flagUsers as $flagUser) {
            Flag::factory()->create(['report_id' => $report->id, 'user_id' => $flagUser->id]);
        }

        // 3rd flag via useCase
        $thirdFlagger = User::factory()->create();
        $report->refresh();
        $this->useCase->execute($thirdFlagger, $report, ['reason' => Flag::REASON_HARASS]);

        $this->assertEquals(Report::STATUS_PENDING, $report->fresh()->status);
        $this->assertEquals(2, $target->fresh()->report_count);
    }

    /**
     * 既に保留中の報告への通報では閾値チェックがスキップされステータスが変化しないことを確認する。
     */
    public function test_threshold_check_is_skipped_when_report_is_pending(): void
    {
        $flagger = User::factory()->create();
        $reporter = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 0]);
        $report = Report::factory()->pending()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        $flag = $this->useCase->execute($flagger, $report, ['reason' => Flag::REASON_OTHER]);

        // ステータスは変わらず保留のまま
        $this->assertEquals(Report::STATUS_PENDING, $report->fresh()->status);
        $this->assertNotNull($flag->id);
    }

    /**
     * 既に非表示の報告への通報では閾値チェックがスキップされステータスが変化しないことを確認する。
     */
    public function test_threshold_check_is_skipped_when_report_is_hidden(): void
    {
        $flagger = User::factory()->create();
        $reporter = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 0]);
        $report = Report::factory()->hidden()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        $flag = $this->useCase->execute($flagger, $report, ['reason' => Flag::REASON_OTHER]);

        $this->assertEquals(Report::STATUS_HIDDEN, $report->fresh()->status);
        $this->assertNotNull($flag->id);
    }
}
