import InputError from "@/Components/InputError";
import Modal from "@/Components/Modal";
import PrimaryButton from "@/Components/PrimaryButton";
import { useForm } from "@inertiajs/react";

/** 反論投稿モーダルの Props */
interface Props {
    show: boolean;
    reportId: number;
    onClose: () => void;
}

/**
 * 報告への反論を投稿するモーダル。
 *
 * 1件の報告につき1件のみ投稿可能。
 */
export default function RebuttalModal({ show, reportId, onClose }: Props) {
    const { data, setData, post, processing, errors, reset } = useForm({
        body: "",
    });

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        post(route("rebuttals.store", reportId), {
            onSuccess: () => {
                reset();
                onClose();
            },
        });
    };

    return (
        <Modal show={show} onClose={onClose}>
            <form onSubmit={submit}>
                {/* ヘッダー */}
                <div className="flex items-center justify-between bg-surface-container-low px-6 py-5 border-b border-outline-variant/15">
                    <div>
                        <h2 className="text-xl font-black tracking-tighter text-primary">
                            反論を投稿する
                        </h2>
                        <p className="mt-0.5 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                            1件の報告につき1件のみ投稿可能
                        </p>
                    </div>
                    <button
                        type="button"
                        onClick={onClose}
                        className="flex h-8 w-8 items-center justify-center rounded-full text-on-surface-variant transition-colors hover:bg-surface-container-high"
                    >
                        ✕
                    </button>
                </div>

                {/* 本文 */}
                <div className="px-6 py-6">
                    <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                        反論内容{" "}
                        <span className="text-on-error-container">*</span>
                    </label>
                    <textarea
                        id="body"
                        className="block w-full rounded-sm border-0 bg-surface-container-high px-4 py-3 text-sm text-on-surface shadow-none transition-colors focus:bg-primary/5 focus:ring-1 focus:ring-primary focus:outline-none"
                        rows={6}
                        value={data.body}
                        onChange={(e) => setData("body", e.target.value)}
                        maxLength={1000}
                        placeholder="反論内容を入力してください（最大1000文字）"
                    />
                    <InputError message={errors.body} className="mt-2" />
                    <p className="mt-1 text-[10px] text-on-surface-variant">
                        {data.body.length} / 1000
                    </p>
                </div>

                {/* フッター */}
                <div className="flex justify-end gap-3 border-t border-outline-variant/15 bg-surface-container-low px-6 py-4">
                    <button
                        type="button"
                        onClick={onClose}
                        className="rounded-sm border border-outline-variant/50 bg-surface-container-lowest px-5 py-2 text-xs font-bold uppercase tracking-widest text-on-surface transition-colors hover:bg-surface-container-high"
                    >
                        キャンセル
                    </button>
                    <PrimaryButton disabled={processing}>
                        反論を投稿する
                    </PrimaryButton>
                </div>
            </form>
        </Modal>
    );
}
