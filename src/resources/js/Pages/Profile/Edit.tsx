import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import FlashMessage from "@/Components/FlashMessage";
import InputError from "@/Components/InputError";
import PrimaryButton from "@/Components/PrimaryButton";
import TextInput from "@/Components/TextInput";
import Pagination from "@/Components/Pagination";
import { Head, useForm, Link } from "@inertiajs/react";

interface Report {
    id: number;
    target: { id: number; name: string; sns_account: string };
    cancelled_on: string;
    status: number;
    created_at: string;
}

interface Paginator {
    data: Report[];
    links: any[];
}

interface User {
    id: number;
    name: string;
    email: string;
    area: string | null;
    instrument: string | null;
    sns_url: string | null;
}

/** マイページの Props */
interface Props {
    user: User;
    reports: Paginator;
}

/** ステータスバッジ — rounded-sm (No-Line Rule準拠) */
const STATUS_LABELS: Record<number, string> = {
    0: "公開中",
    1: "保留中",
    2: "非表示",
    3: "解決済み",
};

const STATUS_BADGE: Record<number, string> = {
    0: "bg-green-100 text-green-800",
    1: "bg-tertiary-fixed text-on-tertiary-fixed-variant",
    2: "bg-surface-container-highest text-on-surface-variant",
    3: "bg-surface-container-high text-on-surface-variant",
};

/** セクションカードのラッパー */
function SectionCard({
    title,
    children,
}: {
    title: string;
    children: React.ReactNode;
}) {
    return (
        <section className="rounded-xl bg-surface-container-low p-6">
            <h3 className="mb-5 text-[10px] font-black uppercase tracking-widest text-on-surface-variant">
                {title}
            </h3>
            {children}
        </section>
    );
}

/**
 * マイページ（プロフィール編集 + 投稿報告一覧 + 退会）。
 */
