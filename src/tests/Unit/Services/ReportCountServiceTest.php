<?php

namespace Tests\Unit\Services;

use App\Models\Target;
use App\Services\ReportCountService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ReportCountService の Unit テストクラス。
 *
 * report_count のインクリメント・デクリメント・
 * および 0 未満にならないことを検証する。
 */
class ReportCountServiceTest extends TestCase
{
    use RefreshDatabase;

    private ReportCountService $service;

    /**
     * テスト前に ReportCountService のインスタンスを生成する。
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ReportCountService;
    }

    /**
     * increment() を呼ぶと report_count が 1 増加することを確認する。
     */
    public function test_increment_adds_one_to_report_count(): void
    {
        $target = Target::factory()->create(['report_count' => 5]);

        $this->service->increment($target);

        $this->assertEquals(6, $target->fresh()->report_count);
    }

    /**
     * decrement() を呼ぶと report_count が 1 減少することを確認する。
     */
    public function test_decrement_subtracts_one_from_report_count(): void
    {
        $target = Target::factory()->create(['report_count' => 5]);

        $this->service->decrement($target);

        $this->assertEquals(4, $target->fresh()->report_count);
    }

    /**
     * report_count が 0 の状態で decrement() を呼んでも 0 未満にならないことを確認する。
     */
    public function test_decrement_does_not_go_below_zero(): void
    {
        $target = Target::factory()->create(['report_count' => 0]);

        $this->service->decrement($target);

        $this->assertEquals(0, $target->fresh()->report_count);
    }

    /**
     * report_count が 1 の状態で decrement() を呼ぶと 0 になることを確認する。
     */
    public function test_decrement_from_one_results_in_zero(): void
    {
        $target = Target::factory()->create(['report_count' => 1]);

        $this->service->decrement($target);

        $this->assertEquals(0, $target->fresh()->report_count);
    }
}
