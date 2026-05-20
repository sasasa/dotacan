import InputError from "@/Components/InputError";
import Modal from "@/Components/Modal";
import PrimaryButton from "@/Components/PrimaryButton";
import { useForm } from "@inertiajs/react";

/** 通報モーダルの Props */
interface Props {
    show: boolean;
    reportId: number;
    onClose: () => void;
}

const REASONS = [
    { value: 0, label: "虚偽報告" },
    { value: 1, label: "嫌がらせ目的" },
    { value: 2, label: "その他" },
];

/**
 * 報告を通報するモーダル。
 *
 * 通報が3件集まると自動的に保留状態になる。
 */
export default function FlagModal({ show, reportId, onClose }: Props) {
    const { data, setData, post, processing, errors, reset } = useForm({
        reason: "",
        note: "",
    });

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        post(route("flags.store", reportId), {
            onSuccess: () => {
                reset();
                onClose();
            },
        });
    };

    return (
        <Modal show={show} onClose={onClose} maxWidth="md">
            <form onSubmit={submit}>
                {/* ヘッダー */}
                <div className="flex items-center justify-between bg-surface-container-low px-6 py-5 border-b border-outline-variant/15">
                    <div>
                        <h2 className="text-xl font-black tracking-tighter text-primary">
                            報告を通報する
                        </h2>
                        <p className="mt-0.5 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                            複数の通報が集まると自動保留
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
                <div className="px-6 py-6 space-y-5">
                    <div>
                        <p className="mb-3 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                            通報理由{" "}
                            <span className="text-on-error-container">*</span>
                        </p>
                        <div className="space-y-2">
                            {REASONS.map((r) => (
                                <label
                                    key={r.value}
                                    className="flex cursor-pointer items-center gap-3 rounded-sm px-4 py-3 transition-colors hover:bg-surface-container-high"
                                >
                                    <input
                                        type="radio"
                                        name="reason"
                                        value={r.value}
                                        checked={
                                            data.reason === String(r.value)
                                        }
                                        onChange={(e) =>
                                            setData("reason", e.target.value)
                                        }
                                        className="text-primary focus:ring-primary"
                                    />
                                    <span className="text-sm font-medium text-on-surface">
                                        {r.label}
                                    </span>
                                </label>
                            ))}
                        </div>
                        <InputError message={errors.reason} className="mt-2" />
                    </div>

                    <div>
                        <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                            補足コメント（任意）
                        </label>
                        <textarea
                            className="block w-full rounded-sm border-0 bg-surface-container-high px-4 py-3 text-sm text-on-surface shadow-none transition-colors focus:bg-primary/5 focus:ring-1 focus:ring-primary focus:outline-none"
                            rows={3}
                            value={data.note}
                            onChange={(e) => setData("note", e.target.value)}
                            maxLength={500}
                        />
                        <InputError message={errors.note} className="mt-2" />
                    </div>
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
                        通報する
                    </PrimaryButton>
                </div>
            </form>
        </Modal>
    );
}
