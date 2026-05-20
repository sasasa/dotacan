<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * 通報（フラグ）作成リクエストのバリデーション。
 */
class StoreFlagRequest extends FormRequest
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
     * - reason: 通報理由（0=虚偽, 1=嫌がらせ, 2=その他）
     * - note: 補足メモ（任意、500文字以内）
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'reason' => ['required', 'integer', 'in:0,1,2'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }
}
