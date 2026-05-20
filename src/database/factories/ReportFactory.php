<?php

namespace Database\Factories;

use App\Models\Report;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    private static array $details = [
        'セッション当日の朝にキャンセル連絡がありました。理由は体調不良とのことでしたが、SNSでは元気そうな投稿がありました。',
        'ライブ前日の夜中に突然キャンセルの連絡が来ました。代わりのメンバーを見つける時間もなく、本番は欠員で対応しました。',
        '当日の1時間前にキャンセル。スタジオ代はすでに支払い済みで返金なし。非常に困りました。',
        'バンドのリハ当日に無断欠席。連絡を取ろうとしても既読スルーが続きました。',
        '本番2時間前に体調不良を理由にキャンセル。過去にも同様のことがあり、信頼できません。',
        'スタジオ代を折半で予約していたにも関わらず、直前にキャンセル。費用を一人で負担することになりました。',
        'ライブ3時間前に「交通機関の遅れ」を理由にキャンセル。後日SNSで別の場所にいたことが判明。',
        'バンド加入後、初めてのリハで無断キャンセル。以降連絡が取れなくなりました。',
    ];

    public function definition(): array
    {
        return [
            'cancelled_on' => fake()->dateTimeBetween('-2 years', 'now')->format('Y-m-d H:i:s'),
            'notice_hours' => fake()->boolean(60) ? fake()->numberBetween(1, 72) : null,
            'detail' => fake()->randomElement(self::$details),
            'is_anonymous' => fake()->boolean(30),
            'status' => Report::STATUS_PUBLIC,
            'archived_at' => now()->addYears(2),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Report::STATUS_PENDING,
        ]);
    }

    public function hidden(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Report::STATUS_HIDDEN,
        ]);
    }

    public function anonymous(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_anonymous' => true,
        ]);
    }
}
