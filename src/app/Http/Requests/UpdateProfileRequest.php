<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * プロフィール更新リクエストのバリデーション。
 */
class UpdateProfileRequest extends FormRequest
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
     * - name: 表示名（必須、100文字以内）
     * - area: 活動地域（任意、100文字以内）
     * - instrument: 楽器（任意、100文字以内）
     * - sns_url: SNS URL（任意、URL形式、255文字以内）
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'area' => ['nullable', 'string', 'max:100'],
            'instrument' => ['nullable', 'string', 'max:100'],
            'sns_url' => ['nullable', 'url', 'max:255'],
        ];
    }
}
