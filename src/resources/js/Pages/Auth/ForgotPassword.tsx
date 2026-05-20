import InputError from "@/Components/InputError";
import PrimaryButton from "@/Components/PrimaryButton";
import TextInput from "@/Components/TextInput";
import GuestLayout from "@/Layouts/GuestLayout";
import { Head, useForm } from "@inertiajs/react";
import { FormEventHandler } from "react";

/**
 * パスワードリセット申請ページ。
 */
export default function ForgotPassword({ status }: { status?: string }) {
    const { data, setData, post, processing, errors } = useForm({
        email: "",
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route("password.email"));
    };

    return (
        <GuestLayout>
            <Head title="パスワードリセット申請" />

            <p className="mb-5 text-xs leading-relaxed text-on-surface-variant">
                パスワードをお忘れの方は、登録済みのメールアドレスを入力してください。
                パスワード再設定用のリンクをメールでお送りします。
            </p>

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
                        isFocused={true}
                        onChange={(e) => setData("email", e.target.value)}
                    />
                    <InputError message={errors.email} className="mt-2" />
                </div>

                <div className="flex justify-end">
                    <PrimaryButton disabled={processing}>
                        リセットメールを送信する
                    </PrimaryButton>
                </div>
            </form>
        </GuestLayout>
    );
}
