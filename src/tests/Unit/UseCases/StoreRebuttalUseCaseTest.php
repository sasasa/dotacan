<?php

namespace Tests\Unit\UseCases;

use App\Exceptions\BusinessException;
use App\Models\Rebuttal;
use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use App\UseCases\StoreRebuttalUseCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * StoreRebuttalUseCase の Unit テストクラス。
 *
 * 反論の正常作成・二重反論時の BusinessException スローを検証する。
 */
class StoreRebuttalUseCaseTest extends TestCase
{
    use RefreshDatabase;

    private StoreRebuttalUseCase $useCase;

    /**
     * テスト前に StoreRebuttalUseCase のインスタンスを生成する。
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->useCase = new StoreRebuttalUseCase;
    }

    /**
     * execute() を呼ぶと反論が正常に作成されることを確認する。
     */
    public function test_creates_rebuttal_successfully(): void
    {
        $reporter = User::factory()->create();
        $target = Target::factory()->create();
        $report = Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);
        $rebuttalist = User::factory()->create();

        $data = ['body' => 'これは事実と異なります。'];

        $rebuttal = $this->useCase->execute($rebuttalist, $report, $data);

        $this->assertDatabaseHas('rebuttals', [
            'report_id' => $report->id,
            'user_id' => $rebuttalist->id,
            'body' => 'これは事実と異なります。',
        ]);
        $this->assertNotNull($rebuttal->id);
    }

    /**
     * 同一ユーザーが同一報告に二重反論しようとすると BusinessException がスローされることを確認する。
     */
    public function test_throws_exception_when_rebuttal_already_exists(): void
    {
        $reporter = User::factory()->create();
        $target = Target::factory()->create();
        $report = Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);
        $rebuttalist = User::factory()->create();

        // 既存の反論
        Rebuttal::factory()->create(['report_id' => $report->id, 'user_id' => $rebuttalist->id]);

        $this->expectException(BusinessException::class);
        $this->useCase->execute($rebuttalist, $report, ['body' => '二重反論']);
    }
}
