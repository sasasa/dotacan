import FlashMessage from "@/Components/FlashMessage";
import InputError from "@/Components/InputError";
import PrimaryButton from "@/Components/PrimaryButton";
import TextInput from "@/Components/TextInput";
import GuestLayout from "@/Layouts/GuestLayout";
import { Head, Link, useForm } from "@inertiajs/react";
import { FormEventHandler } from "react";

/**
 * ログインページ。
 */
export default function Login({
    status,
    canResetPassword,
}: {
    status?: string;
    canResetPassword: boolean;
}) {
    const { data, setData, post, processing, errors, reset } = useForm({
        email: "",
        password: "",
        remember: false as boolean,
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route("login"), {
            onFinish: () => reset("password"),
        });
    };

    return (
        <GuestLayout>
            <Head title="ログイン" />
            <FlashMessage />

            {status && (
                <div className="mb-4 text-xs font-bold text-primary">
                    {status}
                </div>
            )}

            <form onSubmit={submit} className="space-y-5">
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
                        isFocused={true}
                        onChange={(e) => setData("email", e.target.value)}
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
                        autoComplete="current-password"
                        onChange={(e) => setData("password", e.target.value)}
                    />
                    <InputError message={errors.password} className="mt-2" />
                </div>

                <div className="flex items-center justify-between pt-1">
                    {canResetPassword && (
                        <Link
                            href={route("password.request")}
                            className="text-xs font-medium text-on-surface-variant transition-colors hover:text-primary"
                        >
                            パスワードをお忘れの方はこちら
                        </Link>
                    )}
                    <PrimaryButton className="ms-auto" disabled={processing}>
                        ログイン
                    </PrimaryButton>
                </div>
            </form>

            <div className="mt-6 border-t border-outline-variant/15 pt-5 text-center text-xs text-on-surface-variant">
                アカウントをお持ちでない方は{" "}
                <Link
                    href={route("register")}
                    className="font-bold text-primary transition-colors hover:text-primary-container"
                >
                    新規登録
                </Link>
            </div>
        </GuestLayout>
    );
}
