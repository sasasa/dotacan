import PrimaryButton from "@/Components/PrimaryButton";
import GuestLayout from "@/Layouts/GuestLayout";
import { Head, Link, useForm } from "@inertiajs/react";
import { FormEventHandler } from "react";

/**
 * メールアドレス確認ページ。
 */
export default function VerifyEmail({ status }: { status?: string }) {
    const { post, processing } = useForm({});

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route("verification.send"));
    };

    return (
        <GuestLayout>
            <Head title="メールアドレスの確認" />

            <p className="mb-5 text-xs leading-relaxed text-on-surface-variant">
                ご登録のメールアドレス宛に認証リンクを送信しました。
                メールをご確認いただき、リンクをクリックして認証を完了してください。
            </p>

            {status === "verification-link-sent" && (
                <div className="mb-4 text-xs font-bold text-primary">
                    認証メールを再送信しました。
                </div>
            )}

            <form onSubmit={submit}>
                <div className="flex items-center justify-between">
                    <PrimaryButton disabled={processing}>
                        認証メールを再送信する
                    </PrimaryButton>

                    <Link
                        href={route("logout")}
                        method="post"
                        as="button"
                        className="text-xs font-medium text-on-surface-variant transition-colors hover:text-primary focus:outline-none"
                    >
                        ログアウト
                    </Link>
                </div>
            </form>
        </GuestLayout>
    );
}
