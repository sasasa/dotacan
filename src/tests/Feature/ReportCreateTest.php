<?php

namespace Tests\Feature;

use App\Models\Target;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * 報告作成画面の表示に関する Feature テストクラス。
 *
 * 未認証アクセスの制御・パラメータなし・target_id 指定・keyword 指定・
 * 存在しない target_id 指定時の画面データを検証する。
 */
class ReportCreateTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 未認証ユーザーが報告作成画面にアクセスするとログイン画面にリダイレクトされることを確認する。
     */
    public function test_unauthenticated_user_cannot_access_create_page(): void
    {
        $response = $this->get(route('reports.create'));

        $response->assertRedirect(route('login'));
    }

    /**
     * パラメータなしで報告作成画面にアクセスできることを確認する。
     * targetId・target・keyword がすべて null で渡されることを検証する。
     */
    public function test_create_page_is_accessible_without_params(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('reports.create'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Report/Create')
            ->where('targetId', null)
            ->where('target', null)
            ->where('keyword', null)
        );
    }

    /**
     * target_id を指定した場合に対象者が事前選択された状態で画面が表示されることを確認する。
     */
    public function test_create_page_preselects_target_when_target_id_given(): void
    {
        $user = User::factory()->create();
        $target = Target::factory()->create();

        $response = $this->actingAs($user)->get(route('reports.create', ['target_id' => $target->id]));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Report/Create')
            ->where('targetId', $target->id)
            ->where('target.id', $target->id)
        );
    }

    /**
     * keyword パラメータを指定した場合に画面データに keyword が渡されることを確認する。
     */
    public function test_create_page_passes_keyword_when_given(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('reports.create', ['keyword' => '田中太郎']));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Report/Create')
            ->where('keyword', '田中太郎')
            ->where('targetId', null)
        );
    }

    /**
     * 存在しない target_id を指定した場合に target が null として渡されることを確認する。
     */
    public function test_create_page_with_nonexistent_target_id_passes_null_target(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('reports.create', ['target_id' => 99999]));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Report/Create')
            ->where('target', null)
        );
    }
}
