import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import FlashMessage from "@/Components/FlashMessage";
import Pagination from "@/Components/Pagination";
import { Head, Link, router } from "@inertiajs/react";
import { useState } from "react";

interface Target {
    id: number;
    name: string;
    sns_account: string;
    sns_platform: string;
    area: string | null;
    instrument: string | null;
    report_count: number;
    latest_report_at: string | null;
}

interface Paginator {
    data: Target[];
    links: any[];
    total: number;
}

/** ホーム画面の Props */
interface Props {
    targets: Paginator;
    keyword: string | null;
    sort: string;
}

/**
 * ドタキャン対象者の検索・一覧表示画面。
 */
export default function Home({ targets, keyword, sort }: Props) {
    const [searchKeyword, setSearchKeyword] = useState(keyword ?? "");
    const [sortValue, setSortValue] = useState(sort);

    const handleSearch = (e: React.FormEvent) => {
        e.preventDefault();
        router.get(route("home"), { keyword: searchKeyword, sort: sortValue });
    };

    const handleSortChange = (newSort: string) => {
        setSortValue(newSort);
        router.get(route("home"), { keyword: searchKeyword, sort: newSort });
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-black tracking-tighter text-primary">
                    ドタキャン対象者を検索
                </h2>
            }
        >
            <Head title="ホーム" />
            <FlashMessage />

            <div className="py-8">
                <div className="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                    {/* 検索・フィルターセクション */}
                    <section className="mb-8 rounded-xl bg-surface-container-low p-6">
                        <form onSubmit={handleSearch} className="mb-4">
                            <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                名前 / SNSアカウントで検索
                            </label>
                            <div className="flex gap-2">
                                <input
                                    type="text"
                                    value={searchKeyword}
                                    onChange={(e) =>
                                        setSearchKeyword(e.target.value)
                                    }
                                    placeholder="例: 山田太郎 / @username"
                                    className="flex-1 rounded-sm border-0 bg-surface-container-lowest px-4 py-2 text-sm text-on-surface shadow-none transition-colors focus:ring-1 focus:ring-primary focus:outline-none"
                                />
                                <button
                                    type="submit"
                                    className="rounded-md bg-gradient-to-br from-primary to-primary-container px-5 py-2 text-xs font-bold uppercase tracking-widest text-white transition-all hover:opacity-90"
                                >
                                    検索
                                </button>
                            </div>
                        </form>

                        {/* 並び替え */}
                        <div className="flex items-center gap-3">
                            <span className="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                並び替え
                            </span>
                            {[
                                { value: "report_count", label: "報告件数順" },
                                { value: "latest", label: "最新順" },
                            ].map((opt) => (
                                <button
                                    key={opt.value}
                                    onClick={() => handleSortChange(opt.value)}
                                    className={`rounded-sm px-3 py-1.5 text-xs font-bold transition-colors ${
                                        sortValue === opt.value
                                            ? "bg-primary text-white"
                                            : "bg-surface-container-highest text-on-surface-variant hover:bg-primary hover:text-white"
                                    }`}
                                >
                                    {opt.label}
                                </button>
                            ))}
                            <span className="ml-auto text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                {targets.total} 件
                            </span>
                        </div>
                    </section>

                    {/* 結果一覧 */}
                    {targets.data.length === 0 ? (
                        <div className="py-16 text-center">
                            <p className="mb-2 text-sm font-bold text-on-surface-variant">
                                検索結果が見つかりませんでした。
                            </p>
                            <p className="mb-6 text-xs text-on-surface-variant/60">
                                対象者を新規登録して報告できます。
                            </p>
                            <Link
                                href={route("reports.create", {
                                    keyword: searchKeyword,
                                })}
                                className="inline-block rounded-md bg-gradient-to-br from-primary to-primary-container px-6 py-2.5 text-xs font-bold uppercase tracking-widest text-white transition-all hover:opacity-90"
                            >
                                この対象者を新規登録して報告する
                            </Link>
                        </div>
                    ) : (
                        <div className="space-y-3">
                            {targets.data.map((target) => (
                                <Link
                                    key={target.id}
                                    href={route("targets.show", target.id)}
                                    className="block rounded-lg bg-surface-container-lowest p-5 shadow-[0_2px_8px_rgba(26,28,30,0.04)] transition-all hover:shadow-[0_4px_16px_rgba(26,28,30,0.08)] hover:border-primary/10 border border-transparent"
                                >
                                    <div className="flex items-center justify-between">
                                        <div className="flex-1 min-w-0">
                                            <h3 className="font-bold text-on-surface">
                                                {target.name}
                                            </h3>
                                            <p className="mt-0.5 text-xs text-on-surface-variant">
                                                {target.sns_account} ·{" "}
                                                {target.sns_platform}
                                                {target.area &&
                                                    ` · ${target.area}`}
                                                {target.instrument &&
                                                    ` · ${target.instrument}`}
                                            </p>
                                            {target.latest_report_at && (
                                                <p className="mt-1 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant/60">
                                                    最終報告:{" "}
                                                    {new Date(
                                                        target.latest_report_at,
                                                    ).toLocaleDateString(
                                                        "ja-JP",
                                                    )}
                                                </p>
                                            )}
                                        </div>
                                        <div className="ml-6 shrink-0 text-right">
                                            <span className="text-3xl font-black tracking-tighter text-primary">
                                                {target.report_count}
                                            </span>
                                            <p className="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                                件の報告
                                            </p>
                                        </div>
                                    </div>
                                </Link>
                            ))}
                        </div>
                    )}

                    <Pagination links={targets.links} />
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
