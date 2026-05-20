<?php

namespace Tests\Unit\Models;

use App\Models\Flag;
use App\Models\Rebuttal;
use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * User モデルの Unit テストクラス。
 *
 * User モデルの HasMany リレーション（rebuttals・flags・reports）が
 * 正しく定義されていることを検証する。
 */
class UserModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * User が複数の Rebuttal（反論）を持つことを確認する。
     */
    public function test_user_has_many_rebuttals(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create();
        $report = Report::factory()->create(['user_id' => $user->id, 'target_id' => $target->id]);
        Rebuttal::factory()->create(['report_id' => $report->id, 'user_id' => $user->id]);

        $this->assertCount(1, $user->rebuttals);
        $this->assertInstanceOf(Rebuttal::class, $user->rebuttals->first());
    }

    /**
     * User が複数の Flag（通報）を持つことを確認する。
     */
    public function test_user_has_many_flags(): void
    {
        $user = User::factory()->create();
        $reporter = User::factory()->create();
        $target = Target::factory()->create();
        $report = Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);
        Flag::factory()->create(['report_id' => $report->id, 'user_id' => $user->id]);

        $this->assertCount(1, $user->flags);
        $this->assertInstanceOf(Flag::class, $user->flags->first());
    }

    /**
     * User が複数の Report（報告）を持つことを確認する。
     */
    public function test_user_has_many_reports(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create();
        Report::factory()->count(3)->create(['user_id' => $user->id, 'target_id' => $target->id]);

        $this->assertCount(3, $user->reports);
    }
}
