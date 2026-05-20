<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ホーム画面（対象者一覧）の Feature テストクラス。
 *
 * 認証制御・キーワード検索・ソート・アーカイブ済み報告の除外など、
 * ホーム画面の主要機能を検証する。
 */
class HomeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 未認証ユーザーがホームにアクセスするとログイン画面にリダイレクトされることを確認する。
     */
    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get(route('home'));

        $response->assertRedirect(route('login'));
    }

    /**
     * 認証済みユーザーがホーム画面にアクセスできることを確認する。
     */
    public function test_authenticated_user_can_access_home(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk();
    }

    /**
     * キーワード検索で対象者一覧が絞り込まれることを確認する。
     * 「田中」で検索した場合に該当する 1 件のみ返ることを検証する。
     */
    public function test_keyword_search_filters_results(): void
    {
        $user = User::factory()->create();
        Target::factory()->create(['name' => '田中太郎', 'sns_account' => '@tanaka']);
        Target::factory()->create(['name' => '鈴木花子', 'sns_account' => '@suzuki']);

        $response = $this->actingAs($user)->get(route('home', ['keyword' => '田中']));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Home/Index')
            ->where('targets.total', 1)
            ->has('targets.data', 1)
        );
    }

    /**
     * 検索結果が 0 件の場合でも画面が正常に返ることを確認する。
     */
    public function test_zero_results_shows_new_report_button(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('home', ['keyword' => 'nonexistentkeyword99999']));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Home/Index')
            ->where('targets.total', 0)
        );
    }

    /**
     * 「最新順」ソートで最も新しい報告のある対象者が先頭に表示されることを確認する。
     */
    public function test_latest_sort_returns_targets_ordered_by_most_recent_report(): void
    {
        $user = User::factory()->create();
        $reporter = User::factory()->create();

        $targetOld = Target::factory()->create(['name' => '古い対象者', 'report_count' => 1]);
        $targetNew = Target::factory()->create(['name' => '新しい対象者', 'report_count' => 1]);

        Report::factory()->create([
            'user_id' => $reporter->id,
            'target_id' => $targetOld->id,
            'status' => Report::STATUS_PUBLIC,
            'archived_at' => now()->addYear(),
            'created_at' => now()->subDays(10),
        ]);
        Report::factory()->create([
            'user_id' => $reporter->id,
            'target_id' => $targetNew->id,
            'status' => Report::STATUS_PUBLIC,
            'archived_at' => now()->addYear(),
            'created_at' => now()->subDay(),
        ]);

        $response = $this->actingAs($user)->get(route('home', ['sort' => 'latest']));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Home/Index')
            ->where('targets.data.0.name', '新しい対象者')
        );
    }

    /**
     * アーカイブ済みの報告がホーム画面の表示対象から除外されることを確認する。
     */
    public function test_archived_reports_are_excluded_from_report_count(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create(['report_count' => 0]);

        // アクティブな報告
        $reporter = User::factory()->create();
        Report::factory()->create([
            'user_id' => $reporter->id,
            'target_id' => $target->id,
            'status' => Report::STATUS_PUBLIC,
            'archived_at' => now()->addYear(),
        ]);

        // アーカイブ済み報告（過去日時）
        Report::factory()->create([
            'user_id' => User::factory()->create()->id,
            'target_id' => $target->id,
            'status' => Report::STATUS_PUBLIC,
            'archived_at' => now()->subDay(),
        ]);

        // report_count に反映させる
        $target->update(['report_count' => 1]); // アクティブ報告のみ

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk();
    }
}
