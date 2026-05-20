import InputError from "@/Components/InputError";
import PrimaryButton from "@/Components/PrimaryButton";
import TextInput from "@/Components/TextInput";
import GuestLayout from "@/Layouts/GuestLayout";
import { Head, Link, useForm } from "@inertiajs/react";
import { FormEventHandler, useEffect, useState } from "react";

function TermsModal({ onClose }: { onClose: () => void }) {
    useEffect(() => {
        const handleKey = (e: KeyboardEvent) => {
            if (e.key === "Escape") onClose();
        };
        document.addEventListener("keydown", handleKey);
        return () => document.removeEventListener("keydown", handleKey);
    }, [onClose]);

    return (
        <div
            className="fixed inset-0 z-50 flex items-center justify-center p-4"
            onClick={onClose}
        >
            <div className="absolute inset-0 bg-on-surface/20 backdrop-blur-sm" />
            <div
                className="relative z-10 w-full max-w-lg rounded-md bg-surface-container-low/80 backdrop-blur-[20px] shadow-[0_12px_40px_rgba(26,28,30,0.06)] flex flex-col max-h-[80vh]"
                onClick={(e) => e.stopPropagation()}
            >
                <div className="flex items-center justify-between px-6 pt-5 pb-3 border-b border-outline-variant/15">
                    <div>
                        <h2 className="text-base font-bold text-on-surface">
                            利用規約
                        </h2>
                        <p className="text-[10px] text-on-surface-variant mt-0.5">
                            最終更新日：2025年1月1日
                        </p>
                    </div>
                    <button
                        type="button"
                        onClick={onClose}
                        className="text-on-surface-variant hover:text-on-surface transition-colors p-1"
                        aria-label="閉じる"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            className="h-4 w-4"
                            viewBox="0 0 20 20"
                            fill="currentColor"
                        >
                            <path
                                fillRule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clipRule="evenodd"
                            />
                        </svg>
                    </button>
                </div>

                <div className="overflow-y-auto px-6 py-4 space-y-4 text-sm leading-relaxed text-on-surface-variant">
                    <section>
                        <h3 className="mb-2 text-[10px] font-bold uppercase tracking-widest text-on-surface">
                            第1条（目的）
                        </h3>
                        <p>
                            本サービス「ドタキャン共有アプリ」（以下「本サービス」）は、バンド活動やセッションにおけるドタキャン情報をユーザー間で共有し、音楽活動のリスク低減を目的としています。本利用規約（以下「本規約」）は、本サービスの利用条件を定めるものです。
                        </p>
                    </section>
                    <section>
                        <h3 className="mb-2 text-[10px] font-bold uppercase tracking-widest text-on-surface">
                            第2条（禁止事項）
                        </h3>
                        <p className="mb-2">
                            ユーザーは以下の行為を行ってはなりません。
                        </p>
                        <ul className="list-inside list-disc space-y-1 pl-2">
                            <li>虚偽の情報を投稿する行為</li>
                            <li>
                                特定個人への嫌がらせや誹謗中傷を目的とした投稿
                            </li>
                            <li>他ユーザーのアカウントを不正に使用する行為</li>
                            <li>本サービスの運営を妨害する行為</li>
                            <li>法令または公序良俗に違反する行為</li>
                        </ul>
                    </section>
                    <section>
                        <h3 className="mb-2 text-[10px] font-bold uppercase tracking-widest text-on-surface">
                            第3条（投稿情報の取り扱い）
                        </h3>
                        <p>
                            ユーザーが投稿した情報は、本サービスの登録ユーザーに対して公開されます。投稿情報は事実に基づくものに限り、虚偽の報告は通報・削除の対象となります。運営は必要に応じて投稿内容を確認・削除できるものとします。
                        </p>
                    </section>
                    <section>
                        <h3 className="mb-2 text-[10px] font-bold uppercase tracking-widest text-on-surface">
                            第4条（個人情報の保護）
                        </h3>
                        <p>
                            運営は、ユーザーの個人情報を適切に管理し、法令に基づく場合を除き第三者に提供しません。報告者の匿名化オプションを選択した場合、報告者情報は対象者に開示されません。
                        </p>
                    </section>
                    <section>
                        <h3 className="mb-2 text-[10px] font-bold uppercase tracking-widest text-on-surface">
                            第5条（免責事項）
                        </h3>
                        <p>
                            本サービスは情報共有を目的としており、掲載情報の正確性を保証するものではありません。ユーザー間のトラブルについて、運営は責任を負いません。
                        </p>
                    </section>
                    <section>
                        <h3 className="mb-2 text-[10px] font-bold uppercase tracking-widest text-on-surface">
                            第6条（規約の変更）
                        </h3>
                        <p>
                            運営は必要に応じて本規約を変更できるものとします。変更後の規約は本サービス上に掲示した時点から効力を持ちます。
                        </p>
                    </section>
                    <section>
                        <h3 className="mb-2 text-[10px] font-bold uppercase tracking-widest text-on-surface">
                            第7条（退会）
                        </h3>
                        <p>
                            ユーザーはいつでも退会できます。退会後、投稿データは削除されます。ただし、法令上の保存義務がある場合はこの限りではありません。
                        </p>
                    </section>
                </div>

                <div className="px-6 py-4 border-t border-outline-variant/15">
                    <button
                        type="button"
                        onClick={onClose}
                        className="w-full rounded-md bg-gradient-to-r from-primary to-primary-container py-2 text-sm font-medium text-white transition-opacity hover:opacity-90"
                    >
                        閉じる
                    </button>
                </div>
            </div>
        </div>
    );
}

