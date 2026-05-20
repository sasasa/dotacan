<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * 報告投稿（ReportStore）機能の Feature テストクラス。
 *
 * 既存対象者・新規対象者への報告投稿・バリデーション・30日制限・
 * および未認証アクセス時のリダイレクトを検証する。
 */
class ReportStoreTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 未認証ユーザーが報告を投稿しようとするとログイン画面にリダイレクトされることを確認する。
     */
    public function test_unauthenticated_user_cannot_post_report(): void
    {
        $response = $this->post(route('reports.store'), []);

        $response->assertRedirect(route('login'));
    }

    /**
     * 認証済みユーザーが既存対象者に対して報告を投稿できることを確認する。
     * 投稿後に report_count が 1 増加することも検証する。
     */
    public function test_authenticated_user_can_post_report(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 0]);

        $response = $this->actingAs($user)->post(route('reports.store'), [
            'target_id' => $target->id,
            'cancelled_on' => now()->subDay()->format('Y-m-d'),
            'detail' => 'テスト報告内容です。',
            'is_anonymous' => false,
        ]);

        $response->assertRedirect(route('targets.show', $target->id));
        $this->assertDatabaseHas('reports', ['user_id' => $user->id, 'target_id' => $target->id]);
        $this->assertEquals(1, $target->fresh()->report_count);
    }

    /**
     * 状況詳細が未入力の場合にバリデーションエラーになることを確認する。
     */
    public function test_validation_error_when_detail_is_missing(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create();

        $response = $this->actingAs($user)->post(route('reports.store'), [
            'target_id' => $target->id,
            'cancelled_on' => now()->subDay()->format('Y-m-d'),
        ]);

        $response->assertSessionHasErrors('detail');
    }

    /**
     * ドタキャン発生日時に未来の日付を入力するとバリデーションエラーになることを確認する。
     */
    public function test_validation_error_when_cancelled_on_is_future(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create();

        $response = $this->actingAs($user)->post(route('reports.store'), [
            'target_id' => $target->id,
            'cancelled_on' => now()->addDay()->format('Y-m-d'),
            'detail' => 'テスト報告',
        ]);

        $response->assertSessionHasErrors('cancelled_on');
    }

    /**
     * 同一対象者への報告が 30 日以内に存在する場合、二重投稿が拒否されることを確認する。
     */
    public function test_cannot_post_duplicate_report_within_30_days(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 1]);

        Report::factory()->create([
            'user_id' => $user->id,
            'target_id' => $target->id,
            'created_at' => now()->subDays(10),
        ]);

        $response = $this->actingAs($user)->post(route('reports.store'), [
            'target_id' => $target->id,
            'cancelled_on' => now()->subDay()->format('Y-m-d'),
            'detail' => '30日以内の再投稿',
            'is_anonymous' => false,
        ]);

        $response->assertSessionHasErrors('target_id');
    }

    /**
     * 新規対象者情報を一緒に送信することで対象者と報告を同時に作成できることを確認する。
     */
    public function test_can_create_report_with_new_target(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('reports.store'), [
            'target_name' => '新規対象者テスト',
            'target_sns_account' => '@newtarget_test',
            'target_sns_platform' => 'twitter',
            'cancelled_on' => now()->subDay()->format('Y-m-d'),
            'detail' => '新規対象者を同時に登録して報告',
            'is_anonymous' => false,
        ]);

        $newTarget = Target::where('name', '新規対象者テスト')->first();
        $response->assertRedirect(route('targets.show', $newTarget->id));
        $this->assertDatabaseHas('targets', ['name' => '新規対象者テスト']);
    }

    /**
     * 新規対象者を作成する場合に名前・SNS アカウント・SNS プラットフォームが必須であることを確認する。
     */
    public function test_new_target_requires_name_and_sns_account(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('reports.store'), [
            'cancelled_on' => now()->subDay()->format('Y-m-d'),
            'detail' => '新規対象者情報なし',
            'is_anonymous' => false,
        ]);

        $response->assertSessionHasErrors(['target_name', 'target_sns_account', 'target_sns_platform']);
    }
}
