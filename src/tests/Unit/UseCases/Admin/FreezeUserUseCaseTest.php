<?php

namespace Tests\Unit\UseCases\Admin;

use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use App\Services\ReportCountService;
use App\Services\UserFreezeService;
use App\UseCases\Admin\FreezeUserUseCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * FreezeUserUseCase の Unit テストクラス。
 *
 * ユーザー凍結ユースケースにより deleted_at の設定・
 * 公開報告の非表示化・report_count 減算が正しく動作することを検証する。
 */
class FreezeUserUseCaseTest extends TestCase
{
    use RefreshDatabase;

    private FreezeUserUseCase $useCase;

    /**
     * テスト前に FreezeUserUseCase のインスタンスを生成する。
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->useCase = new FreezeUserUseCase(
            new UserFreezeService(new ReportCountService)
        );
    }

    /**
     * execute() を呼ぶとユーザーの deleted_at が設定されることを確認する。
     */
    public function test_freeze_sets_deleted_at(): void
    {
        $user = User::factory()->create();

        $this->useCase->execute($user);

        $this->assertNotNull($user->fresh()->deleted_at);
    }

    /**
     * execute() を呼ぶと公開中の報告が非表示（HIDDEN）に変わることを確認する。
     */
    public function test_freeze_changes_public_reports_to_hidden(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 2]);
        $report = Report::factory()->create(['user_id' => $user->id, 'target_id' => $target->id, 'status' => Report::STATUS_PUBLIC]);

        $this->useCase->execute($user);

        $this->assertEquals(Report::STATUS_HIDDEN, $report->fresh()->status);
    }

    /**
     * execute() を呼ぶと公開中の報告分だけ report_count が減算されることを確認する。
     */
    public function test_freeze_decrements_report_count_correctly(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 3]);
        Report::factory()->create(['user_id' => $user->id, 'target_id' => $target->id, 'status' => Report::STATUS_PUBLIC]);
        Report::factory()->create(['user_id' => $user->id, 'target_id' => $target->id, 'status' => Report::STATUS_PUBLIC]);

        $this->useCase->execute($user);

        $this->assertEquals(1, $target->fresh()->report_count);
    }
}
