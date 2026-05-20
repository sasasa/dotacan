<?php

return [

    /*
    |--------------------------------------------------------------------------
    | バリデーションメッセージ
    |--------------------------------------------------------------------------
    */

    'accepted' => ':attribute を承認してください。',
    'accepted_if' => ':other が :value の場合、:attribute を承認してください。',
    'active_url' => ':attribute に有効なURLを指定してください。',
    'after' => ':attribute には :date より後の日付を指定してください。',
    'after_or_equal' => ':attribute には :date 以降の日付を指定してください。',
    'alpha' => ':attribute には英字のみ使用できます。',
    'alpha_dash' => ':attribute には英数字・ダッシュ・アンダースコアのみ使用できます。',
    'alpha_num' => ':attribute には英数字のみ使用できます。',
    'any_of' => ':attribute が無効です。',
    'array' => ':attribute には配列を指定してください。',
    'ascii' => ':attribute には1バイトの英数字と記号のみ使用できます。',
    'before' => ':attribute には :date より前の日付を指定してください。',
    'before_or_equal' => ':attribute には :date 以前の日付を指定してください。',
    'between' => [
        'array' => ':attribute には :min 〜 :max 個の要素が必要です。',
        'file' => ':attribute のファイルサイズは :min〜:max KB にしてください。',
        'numeric' => ':attribute には :min〜:max の数値を指定してください。',
        'string' => ':attribute は :min〜:max 文字にしてください。',
    ],
    'boolean' => ':attribute には true か false を指定してください。',
    'can' => ':attribute に許可されていない値が含まれています。',
    'confirmed' => ':attribute と確認入力が一致しません。',
    'contains' => ':attribute に必須の値が含まれていません。',
    'current_password' => 'パスワードが正しくありません。',
    'date' => ':attribute に有効な日付を指定してください。',
    'date_equals' => ':attribute には :date と同じ日付を指定してください。',
    'date_format' => ':attribute は :format 形式で入力してください。',
    'decimal' => ':attribute は小数点以下 :decimal 桁にしてください。',
    'declined' => ':attribute を拒否してください。',
    'declined_if' => ':other が :value の場合、:attribute を拒否してください。',
    'different' => ':attribute と :other には異なる値を指定してください。',
    'digits' => ':attribute は :digits 桁の数字で入力してください。',
    'digits_between' => ':attribute は :min〜:max 桁の数字で入力してください。',
    'dimensions' => ':attribute の画像サイズが無効です。',
    'distinct' => ':attribute に重複した値があります。',
    'doesnt_contain' => ':attribute に指定の値を含めることはできません。',
    'doesnt_end_with' => ':attribute を次のいずれかで終わらせることはできません: :values',
    'doesnt_start_with' => ':attribute を次のいずれかで始めることはできません: :values',
    'email' => ':attribute に有効なメールアドレスを入力してください。',
    'ends_with' => ':attribute は次のいずれかで終わる必要があります: :values',
    'enum' => '選択された :attribute は無効です。',
    'exists' => '選択された :attribute は無効です。',
    'extensions' => ':attribute のファイル拡張子は :values のいずれかにしてください。',
    'file' => ':attribute にはファイルを指定してください。',
    'filled' => ':attribute に値を入力してください。',
    'gt' => [
        'array' => ':attribute には :value 個より多くの要素が必要です。',
        'file' => ':attribute のファイルサイズは :value KB より大きくしてください。',
        'numeric' => ':attribute には :value より大きい数値を指定してください。',
        'string' => ':attribute は :value 文字より長くしてください。',
    ],
    'gte' => [
        'array' => ':attribute には :value 個以上の要素が必要です。',
        'file' => ':attribute のファイルサイズは :value KB 以上にしてください。',
        'numeric' => ':attribute には :value 以上の数値を指定してください。',
        'string' => ':attribute は :value 文字以上にしてください。',
    ],
    'hex_color' => ':attribute に有効な16進数カラーコードを入力してください。',
    'image' => ':attribute には画像ファイルを指定してください。',
    'in' => '選択された :attribute は無効です。',
    'in_array' => ':attribute が :other に存在しません。',
    'integer' => ':attribute には整数を指定してください。',
    'ip' => ':attribute に有効なIPアドレスを入力してください。',
    'ipv4' => ':attribute に有効なIPv4アドレスを入力してください。',
    'ipv6' => ':attribute に有効なIPv6アドレスを入力してください。',
    'json' => ':attribute に有効なJSON文字列を指定してください。',
    'list' => ':attribute にはリストを指定してください。',
    'lowercase' => ':attribute は小文字で入力してください。',
    'lt' => [
        'array' => ':attribute には :value 個より少ない要素が必要です。',
        'file' => ':attribute のファイルサイズは :value KB 未満にしてください。',
        'numeric' => ':attribute には :value より小さい数値を指定してください。',
        'string' => ':attribute は :value 文字より短くしてください。',
    ],
    'lte' => [
        'array' => ':attribute には :value 個以下の要素が必要です。',
        'file' => ':attribute のファイルサイズは :value KB 以下にしてください。',
        'numeric' => ':attribute には :value 以下の数値を指定してください。',
        'string' => ':attribute は :value 文字以下にしてください。',
    ],
    'mac_address' => ':attribute に有効なMACアドレスを入力してください。',
    'max' => [
        'array' => ':attribute には :max 個以下の要素を指定してください。',
        'file' => ':attribute のファイルサイズは :max KB 以下にしてください。',
        'numeric' => ':attribute には :max 以下の数値を指定してください。',
        'string' => ':attribute は :max 文字以内で入力してください。',
    ],
    'max_digits' => ':attribute は :max 桁以内で入力してください。',
    'mimes' => ':attribute には :values 形式のファイルを指定してください。',
    'mimetypes' => ':attribute には :values 形式のファイルを指定してください。',
    'min' => [
        'array' => ':attribute には :min 個以上の要素が必要です。',
        'file' => ':attribute のファイルサイズは :min KB 以上にしてください。',
        'numeric' => ':attribute には :min 以上の数値を指定してください。',
        'string' => ':attribute は :min 文字以上で入力してください。',
    ],
    'min_digits' => ':attribute は :min 桁以上で入力してください。',
    'missing' => ':attribute は指定しないでください。',
    'missing_if' => ':other が :value の場合、:attribute は指定しないでください。',
    'missing_unless' => ':other が :value でない場合、:attribute は指定しないでください。',
    'missing_with' => ':values が存在する場合、:attribute は指定しないでください。',
    'missing_with_all' => ':values がすべて存在する場合、:attribute は指定しないでください。',
    'multiple_of' => ':attribute には :value の倍数を指定してください。',
    'not_in' => '選択された :attribute は無効です。',
    'not_regex' => ':attribute の形式が正しくありません。',
    'numeric' => ':attribute には数値を指定してください。',
    'password' => [
        'letters' => ':attribute には1文字以上の英字を含めてください。',
        'mixed' => ':attribute には大文字と小文字を1文字以上含めてください。',
        'numbers' => ':attribute には1文字以上の数字を含めてください。',
        'symbols' => ':attribute には1文字以上の記号を含めてください。',
        'uncompromised' => '指定された :attribute はデータ漏洩で使用されています。別の :attribute を選択してください。',
    ],
    'present' => ':attribute が存在していません。',
    'present_if' => ':other が :value の場合、:attribute を入力してください。',
    'present_unless' => ':other が :value でない場合、:attribute を入力してください。',
    'present_with' => ':values が存在する場合、:attribute を入力してください。',
    'present_with_all' => ':values がすべて存在する場合、:attribute を入力してください。',
    'prohibited' => ':attribute は入力できません。',
    'prohibited_if' => ':other が :value の場合、:attribute は入力できません。',
    'prohibited_if_accepted' => ':other が承認された場合、:attribute は入力できません。',
    'prohibited_if_declined' => ':other が拒否された場合、:attribute は入力できません。',
    'prohibited_unless' => ':other が :values に含まれていない場合、:attribute は入力できません。',
    'prohibits' => ':attribute が存在する場合、:other は入力できません。',
    'regex' => ':attribute の形式が正しくありません。',
    'required' => ':attribute を入力してください。',
    'required_array_keys' => ':attribute には :values のキーが必要です。',
    'required_if' => ':other が :value の場合、:attribute を入力してください。',
    'required_if_accepted' => ':other が承認された場合、:attribute を入力してください。',
    'required_if_declined' => ':other が拒否された場合、:attribute を入力してください。',
    'required_unless' => ':other が :values に含まれていない場合、:attribute を入力してください。',
    'required_with' => ':values が存在する場合、:attribute を入力してください。',
    'required_with_all' => ':values がすべて存在する場合、:attribute を入力してください。',
    'required_without' => ':values が存在しない場合、:attribute を入力してください。',
    'required_without_all' => ':values がすべて存在しない場合、:attribute を入力してください。',
    'same' => ':attribute と :other が一致しません。',
    'size' => [
        'array' => ':attribute には :size 個の要素が必要です。',
        'file' => ':attribute のファイルサイズは :size KB にしてください。',
        'numeric' => ':attribute には :size を指定してください。',
        'string' => ':attribute は :size 文字にしてください。',
    ],
    'starts_with' => ':attribute は次のいずれかで始まる必要があります: :values',
    'string' => ':attribute には文字列を指定してください。',
    'timezone' => ':attribute に有効なタイムゾーンを指定してください。',
    'unique' => ':attribute はすでに使用されています。',
    'uploaded' => ':attribute のアップロードに失敗しました。',
    'uppercase' => ':attribute は大文字で入力してください。',
    'url' => ':attribute に有効なURLを入力してください。',
    'ulid' => ':attribute に有効なULIDを指定してください。',
    'uuid' => ':attribute に有効なUUIDを指定してください。',

    /*
    |--------------------------------------------------------------------------
    | カスタムバリデーションメッセージ
    |--------------------------------------------------------------------------
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 属性名の日本語表示
    |--------------------------------------------------------------------------
    |
    | バリデーションエラーメッセージ内の :attribute を日本語に置き換える。
    |
    */

    'attributes' => [
        // 認証・ユーザー
        'name' => '表示名',
        'email' => 'メールアドレス',
        'password' => 'パスワード',
        'password_confirmation' => 'パスワード（確認）',
        'current_password' => '現在のパスワード',
        'terms' => '利用規約',

        // プロフィール
        'area' => '活動地域',
        'instrument' => '担当楽器',
        'sns_url' => 'SNSリンク',

        // 対象者（報告投稿時の新規登録フォーム）
        'target_id' => '対象者',
        'target_name' => '活動名',
        'target_sns_account' => 'SNSアカウント',
        'target_sns_platform' => 'SNSプラットフォーム',
        'target_area' => '活動地域',
        'target_instrument' => '担当楽器',

        // 報告
        'cancelled_on' => 'ドタキャン発生日',
        'notice_hours' => '事前通知時間',
        'detail' => '状況詳細',
        'is_anonymous' => '匿名設定',

        // 反論
        'body' => '反論内容',

        // 通報
        'reason' => '通報理由',
        'note' => '補足',

        // 管理画面
        'status' => 'ステータス',
    ],

];
