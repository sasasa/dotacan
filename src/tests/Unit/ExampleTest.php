<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Unit テストの基本動作確認クラス。
 *
 * PHPUnit が正しく動作することを確認するための最小限のサンプルテスト。
 */
class ExampleTest extends TestCase
{
    /**
     * true が true であることを確認する（PHPUnit 動作確認用）。
     */
    public function test_that_true_is_true(): void
    {
        $this->assertTrue(true);
    }
}
