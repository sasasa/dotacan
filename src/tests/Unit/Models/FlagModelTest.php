<?php

namespace Tests\Unit\Models;

use App\Models\Flag;
use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Flag モデルの Unit テストクラス。
 *
 * Flag モデルのリレーション（Report への belongsTo）および
 * 定数（REASON_*）の定義を検証する。
 */
class FlagModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Flag が Report に belongsTo で関連付けられていることを確認する。
     */
    public function test_flag_belongs_to_report(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create();
        $report = Report::factory()->create(['user_id' => $user->id, 'target_id' => $target->id]);
        $flag = Flag::factory()->create(['report_id' => $report->id, 'user_id' => $user->id]);

        $this->assertInstanceOf(Report::class, $flag->report);
        $this->assertEquals($report->id, $flag->report->id);
    }

    /**
     * Flag の通報理由定数（REASON_FALSE / REASON_HARASS / REASON_OTHER）が正しく定義されていることを確認する。
     */
    public function test_flag_reason_constants_are_defined(): void
    {
        $this->assertEquals(0, Flag::REASON_FALSE);
        $this->assertEquals(1, Flag::REASON_HARASS);
        $this->assertEquals(2, Flag::REASON_OTHER);
    }
}
