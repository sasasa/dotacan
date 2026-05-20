<?php

namespace Tests\Feature;

use App\Models\Rebuttal;
use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * 反論（Rebuttal）投稿機能の Feature テストクラス。
 *
 * 反論の新規投稿・重複防止・バリデーション、
 * および未認証アクセス時のリダイレクトを検証する。
 */
class RebuttalStoreTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 認証済みユーザーが報告に対して反論を投稿できることを確認する。
     */
    public function test_can_post_rebuttal(): void
    {
        $user = User::factory()->create();
        $reporter = User::factory()->create();
        $target = Target::factory()->create();
        $report = Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        $response = $this->actingAs($user)->post(route('rebuttals.store', $report), [
            'body' => 'これは事実と異なります。',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('rebuttals', [
            'report_id' => $report->id,
            'user_id' => $user->id,
            'body' => 'これは事実と異なります。',
        ]);
    }

    /**
     * 同一ユーザーが同一報告に二重反論しようとするとバリデーションエラーになることを確認する。
     */
    public function test_cannot_post_duplicate_rebuttal(): void
    {
        $user = User::factory()->create();
        $reporter = User::factory()->create();
        $target = Target::factory()->create();
        $report = Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        Rebuttal::factory()->create(['report_id' => $report->id, 'user_id' => $user->id]);

        $response = $this->actingAs($user)->post(route('rebuttals.store', $report), [
            'body' => '二重反論',
        ]);

        $response->assertSessionHasErrors('report_id');
    }

    /**
     * 反論本文が空の場合にバリデーションエラーになることを確認する。
     */
    public function test_validation_error_when_body_is_missing(): void
    {
        $user = User::factory()->create();
        $reporter = User::factory()->create();
        $target = Target::factory()->create();
        $report = Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        $response = $this->actingAs($user)->post(route('rebuttals.store', $report), []);

        $response->assertSessionHasErrors('body');
    }

    /**
     * 未認証ユーザーが反論を投稿しようとするとログイン画面にリダイレクトされることを確認する。
     */
    public function test_unauthenticated_user_is_redirected(): void
    {
        $target = Target::factory()->create();
        $reporter = User::factory()->create();
        $report = Report::factory()->create(['user_id' => $reporter->id, 'target_id' => $target->id]);

        $response = $this->post(route('rebuttals.store', $report), ['body' => 'テスト']);

        $response->assertRedirect(route('login'));
    }
}
