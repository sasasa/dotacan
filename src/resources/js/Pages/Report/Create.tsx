import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import InputError from "@/Components/InputError";
import PrimaryButton from "@/Components/PrimaryButton";
import { Head, useForm } from "@inertiajs/react";

interface Target {
    id: number;
    name: string;
    sns_account: string;
    sns_platform: string;
}

/** 報告投稿画面の Props */
interface Props {
    targetId?: number;
    target?: Target;
    keyword?: string;
}

const PLATFORMS = [
    "x",
    "instagram",
    "tiktok",
    "youtube",
    "ジモティー",
    "oursounds",
    "その他",
];

const PREFECTURES = [
    "北海道",
    "青森県",
    "岩手県",
    "宮城県",
    "秋田県",
    "山形県",
    "福島県",
    "茨城県",
    "栃木県",
    "群馬県",
    "埼玉県",
    "千葉県",
    "東京都",
    "神奈川県",
    "新潟県",
    "富山県",
    "石川県",
    "福井県",
    "山梨県",
    "長野県",
    "岐阜県",
    "静岡県",
    "愛知県",
    "三重県",
    "滋賀県",
    "京都府",
    "大阪府",
    "兵庫県",
    "奈良県",
    "和歌山県",
    "鳥取県",
    "島根県",
    "岡山県",
    "広島県",
    "山口県",
    "徳島県",
    "香川県",
    "愛媛県",
    "高知県",
    "福岡県",
    "佐賀県",
    "長崎県",
    "熊本県",
    "大分県",
    "宮崎県",
    "鹿児島県",
    "沖縄県",
];

const INSTRUMENTS = [
    "ボーカル",
    "ギター",
    "ベース",
    "ドラム",
    "キーボード",
    "ピアノ",
    "バイオリン",
    "チェロ",
    "フルート",
    "サックス",
    "トランペット",
    "トロンボーン",
    "その他",
];

/** フォームフィールドのラベルコンポーネント */
function FieldLabel({
    children,
    required,
}: {
    children: React.ReactNode;
    required?: boolean;
}) {
    return (
        <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
            {children}
            {required && (
                <span className="ml-1 text-on-error-container">*</span>
            )}
        </label>
    );
}

/** 共通セレクトスタイル */
const selectCls =
    "block w-full rounded-sm border-0 bg-surface-container-high px-4 py-2 text-sm text-on-surface shadow-none transition-colors focus:ring-1 focus:ring-primary focus:outline-none";

/**
 * ドタキャン報告投稿フォーム。
 */
