<?php

namespace Tests\Feature;

use App\Models\Flag;
use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * 通報（Flag）投稿機能の Feature テストクラス。
 *
 * 通報の新規投稿・重複防止・閾値到達時の保留化、
 * および未認証アクセス時のリダイレクトを検証する。
 */
class FlagStoreTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 認証済みユーザーが報告に対して通報を投稿できることを確認する。
     */
    public function test_can_post_flag(): void
    {
        $user = User::factory()->create();
        $reporter = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 1]);
        $report = Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        $response = $this->actingAs($user)->post(route('flags.store', $report), [
            'reason' => Flag::REASON_FALSE,
            'note' => 'テスト通報理由',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('flags', [
            'report_id' => $report->id,
            'user_id' => $user->id,
        ]);
    }

    /**
     * 同一ユーザーが同一報告に二重通報しようとするとバリデーションエラーになることを確認する。
     */
    public function test_cannot_post_duplicate_flag(): void
    {
        $user = User::factory()->create();
        $reporter = User::factory()->create();
        $target = Target::factory()->create();
        $report = Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        Flag::factory()->create(['report_id' => $report->id, 'user_id' => $user->id]);

        $response = $this->actingAs($user)->post(route('flags.store', $report), [
            'reason' => Flag::REASON_FALSE,
        ]);

        $response->assertSessionHasErrors('report_id');
    }

    /**
     * 通報数が閾値（3件）に達した際に報告が保留中ステータスに変化し、
     * report_count が 1 減少することを確認する。
     */
    public function test_report_becomes_pending_when_threshold_reached(): void
    {
        // 閾値を3に設定（デフォルトと同じ）
        $reporter = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 3]);
        $report = Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        // 2件の通報
        $flagUsers = User::factory(2)->create();
        foreach ($flagUsers as $flagUser) {
            Flag::factory()->create(['report_id' => $report->id, 'user_id' => $flagUser->id]);
        }

        // 3件目の通報（閾値到達）
        $thirdUser = User::factory()->create();
        $this->actingAs($thirdUser)->post(route('flags.store', $report), [
            'reason' => Flag::REASON_HARASS,
        ]);

        $this->assertEquals(Report::STATUS_PENDING, $report->fresh()->status);
        $this->assertEquals(2, $target->fresh()->report_count);
    }

    /**
     * 未認証ユーザーが通報を試みるとログイン画面にリダイレクトされることを確認する。
     */
    public function test_unauthenticated_user_is_redirected(): void
    {
        $target = Target::factory()->create();
        $reporter = User::factory()->create();
        $report = Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        $response = $this->post(route('flags.store', $report), ['reason' => Flag::REASON_FALSE]);

        $response->assertRedirect(route('login'));
    }
}
