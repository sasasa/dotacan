<?php

namespace Database\Seeders;

use App\Models\Flag;
use App\Models\Rebuttal;
use App\Models\Report;
use App\Models\Target;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $threshold = (int) env('FLAG_AUTO_HOLD_THRESHOLD', 3);

        // 管理者ユーザー（固定）
        User::factory()->admin()->create([
            'name' => '運営管理者',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // 一般ユーザー（固定）— プログラム実装指示書記載のテストアカウント
        User::factory()->create([
            'name' => 'テストユーザー',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'area' => '東京都',
            'instrument' => 'ギター',
            'email_verified_at' => now(),
        ]);

        // 一般ユーザー 100件
        $users = User::factory(100)->create();

        // 対象者 30件
        $targets = Target::factory(30)->create();

        // 報告 各対象者に2〜5件（計100件程度）
        $allReports = collect();
        foreach ($targets as $target) {
            $count = rand(2, 5);
            $reporters = $users->random(min($count, $users->count()));
            foreach ($reporters as $reporter) {
                $report = Report::factory()->create([
                    'user_id' => $reporter->id,
                    'target_id' => $target->id,
                ]);
                $allReports->push($report);
            }
        }

        // 報告の一部（20件程度）に反論を紐付け
        $reportsForRebuttal = $allReports->random(min(20, $allReports->count()));
        foreach ($reportsForRebuttal as $report) {
            $rebuttalUser = $users->filter(fn ($u) => $u->id !== $report->user_id)->random();
            Rebuttal::factory()->create([
                'report_id' => $report->id,
                'user_id' => $rebuttalUser->id,
            ]);
        }

        // 報告の一部（50件程度）に通報を紐付け（1〜4件）
        $reportsForFlag = $allReports->random(min(50, $allReports->count()));
        foreach ($reportsForFlag as $report) {
            $flagCount = rand(1, 4);
            $flagUsers = $users->filter(fn ($u) => $u->id !== $report->user_id)
                ->random(min($flagCount, $users->count()));
            foreach ($flagUsers as $flagUser) {
                Flag::factory()->create([
                    'report_id' => $report->id,
                    'user_id' => $flagUser->id,
                ]);
            }
        }

        // 通報が閾値（FLAG_AUTO_HOLD_THRESHOLD）以上の報告を保留状態に更新
        $holdReportIds = DB::table('flags')
            ->select('report_id')
            ->groupBy('report_id')
            ->havingRaw('COUNT(*) >= ?', [$threshold])
            ->pluck('report_id');

        if ($holdReportIds->isNotEmpty()) {
            Report::whereIn('id', $holdReportIds)
                ->where('status', Report::STATUS_PUBLIC)
                ->update(['status' => Report::STATUS_PENDING]);
        }

        // report_count を公開（status=0）報告件数で更新
        $targets->each(function ($target) {
            $count = Report::where('target_id', $target->id)
                ->where('status', Report::STATUS_PUBLIC)
                ->count();
            $target->update(['report_count' => $count]);
        });
    }
}