export default function ReportCreate({ targetId, target, keyword }: Props) {
    const { data, setData, post, processing, errors } = useForm({
        target_id: targetId?.toString() ?? "",
        target_name: keyword ?? "",
        target_sns_account: "",
        target_sns_platform: "x",
        target_area: "",
        target_instrument: "",
        cancelled_on: "",
        notice_hours: "",
        has_notice: "no",
        detail: "",
        is_anonymous: false as boolean,
    });

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        post(route("reports.store"));
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-black tracking-tighter text-primary">
                    ドタキャン報告を投稿
                </h2>
            }
        >
            <Head title="報告を投稿" />

            <div className="py-8">
                <div className="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
                    <form onSubmit={submit} className="space-y-6">
                        {/* 対象者 */}
                        <section className="rounded-xl bg-surface-container-low p-6">
                            <h3 className="mb-4 text-[10px] font-black uppercase tracking-widest text-on-surface-variant">
                                対象者情報
                            </h3>

                            {target ? (
                                <div className="rounded-sm bg-surface-container-lowest p-4">
                                    <p className="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                        報告対象者
                                    </p>
                                    <p className="mt-1 font-bold text-primary">
                                        {target.name}
                                    </p>
                                    <p className="text-xs text-on-surface-variant">
                                        {target.sns_account} (
                                        {target.sns_platform})
                                    </p>
                                    <input
                                        type="hidden"
                                        name="target_id"
                                        value={data.target_id}
                                    />
                                </div>
                            ) : (
                                <div className="space-y-4">
                                    <div>
                                        <FieldLabel required>
                                            活動名 / SNS表示名
                                        </FieldLabel>
                                        <input
                                            id="target_name"
                                            type="text"
                                            className="block w-full rounded-sm border-0 bg-surface-container-high px-4 py-2 text-sm text-on-surface shadow-none transition-colors focus:ring-1 focus:ring-primary focus:outline-none"
                                            value={data.target_name}
                                            onChange={(e) =>
                                                setData(
                                                    "target_name",
                                                    e.target.value,
                                                )
                                            }
                                        />
                                        <InputError
                                            message={errors.target_name}
                                            className="mt-2"
                                        />
                                    </div>

                                    <div className="grid grid-cols-2 gap-4">
                                        <div>
                                            <FieldLabel required>
                                                SNSアカウント
                                            </FieldLabel>
                                            <input
                                                id="target_sns_account"
                                                type="text"
                                                className="block w-full rounded-sm border-0 bg-surface-container-high px-4 py-2 text-sm text-on-surface shadow-none transition-colors focus:ring-1 focus:ring-primary focus:outline-none"
                                                value={data.target_sns_account}
                                                onChange={(e) =>
                                                    setData(
                                                        "target_sns_account",
                                                        e.target.value,
                                                    )
                                                }
                                                placeholder="@username"
                                            />
                                            <InputError
                                                message={
                                                    errors.target_sns_account
                                                }
                                                className="mt-2"
                                            />
                                        </div>
                                        <div>
                                            <FieldLabel required>
                                                プラットフォーム
                                            </FieldLabel>
                                            <select
                                                id="target_sns_platform"
                                                className={selectCls}
                                                value={data.target_sns_platform}
                                                onChange={(e) =>
                                                    setData(
                                                        "target_sns_platform",
                                                        e.target.value,
                                                    )
                                                }
                                            >
                                                {PLATFORMS.map((p) => (
                                                    <option key={p} value={p}>
                                                        {p}
                                                    </option>
                                                ))}
                                            </select>
                                            <InputError
                                                message={
                                                    errors.target_sns_platform
                                                }
                                                className="mt-2"
                                            />
                                        </div>
                                    </div>

                                    <div className="grid grid-cols-2 gap-4">
                                        <div>
                                            <FieldLabel>活動地域</FieldLabel>
                                            <select
                                                id="target_area"
                                                className={selectCls}
                                                value={data.target_area}
                                                onChange={(e) =>
                                                    setData(
                                                        "target_area",
                                                        e.target.value,
                                                    )
                                                }
                                            >
                                                <option value="">
                                                    （未選択）
                                                </option>
                                                {PREFECTURES.map((p) => (
                                                    <option key={p} value={p}>
                                                        {p}
                                                    </option>
                                                ))}
                                            </select>
                                        </div>
                                        <div>
                                            <FieldLabel>担当楽器</FieldLabel>
                                            <select
                                                id="target_instrument"
                                                className={selectCls}
                                                value={data.target_instrument}
                                                onChange={(e) =>
                                                    setData(
                                                        "target_instrument",
                                                        e.target.value,
                                                    )
                                                }
                                            >
                                                <option value="">
                                                    （未選択）
                                                </option>
                                                {INSTRUMENTS.map((i) => (
                                                    <option key={i} value={i}>
                                                        {i}
                                                    </option>
                                                ))}
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            )}
                        </section>

                        {/* ドタキャン情報 */}
                        <section className="rounded-xl bg-surface-container-low p-6 space-y-5">
                            <h3 className="text-[10px] font-black uppercase tracking-widest text-on-surface-variant">
                                ドタキャン情報
                            </h3>

                            <div>
                                <FieldLabel required>
                                    ドタキャン発生日時
                                </FieldLabel>
                                <input
                                    id="cancelled_on"
                                    type="datetime-local"
                                    className="block w-full rounded-sm border-0 bg-surface-container-high px-4 py-2 text-sm text-on-surface shadow-none transition-colors focus:ring-1 focus:ring-primary focus:outline-none"
                                    value={data.cancelled_on}
                                    onChange={(e) =>
                                        setData("cancelled_on", e.target.value)
                                    }
                                />
                                <InputError
                                    message={errors.cancelled_on}
                                    className="mt-2"
                                />
                            </div>

                            <div>
                                <FieldLabel>事前連絡</FieldLabel>
                                <div className="flex gap-4">
                                    {[
                                        { value: "no", label: "連絡なし" },
                                        { value: "yes", label: "連絡あり" },
                                    ].map((opt) => (
                                        <label
                                            key={opt.value}
                                            className="flex cursor-pointer items-center gap-2"
                                        >
                                            <input
                                                type="radio"
                                                value={opt.value}
                                                checked={
                                                    data.has_notice ===
                                                    opt.value
                                                }
                                                onChange={() =>
                                                    setData(
                                                        "has_notice",
                                                        opt.value,
                                                    )
                                                }
                                                className="text-primary focus:ring-primary"
                                            />
                                            <span className="text-sm text-on-surface">
                                                {opt.label}
                                            </span>
                                        </label>
                                    ))}
                                </div>
                                {data.has_notice === "yes" && (
                                    <div className="mt-3">
                                        <input
                                            type="number"
                                            className="block w-32 rounded-sm border-0 bg-surface-container-high px-4 py-2 text-sm text-on-surface shadow-none focus:ring-1 focus:ring-primary focus:outline-none"
                                            value={data.notice_hours}
                                            onChange={(e) =>
                                                setData(
                                                    "notice_hours",
                                                    e.target.value,
                                                )
                                            }
                                            placeholder="時間前"
                                            min="1"
                                        />
                                        <InputError
                                            message={errors.notice_hours}
                                            className="mt-2"
                                        />
                                    </div>
                                )}
                            </div>

                            <div>
                                <FieldLabel required>状況詳細</FieldLabel>
                                <textarea
                                    id="detail"
                                    className="block w-full rounded-sm border-0 bg-surface-container-high px-4 py-3 text-sm text-on-surface shadow-none transition-colors focus:ring-1 focus:ring-primary focus:outline-none"
                                    rows={6}
                                    value={data.detail}
                                    onChange={(e) =>
                                        setData("detail", e.target.value)
                                    }
                                    maxLength={2000}
                                    placeholder="ドタキャンの状況を詳しく記載してください（最大2000文字）"
                                />
                                <InputError
                                    message={errors.detail}
                                    className="mt-2"
                                />
                                <p className="mt-1 text-[10px] text-on-surface-variant">
                                    {data.detail.length} / 2000
                                </p>
                            </div>

                            <label className="flex cursor-pointer items-center gap-3">
                                <input
                                    type="checkbox"
                                    checked={data.is_anonymous}
                                    onChange={(e) =>
                                        setData(
                                            "is_anonymous",
                                            e.target.checked,
                                        )
                                    }
                                    className="rounded-sm text-primary focus:ring-primary"
                                />
                                <span className="text-sm text-on-surface">
                                    匿名で投稿する（対象者には投稿者名が表示されません）
                                </span>
                            </label>
                        </section>

                        <div className="flex justify-end">
                            <PrimaryButton disabled={processing}>
                                報告を投稿する
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
