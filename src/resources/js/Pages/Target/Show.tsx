import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import FlashMessage from "@/Components/FlashMessage";
import Pagination from "@/Components/Pagination";
import RebuttalModal from "@/Components/RebuttalModal";
import FlagModal from "@/Components/FlagModal";
import { Head, Link } from "@inertiajs/react";
import { useState } from "react";

interface Target {
    id: number;
    name: string;
    sns_account: string;
    sns_platform: string;
    area: string | null;
    instrument: string | null;
    report_count: number;
}

interface User {
    id: number;
    name: string;
}

interface Rebuttal {
    id: number;
    body: string;
    user: User;
    created_at: string;
}

interface Report {
    id: number;
    user_id: number;
    user: User;
    cancelled_on: string;
    notice_hours: number | null;
    detail: string;
    is_anonymous: boolean;
    rebuttal: Rebuttal | null;
    created_at: string;
}

interface Paginator {
    data: Report[];
    links: any[];
    total: number;
}

/** 対象者詳細画面の Props */
interface Props {
    target: Target;
    reports: Paginator;
    flaggedReportIds: number[];
    myUserId: number;
}

/**
 * 対象者詳細 + 報告一覧ページ。
 */
export default function TargetShow({
    target,
    reports,
    flaggedReportIds,
    myUserId,
}: Props) {
    const [rebuttalReportId, setRebuttalReportId] = useState<number | null>(
        null,
    );
    const [flagReportId, setFlagReportId] = useState<number | null>(null);

    return (
        <AuthenticatedLayout
            header={
                <div>
                    <nav className="mb-1 flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                        <Link
                            href={route("home")}
                            className="transition-colors hover:text-primary"
                        >
                            ホーム
                        </Link>
                        <span>›</span>
                        <span className="text-primary">{target.name}</span>
                    </nav>
                    <h2 className="text-xl font-black tracking-tighter text-primary">
                        {target.name}
                    </h2>
                    <p className="mt-0.5 text-xs text-on-surface-variant">
                        {target.sns_account} · {target.sns_platform}
                        {target.area && ` · ${target.area}`}
                        {target.instrument && ` · ${target.instrument}`}
                    </p>
                </div>
            }
        >
            <Head title={target.name} />
            <FlashMessage />

            <div className="py-8">
                <div className="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                    {/* 累計件数バナー */}
                    <section className="mb-6 flex items-center justify-between rounded-xl bg-surface-container-low p-6">
                        <div>
                            <p className="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                累計ドタキャン件数
                            </p>
                            <div className="mt-1 flex items-end gap-1">
                                <span className="text-4xl font-black tracking-tighter text-primary">
                                    {target.report_count}
                                </span>
                                <span className="mb-1 text-sm font-bold text-on-surface-variant">
                                    件
                                </span>
                            </div>
                        </div>
                        <Link
                            href={route("reports.create", {
                                target_id: target.id,
                            })}
                            className="rounded-md bg-gradient-to-br from-primary to-primary-container px-5 py-2.5 text-xs font-bold uppercase tracking-widest text-white transition-all hover:opacity-90"
                        >
                            報告を投稿する
                        </Link>
                    </section>

                    {/* 報告一覧 */}
                    {reports.data.length === 0 ? (
                        <p className="py-16 text-center text-sm font-bold text-on-surface-variant">
                            公開中の報告はありません。
                        </p>
                    ) : (
                        <div className="space-y-4">
                            {reports.data.map((report) => (
                                <article
                                    key={report.id}
                                    className="rounded-lg bg-surface-container-lowest p-5 shadow-[0_2px_8px_rgba(26,28,30,0.04)] transition-all hover:shadow-[0_4px_16px_rgba(26,28,30,0.06)]"
                                >
                                    <div className="mb-3 flex items-start justify-between">
                                        <div className="space-y-0.5">
                                            <p className="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">
                                                報告日:{" "}
                                                {new Date(
                                                    report.created_at,
                                                ).toLocaleDateString("ja-JP")}
                                            </p>
                                            <p className="text-xs text-on-surface-variant">
                                                <span className="font-bold">
                                                    ドタキャン日時:
                                                </span>{" "}
                                                {new Date(
                                                    report.cancelled_on,
                                                ).toLocaleString("ja-JP", {
                                                    year: "numeric",
                                                    month: "numeric",
                                                    day: "numeric",
                                                    hour: "2-digit",
                                                    minute: "2-digit",
                                                })}
                                            </p>
                                            <p className="text-xs text-on-surface-variant">
                                                <span className="font-bold">
                                                    事前連絡:
                                                </span>{" "}
                                                {report.notice_hours !== null
                                                    ? `${report.notice_hours}時間前に連絡あり`
                                                    : "連絡なし"}
                                            </p>
                                            <p className="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant/60">
                                                投稿者:{" "}
                                                {report.is_anonymous
                                                    ? "匿名"
                                                    : report.user?.name}
                                            </p>
                                        </div>
                                        <div className="flex shrink-0 gap-2">
                                            {!report.rebuttal && (
                                                <button
                                                    onClick={() =>
                                                        setRebuttalReportId(
                                                            report.id,
                                                        )
                                                    }
                                                    className="rounded-sm bg-surface-container-high px-3 py-1.5 text-xs font-bold text-on-surface-variant transition-colors hover:bg-primary hover:text-white"
                                                >
                                                    反論する
                                                </button>
                                            )}
                                            {report.user_id !== myUserId && (
                                                <button
                                                    onClick={() =>
                                                        setFlagReportId(
                                                            report.id,
                                                        )
                                                    }
                                                    disabled={flaggedReportIds.includes(
                                                        report.id,
                                                    )}
                                                    className={`rounded-sm px-3 py-1.5 text-xs font-bold transition-colors ${
                                                        flaggedReportIds.includes(
                                                            report.id,
                                                        )
                                                            ? "bg-surface-container-high text-on-surface-variant/40 cursor-not-allowed"
                                                            : "bg-surface-container-high text-on-surface-variant hover:bg-error-container hover:text-on-error-container"
                                                    }`}
                                                >
                                                    {flaggedReportIds.includes(
                                                        report.id,
                                                    )
                                                        ? "通報済み"
                                                        : "通報する"}
                                                </button>
                                            )}
                                        </div>
                                    </div>

                                    <p className="text-sm leading-relaxed text-on-surface whitespace-pre-wrap">
                                        {report.detail}
                                    </p>

                                    {report.rebuttal && (
                                        <div className="mt-4 rounded-sm bg-surface-container-low border-l-4 border-primary p-4">
                                            <p className="mb-1 text-[10px] font-black uppercase tracking-widest text-on-surface-variant flex items-center gap-2">
                                                <span className="w-1 h-3 bg-primary rounded-full inline-block" />
                                                反論 —{" "}
                                                {report.rebuttal.user?.name}
                                            </p>
                                            <p className="text-sm leading-relaxed text-on-surface whitespace-pre-wrap">
                                                {report.rebuttal.body}
                                            </p>
                                        </div>
                                    )}
                                </article>
                            ))}
                        </div>
                    )}

                    <Pagination links={reports.links} />
                </div>
            </div>

            {rebuttalReportId && (
                <RebuttalModal
                    show={true}
                    reportId={rebuttalReportId}
                    onClose={() => setRebuttalReportId(null)}
                />
            )}
            {flagReportId && (
                <FlagModal
                    show={true}
                    reportId={flagReportId}
                    onClose={() => setFlagReportId(null)}
                />
            )}
        </AuthenticatedLayout>
    );
}
