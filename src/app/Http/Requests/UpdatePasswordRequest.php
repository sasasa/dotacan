<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * パスワード変更リクエストのバリデーション。
 *
 * 現在のパスワードの正確性をハッシュ照合で確認する。
 */
class UpdatePasswordRequest extends FormRequest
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
     * - current_password: 現在のパスワード（ハッシュ照合）
     * - password: 新しいパスワード（最小8文字・確認用と一致必須）
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string', function ($attribute, $value, $fail) {
                if (! Hash::check($value, $this->user()->password)) {
                    $fail('現在のパスワードが正しくありません。');
                }
            }],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }
}
