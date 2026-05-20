import { Link } from "@inertiajs/react";
import { PropsWithChildren } from "react";

/**
 * 未認証ユーザー用レイアウト。
 *
 * Zen Architect: background + surface-container-lowest カード + ambient shadow。
 */
export default function Guest({ children }: PropsWithChildren) {
    return (
        <div className="flex min-h-screen flex-col items-center bg-background pt-6 sm:justify-center sm:pt-0">
            <div>
                <Link href="/">
                    <span className="text-2xl font-black tracking-tighter text-primary">
                        ドタキャン共有
                    </span>
                </Link>
            </div>

            <div className="mt-6 w-full overflow-hidden bg-surface-container-lowest px-6 py-6 shadow-[0_12px_40px_rgba(26,28,30,0.06)] sm:max-w-md sm:rounded-sm">
                {children}
            </div>
        </div>
    );
}
