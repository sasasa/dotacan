import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import FlashMessage from "@/Components/FlashMessage";
import Pagination from "@/Components/Pagination";
import { Head, router } from "@inertiajs/react";
import { useState } from "react";

interface User {
    id: number;
    name: string;
    email: string;
    is_admin: boolean;
    deleted_at: string | null;
    created_at: string;
    reports_count: number;
}

interface Paginator {
    data: User[];
    links: any[];
    total: number;
}

/** 管理画面 ユーザー管理の Props */
interface Props {
    users: Paginator;
    filters: { keyword?: string; status?: string };
}

/**
 * 管理画面 ユーザー管理ページ。
 *
 * DESIGN.md Data Tables 準拠: divide線なし、行交互bg、高密度。
 */
export default function AdminUsersIndex({ users, filters }: Props) {
    const [keyword, setKeyword] = useState(filters.keyword ?? "");
    const [status, setStatus] = useState(filters.status ?? "");

    const search = () => {
        router.get(route("admin.users.index"), { keyword, status });
    };

    const freeze = (userId: number) => {
        if (confirm("このユーザーを凍結しますか？")) {
            router.patch(route("admin.users.freeze", userId));
        }
    };

    const unfreeze = (userId: number) => {
        if (confirm("このユーザーの凍結を解除しますか？")) {
            router.patch(route("admin.users.unfreeze", userId));
        }
    };

    const forceWithdraw = (userId: number) => {
        if (confirm("このユーザーを強制退会させますか？")) {
            router.delete(route("admin.users.destroy", userId));
        }
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-black tracking-tighter text-primary">
                    ユーザー管理
                </h2>
            }
        >
            <Head title="ユーザー管理" />
            <FlashMessage />

            <div className="py-8">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    {/* フィルターセクション */}
                    <section className="mb-8 rounded-xl bg-surface-container-low p-6">
                        <div className="flex flex-wrap items-end gap-6">
                            <div className="flex-[2] min-w-[200px]">
                                <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                    名前 / メール
                                </label>
                                <input
                                    type="text"
                                    className="w-full rounded-sm border-0 bg-surface-container-lowest px-4 py-2 text-sm text-on-surface shadow-none focus:ring-1 focus:ring-primary focus:outline-none"
                                    value={keyword}
                                    onChange={(e) => setKeyword(e.target.value)}
                                    onKeyDown={(e) =>
                                        e.key === "Enter" && search()
                                    }
                                    placeholder="キーワードを入力..."
                                />
                            </div>
                            <div className="flex-1 min-w-[160px]">
                                <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                    状態
                                </label>
                                <select
                                    className="w-full rounded-sm border-0 bg-surface-container-lowest px-3 py-2 text-sm text-on-surface shadow-none focus:ring-1 focus:ring-primary focus:outline-none"
                                    value={status}
                                    onChange={(e) => {
                                        setStatus(e.target.value);
                                        router.get(route("admin.users.index"), {
                                            keyword,
                                            status: e.target.value,
                                        });
                                    }}
                                >
                                    <option value="">全て</option>
                                    <option value="active">有効</option>
                                    <option value="frozen">凍結中</option>
                                </select>
                            </div>
                            <button
                                onClick={search}
                                className="rounded-md bg-gradient-to-br from-primary to-primary-container px-5 py-2 text-xs font-bold uppercase tracking-widest text-white transition-all hover:opacity-90"
                            >
                                検索
                            </button>
                        </div>
                        <p className="mt-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                            {users.total} 件
                        </p>
                    </section>

                    {/* テーブル — divide線なし、交互bg、高密度 */}
                    <div className="overflow-hidden rounded-xl">
                        <table className="min-w-full">
                            <thead className="bg-surface-container-low">
                                <tr>
                                    {[
                                        "ID",
                                        "名前",
                                        "メール",
                                        "状態",
                                        "登録日",
                                        "投稿報告数",
                                        "操作",
                                    ].map((h) => (
                                        <th
                                            key={h}
                                            className="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-widest text-on-surface-variant"
                                        >
                                            {h}
                                        </th>
                                    ))}
                                </tr>
                            </thead>
                            <tbody>
                                {users.data.map((user, idx) => (
                                    <tr
                                        key={user.id}
                                        className={
                                            idx % 2 === 0
                                                ? "bg-background"
                                                : "bg-surface-container-lowest"
                                        }
                                    >
                                        <td className="px-4 py-2 text-xs font-black text-on-surface-variant">
                                            #{user.id}
                                        </td>
                                        <td className="px-4 py-2">
                                            <div className="text-sm font-bold text-on-surface">
                                                {user.name}
                                            </div>
                                            {user.is_admin && (
                                                <span className="text-[10px] font-bold uppercase tracking-widest text-primary">
                                                    管理者
                                                </span>
                                            )}
                                        </td>
                                        <td className="px-4 py-2 text-xs text-on-surface-variant">
                                            {user.email}
                                        </td>
                                        <td className="px-4 py-2">
                                            {user.deleted_at ? (
                                                <span className="rounded-sm bg-error-container px-2 py-0.5 text-[10px] font-bold uppercase text-on-error-container">
                                                    凍結中
                                                </span>
                                            ) : (
                                                <span className="rounded-sm bg-green-100 px-2 py-0.5 text-[10px] font-bold uppercase text-green-800">
                                                    有効
                                                </span>
                                            )}
                                        </td>
                                        <td className="px-4 py-2 text-xs text-on-surface-variant">
                                            {new Date(
                                                user.created_at,
                                            ).toLocaleDateString("ja-JP")}
                                        </td>
                                        <td className="px-4 py-2 text-xs font-bold text-on-surface-variant">
                                            {user.reports_count} 件
                                        </td>
                                        <td className="px-4 py-2">
                                            {!user.is_admin && (
                                                <div className="flex gap-1">
                                                    {user.deleted_at ? (
                                                        <button
                                                            onClick={() =>
                                                                unfreeze(
                                                                    user.id,
                                                                )
                                                            }
                                                            className="rounded-sm bg-surface-container-high px-3 py-1 text-xs font-bold text-on-surface-variant transition-colors hover:bg-green-100 hover:text-green-800"
                                                        >
                                                            凍結解除
                                                        </button>
                                                    ) : (
                                                        <button
                                                            onClick={() =>
                                                                freeze(user.id)
                                                            }
                                                            className="rounded-sm bg-surface-container-high px-3 py-1 text-xs font-bold text-on-surface-variant transition-colors hover:bg-tertiary-fixed hover:text-on-tertiary-fixed-variant"
                                                        >
                                                            凍結する
                                                        </button>
                                                    )}
                                                    <button
                                                        onClick={() =>
                                                            forceWithdraw(
                                                                user.id,
                                                            )
                                                        }
                                                        className="rounded-sm bg-error-container px-3 py-1 text-xs font-bold text-on-error-container transition-colors hover:bg-error-zen hover:text-white"
                                                    >
                                                        強制退会
                                                    </button>
                                                </div>
                                            )}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                        {users.data.length === 0 && (
                            <p className="bg-background py-12 text-center text-sm font-bold text-on-surface-variant">
                                ユーザーが見つかりませんでした。
                            </p>
                        )}
                    </div>

                    <Pagination links={users.links} />
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
