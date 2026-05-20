import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import FlashMessage from "@/Components/FlashMessage";
import Pagination from "@/Components/Pagination";
import { Head, router } from "@inertiajs/react";
import { useState } from "react";

interface Flag {
    id: number;
    reason: number;
    note: string | null;
}

interface Report {
    id: number;
    status: number;
    cancelled_on: string;
    detail: string;
    created_at: string;
    flags_count: number;
    user: { id: number; name: string; email: string } | null;
    target: { id: number; name: string; sns_account: string };
    rebuttal: {
        id: number;
        body: string;
        user: { id: number; name: string } | null;
    } | null;
    flags: Flag[];
}

interface Paginator {
    data: Report[];
    links: any[];
    total: number;
}

/** 管理画面 報告管理の Props */
interface Props {
    reports: Paginator;
    filters: { status?: string; keyword?: string; sort?: string };
}

const FLAG_REASON_LABELS: Record<number, string> = {
    0: "虚偽報告",
    1: "嫌がらせ",
    2: "その他",
};

const SORT_OPTIONS = [
    { value: "newest", label: "最新順" },
    { value: "flags", label: "通報数順" },
    { value: "rebuttal", label: "反論あり順" },
];

const STATUS_OPTIONS = [
    { value: "all", label: "全て" },
    { value: "0", label: "公開" },
    { value: "1", label: "保留" },
    { value: "2", label: "非表示" },
];

const STATUS_LABELS: Record<number, string> = {
    0: "公開",
    1: "保留",
    2: "非表示",
};

const STATUS_CHANGE_LABELS: Record<number, string> = {
    0: "公開に変更",
    1: "保留に変更",
    2: "非表示に変更",
};

/** ステータスバッジのスタイル — rounded-sm + tonal colors (No-Line Rule準拠) */
const STATUS_BADGE: Record<number, string> = {
    0: "bg-green-100 text-green-800",
    1: "bg-tertiary-fixed text-on-tertiary-fixed-variant",
    2: "bg-surface-container-highest text-on-surface-variant",
};

/** 共通セレクトスタイル */
const selectCls =
    "rounded-sm border-0 bg-surface-container-lowest px-3 py-2 text-sm text-on-surface shadow-none focus:ring-1 focus:ring-primary focus:outline-none";

/**
 * 管理画面 報告管理ページ。
 *
 * DESIGN.md Data Tables 準拠: divide線なし、行交互bg、py-2 高密度。
 */
