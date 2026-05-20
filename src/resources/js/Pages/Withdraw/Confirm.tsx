import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import InputError from "@/Components/InputError";
import TextInput from "@/Components/TextInput";
import { Head, useForm, Link } from "@inertiajs/react";

/**
 * 退会確認ページ。
 */
export default function WithdrawalConfirm() {
    const {
        data,
        setData,
        delete: destroy,
        processing,
        errors,
    } = useForm({
        password: "",
    });

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        destroy(route("withdrawal.destroy"));
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-black tracking-tighter text-primary">
                    退会確認
                </h2>
            }
        >
            <Head title="退会確認" />

            <div className="py-8">
                <div className="mx-auto max-w-lg px-4 sm:px-6 lg:px-8">
                    {/* 警告セクション */}
                    <section className="mb-6 rounded-xl bg-error-container/30 p-6">
                        <h3 className="mb-3 text-[10px] font-black uppercase tracking-widest text-on-error-container">
                            退会する前にご確認ください
                        </h3>
                        <ul className="space-y-1.5 text-xs text-on-surface-variant">
                            {[
                                "投稿した報告は退会後もシステムに残ります",
                                "退会後は同じメールアドレスでの再登録はできません",
                                "この操作は取り消せません",
                            ].map((item) => (
                                <li
                                    key={item}
                                    className="flex items-start gap-2"
                                >
                                    <span className="mt-0.5 text-on-error-container">
                                        ·
                                    </span>
                                    {item}
                                </li>
                            ))}
                        </ul>
                    </section>

                    {/* 確認フォーム */}
                    <section className="rounded-xl bg-surface-container-low p-6">
                        <form onSubmit={submit} className="space-y-5">
                            <div>
                                <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                    パスワードを入力して退会を確定する
                                </label>
                                <TextInput
                                    id="password"
                                    type="password"
                                    className="block w-full"
                                    value={data.password}
                                    onChange={(e) =>
                                        setData("password", e.target.value)
                                    }
                                    placeholder="現在のパスワード"
                                />
                                <InputError
                                    message={errors.password}
                                    className="mt-2"
                                />
                            </div>

                            <div className="flex items-center justify-between">
                                <Link
                                    href={route("profile.edit")}
                                    className="text-xs font-medium text-on-surface-variant transition-colors hover:text-primary"
                                >
                                    ← キャンセル
                                </Link>
                                <button
                                    type="submit"
                                    disabled={processing || !data.password}
                                    className="rounded-sm bg-error-container px-5 py-2 text-xs font-bold uppercase tracking-widest text-on-error-container transition-colors hover:bg-error-zen hover:text-white disabled:opacity-40"
                                >
                                    退会する
                                </button>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
