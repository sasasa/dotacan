<?php

namespace Tests\Unit\Models;

use App\Models\Rebuttal;
use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Rebuttal モデルの Unit テストクラス。
 *
 * Rebuttal モデルのリレーション（Report・User への belongsTo）および
 * fillable が正しく動作することを検証する。
 */
class RebuttalModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Rebuttal が Report に belongsTo で関連付けられていることを確認する。
     */
    public function test_rebuttal_belongs_to_report(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create();
        $report = Report::factory()->create(['user_id' => $user->id, 'target_id' => $target->id]);
        $rebuttal = Rebuttal::factory()->create(['report_id' => $report->id, 'user_id' => $user->id]);

        $this->assertInstanceOf(Report::class, $rebuttal->report);
        $this->assertEquals($report->id, $rebuttal->report->id);
    }

    /**
     * Rebuttal が User に belongsTo で関連付けられていることを確認する。
     */
    public function test_rebuttal_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create();
        $report = Report::factory()->create(['user_id' => $user->id, 'target_id' => $target->id]);
        $rebuttal = Rebuttal::factory()->create(['report_id' => $report->id, 'user_id' => $user->id]);

        $this->assertInstanceOf(User::class, $rebuttal->user);
        $this->assertEquals($user->id, $rebuttal->user->id);
    }

    /**
     * Rebuttal::create() で一括代入（fillable）が正常に動作することを確認する。
     */
    public function test_rebuttal_is_fillable(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create();
        $report = Report::factory()->create(['user_id' => $user->id, 'target_id' => $target->id]);

        $rebuttal = Rebuttal::create([
            'report_id' => $report->id,
            'user_id' => $user->id,
            'body' => 'テスト反論内容',
        ]);

        $this->assertDatabaseHas('rebuttals', ['body' => 'テスト反論内容']);
    }
}
