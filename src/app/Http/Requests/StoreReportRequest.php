<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * ドタキャン報告作成リクエストのバリデーション。
 *
 * target_id が指定されている場合は対象者情報の入力を省略できる。
 */
class StoreReportRequest extends FormRequest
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
     * target_id が指定されている場合、対象者情報（name・sns_account・sns_platform）は任意になる。
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $hasTargetId = ! empty($this->input('target_id'));

        return [
            'target_id' => ['nullable', 'integer', 'exists:targets,id'],
            'target_name' => [$hasTargetId ? 'nullable' : 'required', 'string', 'max:100'],
            'target_sns_account' => [$hasTargetId ? 'nullable' : 'required', 'string', 'max:100'],
            'target_sns_platform' => [$hasTargetId ? 'nullable' : 'required', 'string', 'max:50'],
            'target_area' => ['nullable', 'string', 'max:100'],
            'target_instrument' => ['nullable', 'string', 'max:100'],
            'cancelled_on' => ['required', 'date', 'before_or_equal:now'],
            'notice_hours' => ['nullable', 'integer', 'min:1'],
            'detail' => ['required', 'string', 'max:2000'],
            'is_anonymous' => ['boolean'],
        ];
    }

    /**
     * カスタムバリデーションメッセージを返す。
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cancelled_on.before_or_equal' => 'ドタキャン発生日時は現在以前の日時を指定してください。',
            'detail.max' => '状況詳細は2000文字以内で入力してください。',
            'notice_hours.min' => '事前通知時間は1以上の整数を入力してください。',
        ];
    }
}
