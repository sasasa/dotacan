<?php

namespace Tests\Unit\UseCases\Admin;

use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use App\Services\ReportCountService;
use App\Services\UserFreezeService;
use App\UseCases\Admin\UnfreezeUserUseCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * UnfreezeUserUseCase の Unit テストクラス。
 *
 * ユーザー凍結解除ユースケースにより deleted_at のクリア・
 * 非表示報告の公開復元・report_count 増加が正しく動作することを検証する。
 */
class UnfreezeUserUseCaseTest extends TestCase
{
    use RefreshDatabase;

    private UnfreezeUserUseCase $useCase;

    /**
     * テスト前に UnfreezeUserUseCase のインスタンスを生成する。
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->useCase = new UnfreezeUserUseCase(
            new UserFreezeService(new ReportCountService)
        );
    }

    /**
     * execute() を呼ぶとユーザーの deleted_at が null になることを確認する。
     */
    public function test_unfreeze_clears_deleted_at(): void
    {
        $user = User::factory()->frozen()->create();

        $this->useCase->execute($user);

        $this->assertNull($user->fresh()->deleted_at);
    }

    /**
     * execute() を呼ぶと非表示の報告が公開（PUBLIC）に戻ることを確認する。
     */
    public function test_unfreeze_changes_hidden_reports_to_public(): void
    {
        $user = User::factory()->frozen()->create();
        $target = Target::factory()->create(['report_count' => 0]);
        $report = Report::factory()->hidden()->create(['user_id' => $user->id, 'target_id' => $target->id]);

        $this->useCase->execute($user);

        $this->assertEquals(Report::STATUS_PUBLIC, $report->fresh()->status);
    }

    /**
     * execute() を呼ぶと非表示の報告分だけ report_count が増加することを確認する。
     */
    public function test_unfreeze_increments_report_count_correctly(): void
    {
        $user = User::factory()->frozen()->create();
        $target = Target::factory()->create(['report_count' => 1]);
        Report::factory()->hidden()->create(['user_id' => $user->id, 'target_id' => $target->id]);
        Report::factory()->hidden()->create(['user_id' => $user->id, 'target_id' => $target->id]);

        $this->useCase->execute($user);

        $this->assertEquals(3, $target->fresh()->report_count);
    }
}
