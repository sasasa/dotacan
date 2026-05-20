<?php

namespace Database\Factories;

use App\Models\Rebuttal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rebuttal>
 */
class RebuttalFactory extends Factory
{
    private static array $bodies = [
        'この報告は事実と異なります。その日は正当な理由があって欠席しており、事前に連絡も取っていました。',
        '体調不良により急遽参加できなくなりました。皆さんにご迷惑をおかけしたことは申し訳なく思っています。',
        '交通機関のトラブルが原因でした。証明書も取得しています。次回からはより余裕を持ったスケジュールにします。',
        'このような形で公開されることに驚いています。その後きちんと話し合いの場を設けましたが、それが反映されていません。',
        'キャンセルしたことは事実ですが、理由については内部の事情があり詳しく説明できません。',
        '虚偽の内容が含まれています。当日の経緯について証拠もあります。',
    ];

    public function definition(): array
    {
        return [
            'body' => fake()->randomElement(self::$bodies),
        ];
    }
}
