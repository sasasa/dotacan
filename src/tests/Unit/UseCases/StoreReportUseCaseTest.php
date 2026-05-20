<?php

namespace Tests\Unit\UseCases;

use App\Exceptions\BusinessException;
use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use App\Services\ReportArchiveService;
use App\Services\ReportCountService;
use App\UseCases\StoreReportUseCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * StoreReportUseCase の Unit テストクラス。
 *
 * 報告の正常作成・report_count 増加・30日制限・30日経過後の再報告許可・
 * 新規対象者の同時作成・archived_at の自動設定を検証する。
 */
class StoreReportUseCaseTest extends TestCase
{
    use RefreshDatabase;

    private StoreReportUseCase $useCase;

    /**
     * テスト前に StoreReportUseCase のインスタンスを生成する。
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->useCase = new StoreReportUseCase(new ReportCountService, new ReportArchiveService);
    }

    /**
     * execute() を呼ぶと報告が作成され report_count が 1 増加することを確認する。
     */
    public function test_creates_report_and_increments_report_count(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 0]);

        $data = [
            'target_id' => $target->id,
            'cancelled_on' => now()->subDays(5)->format('Y-m-d'),
            'notice_hours' => 2,
            'detail' => 'テスト報告内容',
            'is_anonymous' => false,
        ];

        $report = $this->useCase->execute($user, $data);

        $this->assertDatabaseHas('reports', ['id' => $report->id, 'user_id' => $user->id]);
        $this->assertEquals(1, $target->fresh()->report_count);
    }

    /**
     * 30 日以内に同一対象者への報告が存在する場合、BusinessException がスローされることを確認する。
     */
    public function test_throws_exception_for_duplicate_report_within_30_days(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 1]);

        // 既存報告（25日前）
        Report::factory()->create([
            'user_id' => $user->id,
            'target_id' => $target->id,
            'created_at' => now()->subDays(25),
        ]);

        $data = [
            'target_id' => $target->id,
            'cancelled_on' => now()->subDays(1)->format('Y-m-d'),
            'detail' => '再報告',
            'is_anonymous' => false,
        ];

        $this->expectException(BusinessException::class);
        $this->useCase->execute($user, $data);
    }

    /**
     * 前回の報告から 30 日以上経過している場合に報告を作成できることを確認する。
     */
    public function test_allows_report_after_30_days(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 1]);

        // 既存報告（31日前）
        Report::factory()->create([
            'user_id' => $user->id,
            'target_id' => $target->id,
            'created_at' => now()->subDays(31),
        ]);

        $data = [
            'target_id' => $target->id,
            'cancelled_on' => now()->subDays(1)->format('Y-m-d'),
            'detail' => '30日経過後の再報告',
            'is_anonymous' => false,
        ];

        $report = $this->useCase->execute($user, $data);

        $this->assertNotNull($report->id);
    }

    /**
     * target_id が指定されない場合、新規対象者を同時に作成して報告を登録できることを確認する。
     */
    public function test_creates_new_target_when_target_id_not_provided(): void
    {
        $user = User::factory()->create();

        $data = [
            'target_name' => '新規対象者',
            'target_sns_account' => '@newuser',
            'target_sns_platform' => 'twitter',
            'target_area' => '東京都',
            'target_instrument' => 'ギター',
            'cancelled_on' => now()->subDays(1)->format('Y-m-d'),
            'detail' => '新規対象者への報告',
            'is_anonymous' => false,
        ];

        $report = $this->useCase->execute($user, $data);

        $this->assertDatabaseHas('targets', ['name' => '新規対象者', 'sns_account' => '@newuser']);
        $this->assertNotNull($report->id);
        $this->assertEquals(1, Target::where('name', '新規対象者')->first()->report_count);
    }

    /**
     * 報告作成時に archived_at が現在から 2 年後に設定されることを確認する。
     */
    public function test_archived_at_is_set_to_two_years_from_now(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 0]);

        $data = [
            'target_id' => $target->id,
            'cancelled_on' => now()->subDays(1)->format('Y-m-d'),
            'detail' => 'アーカイブ日時テスト',
            'is_anonymous' => false,
        ];

        $report = $this->useCase->execute($user, $data);

        $this->assertNotNull($report->archived_at);
        $this->assertEqualsWithDelta(
            now()->addYears(2)->timestamp,
            $report->archived_at->timestamp,
            5
        );
    }
}
