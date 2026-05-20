<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * ビジネスルール違反を表す例外。
 *
 * フォームフィールドと紐付けてエラーを返すため、field を保持する。
 */
class BusinessException extends RuntimeException
{
    /**
     * @param  string  $message  エラーメッセージ
     * @param  string  $field  対応するフォームフィールド名
     */
    public function __construct(string $message = '', private readonly string $field = '')
    {
        parent::__construct($message);
    }

    /**
     * @return string 対応するフォームフィールド名
     */
    public function getField(): string
    {
        return $this->field;
    }
}
