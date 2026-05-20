<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * 反論作成リクエストのバリデーション。
 */
class StoreRebuttalRequest extends FormRequest
{
    /**
     * 全認証済みユーザーに許可する。
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * バリデーションルールを返す。
     *
     * - body: 反論本文（必須、1000文字以内）
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:1000'],
        ];
    }
}