/**
 * 新規登録ページ。
 */
export default function Register() {
    const [showTerms, setShowTerms] = useState(false);
    const { data, setData, post, processing, errors, reset } = useForm({
        name: "",
        email: "",
        password: "",
        password_confirmation: "",
        terms: false as boolean,
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route("register"), {
            onFinish: () => reset("password", "password_confirmation"),
        });
    };

    return (
        <GuestLayout>
            <Head title="新規登録" />

            {showTerms && <TermsModal onClose={() => setShowTerms(false)} />}

            <form onSubmit={submit} className="space-y-5">
                <div>
                    <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                        表示名
                    </label>
                    <TextInput
                        id="name"
                        name="name"
                        value={data.name}
                        className="block w-full"
                        autoComplete="name"
                        isFocused={true}
                        onChange={(e) => setData("name", e.target.value)}
                        required
                    />
                    <InputError message={errors.name} className="mt-2" />
                </div>

                <div>
                    <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                        メールアドレス
                    </label>
                    <TextInput
                        id="email"
                        type="email"
                        name="email"
                        value={data.email}
                        className="block w-full"
                        autoComplete="username"
                        onChange={(e) => setData("email", e.target.value)}
                        required
                    />
                    <InputError message={errors.email} className="mt-2" />
                </div>

                <div>
                    <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                        パスワード
                    </label>
                    <TextInput
                        id="password"
                        type="password"
                        name="password"
                        value={data.password}
                        className="block w-full"
                        autoComplete="new-password"
                        onChange={(e) => setData("password", e.target.value)}
                        required
                    />
                    <InputError message={errors.password} className="mt-2" />
                </div>

                <div>
                    <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                        パスワード（確認）
                    </label>
                    <TextInput
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        value={data.password_confirmation}
                        className="block w-full"
                        autoComplete="new-password"
                        onChange={(e) =>
                            setData("password_confirmation", e.target.value)
                        }
                        required
                    />
                    <InputError
                        message={errors.password_confirmation}
                        className="mt-2"
                    />
                </div>

                <div>
                    <div className="flex items-center gap-3">
                        <input
                            id="terms"
                            type="checkbox"
                            name="terms"
                            checked={data.terms}
                            onChange={(e) => setData("terms", e.target.checked)}
                            className="cursor-pointer rounded-sm text-primary focus:ring-primary"
                        />
                        <span className="text-sm text-on-surface">
                            <button
                                type="button"
                                onClick={() => setShowTerms(true)}
                                className="font-medium text-primary underline underline-offset-2 transition-colors hover:text-primary-container"
                            >
                                利用規約
                            </button>
                            に同意する
                        </span>
                    </div>
                    <InputError message={errors.terms} className="mt-2" />
                </div>

                <div className="flex items-center justify-between pt-1">
                    <Link
                        href={route("login")}
                        className="text-xs font-medium text-on-surface-variant transition-colors hover:text-primary"
                    >
                        すでにアカウントをお持ちの方
                    </Link>
                    <PrimaryButton className="ms-4" disabled={processing}>
                        登録する
                    </PrimaryButton>
                </div>
            </form>
        </GuestLayout>
    );
}