export default function ProfileEdit({ user, reports }: Props) {
    const profileForm = useForm({
        name: user.name,
        area: user.area ?? "",
        instrument: user.instrument ?? "",
        sns_url: user.sns_url ?? "",
    });

    const passwordForm = useForm({
        current_password: "",
        password: "",
        password_confirmation: "",
    });

    const submitProfile = (e: React.FormEvent) => {
        e.preventDefault();
        profileForm.patch(route("profile.update"));
    };

    const submitPassword = (e: React.FormEvent) => {
        e.preventDefault();
        passwordForm.patch(route("profile.password"), {
            onSuccess: () => passwordForm.reset(),
        });
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-black tracking-tighter text-primary">
                    マイページ
                </h2>
            }
        >
            <Head title="マイページ" />
            <FlashMessage />

            <div className="py-8">
                <div className="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
                    {/* プロフィール編集 */}
                    <SectionCard title="プロフィール編集">
                        <form onSubmit={submitProfile} className="space-y-4">
                            <div>
                                <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                    表示名{" "}
                                    <span className="text-on-error-container">
                                        *
                                    </span>
                                </label>
                                <TextInput
                                    id="name"
                                    className="block w-full"
                                    value={profileForm.data.name}
                                    onChange={(e) =>
                                        profileForm.setData(
                                            "name",
                                            e.target.value,
                                        )
                                    }
                                />
                                <InputError
                                    message={profileForm.errors.name}
                                    className="mt-2"
                                />
                            </div>
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                        活動地域
                                    </label>
                                    <TextInput
                                        id="area"
                                        className="block w-full"
                                        value={profileForm.data.area}
                                        onChange={(e) =>
                                            profileForm.setData(
                                                "area",
                                                e.target.value,
                                            )
                                        }
                                    />
                                </div>
                                <div>
                                    <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                        担当楽器
                                    </label>
                                    <TextInput
                                        id="instrument"
                                        className="block w-full"
                                        value={profileForm.data.instrument}
                                        onChange={(e) =>
                                            profileForm.setData(
                                                "instrument",
                                                e.target.value,
                                            )
                                        }
                                    />
                                </div>
                            </div>
                            <div>
                                <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                    SNSリンク
                                </label>
                                <TextInput
                                    id="sns_url"
                                    type="url"
                                    className="block w-full"
                                    value={profileForm.data.sns_url}
                                    onChange={(e) =>
                                        profileForm.setData(
                                            "sns_url",
                                            e.target.value,
                                        )
                                    }
                                    placeholder="https://..."
                                />
                                <InputError
                                    message={profileForm.errors.sns_url}
                                    className="mt-2"
                                />
                            </div>
                            <div className="flex justify-end">
                                <PrimaryButton
                                    disabled={profileForm.processing}
                                >
                                    保存する
                                </PrimaryButton>
                            </div>
                        </form>
                    </SectionCard>

                    {/* パスワード変更 */}
                    <SectionCard title="パスワード変更">
                        <form onSubmit={submitPassword} className="space-y-4">
                            <div>
                                <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                    現在のパスワード{" "}
                                    <span className="text-on-error-container">
                                        *
                                    </span>
                                </label>
                                <TextInput
                                    id="current_password"
                                    type="password"
                                    className="block w-full"
                                    value={passwordForm.data.current_password}
                                    onChange={(e) =>
                                        passwordForm.setData(
                                            "current_password",
                                            e.target.value,
                                        )
                                    }
                                />
                                <InputError
                                    message={
                                        passwordForm.errors.current_password
                                    }
                                    className="mt-2"
                                />
                            </div>
                            <div>
                                <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                    新しいパスワード{" "}
                                    <span className="text-on-error-container">
                                        *
                                    </span>
                                </label>
                                <TextInput
                                    id="password"
                                    type="password"
                                    className="block w-full"
                                    value={passwordForm.data.password}
                                    onChange={(e) =>
                                        passwordForm.setData(
                                            "password",
                                            e.target.value,
                                        )
                                    }
                                />
                                <InputError
                                    message={passwordForm.errors.password}
                                    className="mt-2"
                                />
                            </div>
                            <div>
                                <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                    パスワード（確認）{" "}
                                    <span className="text-on-error-container">
                                        *
                                    </span>
                                </label>
                                <TextInput
                                    id="password_confirmation"
                                    type="password"
                                    className="block w-full"
                                    value={
                                        passwordForm.data.password_confirmation
                                    }
                                    onChange={(e) =>
                                        passwordForm.setData(
                                            "password_confirmation",
                                            e.target.value,
                                        )
                                    }
                                />
                            </div>
                            <div className="flex justify-end">
                                <PrimaryButton
                                    disabled={passwordForm.processing}
                                >
                                    変更する
                                </PrimaryButton>
                            </div>
                        </form>
                    </SectionCard>

                    {/* 投稿した報告 */}
                    <SectionCard title="投稿した報告">
                        {reports.data.length === 0 ? (
                            <p className="text-sm text-on-surface-variant">
                                まだ報告を投稿していません。
                            </p>
                        ) : (
                            <div className="space-y-0">
                                {reports.data.map((report, idx) => (
                                    <div
                                        key={report.id}
                                        className={`flex items-center justify-between px-0 py-3 ${idx !== reports.data.length - 1 ? "border-b border-outline-variant/15" : ""}`}
                                    >
                                        <div>
                                            <Link
                                                href={route(
                                                    "targets.show",
                                                    report.target.id,
                                                )}
                                                className="font-bold text-primary transition-colors hover:text-primary-container"
                                            >
                                                {report.target.name}
                                            </Link>
                                            <p className="mt-0.5 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                                ドタキャン:{" "}
                                                {new Date(
                                                    report.cancelled_on,
                                                ).toLocaleString("ja-JP", {
                                                    year: "numeric",
                                                    month: "numeric",
                                                    day: "numeric",
                                                    hour: "2-digit",
                                                    minute: "2-digit",
                                                })}{" "}
                                                · 投稿:{" "}
                                                {new Date(
                                                    report.created_at,
                                                ).toLocaleDateString("ja-JP")}
                                            </p>
                                        </div>
                                        <span
                                            className={`rounded-sm px-2 py-0.5 text-[10px] font-bold uppercase ${STATUS_BADGE[report.status]}`}
                                        >
                                            {STATUS_LABELS[report.status]}
                                        </span>
                                    </div>
                                ))}
                            </div>
                        )}
                        <Pagination links={reports.links} />
                    </SectionCard>

                    {/* 退会 */}
                    <section className="rounded-xl bg-error-container/30 p-6">
                        <h3 className="mb-2 text-[10px] font-black uppercase tracking-widest text-on-error-container">
                            退会
                        </h3>
                        <p className="mb-4 text-xs text-on-surface-variant">
                            退会すると、投稿した報告はそのまま残ります。退会後は同じメールアドレスでの再登録はできません。
                        </p>
                        <Link
                            href={route("withdrawal.confirm")}
                            className="inline-block rounded-sm bg-error-container px-4 py-2 text-xs font-bold uppercase tracking-widest text-on-error-container transition-colors hover:bg-error-zen hover:text-white"
                        >
                            退会手続きへ
                        </Link>
                    </section>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