export default function AdminReportsIndex({ reports, filters }: Props) {
    const [keyword, setKeyword] = useState(filters.keyword ?? "");
    const [status, setStatus] = useState(filters.status ?? "1");
    const [sort, setSort] = useState(filters.sort ?? "newest");
    const [selectedReport, setSelectedReport] = useState<Report | null>(null);

    const search = () => {
        router.get(route("admin.reports.index"), { keyword, status, sort });
    };

    const changeStatus = (reportId: number, newStatus: number) => {
        router.patch(route("admin.reports.status", reportId), {
            status: newStatus,
        });
    };

    const deleteReport = (reportId: number) => {
        if (confirm("この報告を削除しますか？")) {
            router.delete(route("admin.reports.destroy", reportId));
        }
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-black tracking-tighter text-primary">
                    報告管理
                </h2>
            }
        >
            <Head title="報告管理" />
            <FlashMessage />

            <div className="py-8">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    {/* フィルターセクション */}
                    <section className="mb-8 rounded-xl bg-surface-container-low p-6">
                        <div className="flex flex-wrap items-end gap-6">
                            <div className="flex-[2] min-w-[200px]">
                                <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                    対象者名 / SNS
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
                                    ステータス
                                </label>
                                <select
                                    className={`w-full ${selectCls}`}
                                    value={status}
                                    onChange={(e) => {
                                        setStatus(e.target.value);
                                        router.get(
                                            route("admin.reports.index"),
                                            {
                                                keyword,
                                                status: e.target.value,
                                                sort,
                                            },
                                        );
                                    }}
                                >
                                    {STATUS_OPTIONS.map((o) => (
                                        <option key={o.value} value={o.value}>
                                            {o.label}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="flex-1 min-w-[160px]">
                                <label className="mb-2 block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                    並べ替え
                                </label>
                                <select
                                    className={`w-full ${selectCls}`}
                                    value={sort}
                                    onChange={(e) => {
                                        setSort(e.target.value);
                                        router.get(
                                            route("admin.reports.index"),
                                            {
                                                keyword,
                                                status,
                                                sort: e.target.value,
                                            },
                                        );
                                    }}
                                >
                                    {SORT_OPTIONS.map((o) => (
                                        <option key={o.value} value={o.value}>
                                            {o.label}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <button
                                onClick={search}
                                className="rounded-md bg-gradient-to-br from-primary to-primary-container px-5 py-2 text-xs font-bold uppercase tracking-widest text-white transition-all hover:opacity-90"
                            >
                                絞り込む
                            </button>
                        </div>
                        <p className="mt-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                            {reports.total}件
                        </p>
                    </section>

                    {/* テーブル — divide線なし、交互bg、高密度 */}
                    <div className="overflow-hidden rounded-xl">
                        <table className="min-w-full">
                            <thead className="bg-surface-container-low">
                                <tr>
                                    {[
                                        "ID",
                                        "対象者",
                                        "投稿者",
                                        "ドタキャン日",
                                        "ステータス",
                                        "通報数",
                                        "反論",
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
                                {reports.data.map((report, idx) => (
                                    <tr
                                        key={report.id}
                                        className={
                                            idx % 2 === 0
                                                ? "bg-background"
                                                : "bg-surface-container-lowest"
                                        }
                                    >
                                        <td className="px-4 py-2 text-xs font-black text-on-surface-variant">
                                            #{report.id}
                                        </td>
                                        <td className="px-4 py-2">
                                            <div className="text-sm font-bold text-primary">
                                                {report.target?.name}
                                            </div>
                                            <div className="text-[10px] text-on-surface-variant">
                                                {report.target?.sns_account}
                                            </div>
                                        </td>
                                        <td className="px-4 py-2 text-sm text-on-surface-variant">
                                            {report.user?.name ?? "匿名"}
                                        </td>
                                        <td className="px-4 py-2 text-xs text-on-surface-variant">
                                            {new Date(
                                                report.cancelled_on,
                                            ).toLocaleString("ja-JP", {
                                                year: "numeric",
                                                month: "numeric",
                                                day: "numeric",
                                                hour: "2-digit",
                                                minute: "2-digit",
                                            })}
                                        </td>
                                        <td className="px-4 py-2">
                                            <span
                                                className={`rounded-sm px-2 py-0.5 text-[10px] font-bold uppercase ${STATUS_BADGE[report.status]}`}
                                            >
                                                {STATUS_LABELS[report.status]}
                                            </span>
                                        </td>
                                        <td className="px-4 py-2">
                                            <span
                                                className={`text-xs font-bold ${report.flags_count >= 3 ? "text-on-error-container" : "text-on-surface-variant"}`}
                                            >
                                                {report.flags_count} 件
                                            </span>
                                        </td>
                                        <td className="px-4 py-2">
                                            {report.rebuttal ? (
                                                <span className="rounded-sm bg-surface-container-high px-2 py-0.5 text-[10px] font-bold uppercase text-on-surface-variant">
                                                    あり
                                                </span>
                                            ) : (
                                                <span className="text-on-surface-variant/30">
                                                    —
                                                </span>
                                            )}
                                        </td>
                                        <td className="px-4 py-2">
                                            <div className="flex flex-wrap gap-1">
                                                <button
                                                    onClick={() =>
                                                        setSelectedReport(
                                                            report,
                                                        )
                                                    }
                                                    className="rounded-sm bg-surface-container-high px-3 py-1 text-xs font-bold text-on-surface-variant transition-colors hover:bg-primary hover:text-white"
                                                >
                                                    詳細
                                                </button>
                                                {[0, 1, 2]
                                                    .filter(
                                                        (s) =>
                                                            s !== report.status,
                                                    )
                                                    .map((s) => (
                                                        <button
                                                            key={s}
                                                            onClick={() =>
                                                                changeStatus(
                                                                    report.id,
                                                                    s,
                                                                )
                                                            }
                                                            className="rounded-sm bg-surface-container-high px-3 py-1 text-xs font-bold text-on-surface-variant transition-colors hover:bg-surface-container-highest"
                                                        >
                                                            {
                                                                STATUS_CHANGE_LABELS[
                                                                    s
                                                                ]
                                                            }
                                                        </button>
                                                    ))}
                                                <button
                                                    onClick={() =>
                                                        deleteReport(report.id)
                                                    }
                                                    className="rounded-sm bg-error-container px-3 py-1 text-xs font-bold text-on-error-container transition-colors hover:bg-error-zen hover:text-white"
                                                >
                                                    削除
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                        {reports.data.length === 0 && (
                            <p className="bg-background py-12 text-center text-sm font-bold text-on-surface-variant">
                                報告が見つかりませんでした。
                            </p>
                        )}
                    </div>

                    <Pagination links={reports.links} />
                </div>
            </div>

            {/* 詳細モーダル */}
            {selectedReport && (
                <div
                    className="fixed inset-0 z-50 flex items-center justify-center bg-on-surface/20 backdrop-blur-sm p-4 md:p-8"
                    onClick={() => setSelectedReport(null)}
                >
                    <div
                        className="flex w-full max-w-4xl max-h-[90vh] flex-col overflow-hidden rounded-xl bg-surface-container-lowest shadow-[0_12px_40px_rgba(26,28,30,0.06)]"
                        onClick={(e) => e.stopPropagation()}
                    >
                        {/* モーダルヘッダー */}
                        <div className="flex items-center justify-between border-b border-outline-variant/15 bg-surface-container-low px-6 py-5">
                            <div>
                                <h3 className="text-xl font-black tracking-tighter text-primary">
                                    報告詳細 #{selectedReport.id}
                                </h3>
                                <p className="mt-0.5 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                    管理ケーススタディ
                                </p>
                            </div>
                            <button
                                onClick={() => setSelectedReport(null)}
                                className="flex h-9 w-9 items-center justify-center rounded-full text-on-surface-variant transition-colors hover:bg-surface-container-high"
                            >
                                ✕
                            </button>
                        </div>

                        {/* モーダル本文 */}
                        <div className="flex-1 overflow-y-auto p-6 md:p-8">
                            {/* 基本情報グリッド */}
                            <div className="mb-8 grid grid-cols-2 gap-4 md:grid-cols-4">
                                {[
                                    {
                                        label: "対象者",
                                        value: selectedReport.target?.name,
                                    },
                                    {
                                        label: "報告者",
                                        value:
                                            selectedReport.user?.name ?? "匿名",
                                    },
                                    {
                                        label: "ドタキャン日",
                                        value: new Date(
                                            selectedReport.cancelled_on,
                                        ).toLocaleDateString("ja-JP"),
                                    },
                                    { label: "ステータス", value: null },
                                ].map((item) => (
                                    <div
                                        key={item.label}
                                        className="rounded-sm bg-surface-container-low p-4"
                                    >
                                        <p className="mb-1 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                            {item.label}
                                        </p>
                                        {item.value !== null ? (
                                            <p className="font-bold text-primary">
                                                {item.value}
                                            </p>
                                        ) : (
                                            <span
                                                className={`rounded-sm px-2 py-0.5 text-[10px] font-bold uppercase ${STATUS_BADGE[selectedReport.status]}`}
                                            >
                                                {
                                                    STATUS_LABELS[
                                                        selectedReport.status
                                                    ]
                                                }
                                            </span>
                                        )}
                                    </div>
                                ))}
                            </div>

                            {/* 報告内容 */}
                            <div className="mb-8">
                                <h4 className="mb-3 flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-on-surface-variant">
                                    <span className="inline-block h-4 w-1 rounded-full bg-primary" />
                                    報告内容
                                </h4>
                                <div className="rounded-lg border-l-4 border-primary bg-surface-container-low p-5">
                                    <p className="text-sm leading-relaxed text-on-surface whitespace-pre-wrap">
                                        {selectedReport.detail}
                                    </p>
                                </div>
                            </div>

                            {/* 反論内容 */}
                            <div className="mb-8">
                                <h4 className="mb-3 flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-on-surface-variant">
                                    <span className="inline-block h-4 w-1 rounded-full bg-secondary" />
                                    反論内容
                                </h4>
                                {selectedReport.rebuttal ? (
                                    <div className="rounded-lg border border-outline-variant/15 bg-surface-container-lowest p-4">
                                        <p className="mb-1 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                            {selectedReport.rebuttal.user
                                                ?.name ?? "不明"}
                                        </p>
                                        <p className="text-sm leading-relaxed text-on-surface whitespace-pre-wrap">
                                            {selectedReport.rebuttal.body}
                                        </p>
                                    </div>
                                ) : (
                                    <p className="text-sm text-on-surface-variant/60">
                                        反論はありません。
                                    </p>
                                )}
                            </div>

                            {/* 通報詳細 */}
                            <div>
                                <h4 className="mb-3 flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-on-surface-variant">
                                    <span className="inline-block h-4 w-1 rounded-full bg-error-zen" />
                                    通報詳細
                                    <span className="ml-1 rounded-sm bg-surface-container-highest px-2 py-0.5 text-[10px]">
                                        {selectedReport.flags.length} 件
                                    </span>
                                </h4>
                                {selectedReport.flags.length === 0 ? (
                                    <p className="text-sm text-on-surface-variant/60">
                                        通報はありません。
                                    </p>
                                ) : (
                                    <table className="w-full text-left text-sm">
                                        <thead className="bg-surface-container-low">
                                            <tr>
                                                {["理由", "備考", ""].map(
                                                    (h) => (
                                                        <th
                                                            key={h}
                                                            className="p-3 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant"
                                                        >
                                                            {h}
                                                        </th>
                                                    ),
                                                )}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {selectedReport.flags.map(
                                                (flag, idx) => (
                                                    <tr
                                                        key={flag.id}
                                                        className={
                                                            idx % 2 === 0
                                                                ? "bg-background"
                                                                : "bg-surface-container-lowest"
                                                        }
                                                    >
                                                        <td className="p-3 font-bold text-on-error-container">
                                                            {FLAG_REASON_LABELS[
                                                                flag.reason
                                                            ] ?? "不明"}
                                                        </td>
                                                        <td className="p-3 text-secondary italic">
                                                            {flag.note ?? "—"}
                                                        </td>
                                                        <td />
                                                    </tr>
                                                ),
                                            )}
                                        </tbody>
                                    </table>
                                )}
                            </div>
                        </div>

                        {/* モーダルフッター */}
                        <div className="flex justify-center gap-3 border-t border-outline-variant/15 bg-surface-container-low px-6 py-4">
                            <button
                                onClick={() => setSelectedReport(null)}
                                className="rounded-sm border border-outline-variant/50 bg-surface-container-lowest px-6 py-2 text-xs font-bold uppercase tracking-widest text-on-surface transition-colors hover:bg-surface-container-high"
                            >
                                閉じる
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </AuthenticatedLayout>
    );
}
