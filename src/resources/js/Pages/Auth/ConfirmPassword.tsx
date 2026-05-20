import InputError from "@/Components/InputError";
import PrimaryButton from "@/Components/PrimaryButton";
import TextInput from "@/Components/TextInput";
import GuestLayout from "@/Layouts/GuestLayout";
import { Head, useForm } from "@inertiajs/react";
import { FormEventHandler } from "react";

/**
 * パスワード再確認ページ。
 *
 * セキュアな操作の前にパスワードを再確認する。
 */
export default function ConfirmPassword() {
    const { data, setData, post, processing, errors, reset } = useForm({
        password: "",
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route("password.confirm"), {
            onFinish: () => reset("password"),
        });
    };

    return (
        <GuestLayout>
            <Head title="パスワード確認" />

            <p className="mb-5 text-xs leading-relaxed text-on-surface-variant">
                セキュリティ保護のため、続行する前にパスワードを入力してください。
            </p>

            <form onSubmit={submit} className="space-y-5">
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
                        isFocused={true}
                        onChange={(e) => setData("password", e.target.value)}
                    />
                    <InputError message={errors.password} className="mt-2" />
                </div>

                <div className="flex justify-end pt-1">
                    <PrimaryButton className="ms-4" disabled={processing}>
                        確認する
                    </PrimaryButton>
                </div>
            </form>
        </GuestLayout>
    );
}
