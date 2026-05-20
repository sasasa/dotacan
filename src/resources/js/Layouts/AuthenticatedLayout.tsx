import Dropdown from "@/Components/Dropdown";
import NavLink from "@/Components/NavLink";
import ResponsiveNavLink from "@/Components/ResponsiveNavLink";
import { Link, usePage } from "@inertiajs/react";
import { PropsWithChildren, ReactNode, useState } from "react";

/**
 * 認証済みユーザー用レイアウト。
 *
 * Zen Architect デザインシステム準拠: glass-header 固定ナビ + tonal layering。
 */
export default function Authenticated({
    header,
    children,
}: PropsWithChildren<{ header?: ReactNode }>) {
    const { auth } = usePage().props as any;
    const user = auth.user;

    const [showingNavigationDropdown, setShowingNavigationDropdown] =
        useState(false);

    return (
        <div className="min-h-screen bg-background">
            {/* Fixed glass header — no heavy border, shadow only */}
            <nav className="glass-header fixed top-0 z-50 w-full shadow-sm">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="flex h-14 justify-between">
                        <div className="flex">
                            <div className="flex shrink-0 items-center">
                                <Link href={route("home")}>
                                    <span className="text-lg font-black tracking-tighter text-primary">
                                        ドタキャン共有
                                    </span>
                                </Link>
                            </div>

                            <div className="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                                <NavLink
                                    href={route("home")}
                                    active={route().current("home")}
                                >
                                    ホーム
                                </NavLink>
                                <NavLink
                                    href={route("reports.create")}
                                    active={route().current("reports.create")}
                                >
                                    報告する
                                </NavLink>
                                {user.is_admin && (
                                    <>
                                        <NavLink
                                            href={route("admin.reports.index")}
                                            active={route().current(
                                                "admin.reports.index",
                                            )}
                                        >
                                            報告管理
                                        </NavLink>
                                        <NavLink
                                            href={route("admin.users.index")}
                                            active={route().current(
                                                "admin.users.index",
                                            )}
                                        >
                                            ユーザー管理
                                        </NavLink>
                                    </>
                                )}
                            </div>
                        </div>

                        <div className="hidden sm:ms-6 sm:flex sm:items-center">
                            <div className="relative ms-3">
                                <Dropdown>
                                    <Dropdown.Trigger>
                                        <span className="inline-flex rounded-sm">
                                            <button
                                                type="button"
                                                className="inline-flex items-center rounded-sm bg-transparent px-3 py-2 text-sm font-semibold leading-4 text-on-surface-variant transition-colors hover:text-primary focus:outline-none"
                                            >
                                                {user.name}
                                                <svg
                                                    className="-me-0.5 ms-2 h-4 w-4"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 20 20"
                                                    fill="currentColor"
                                                >
                                                    <path
                                                        fillRule="evenodd"
                                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                        clipRule="evenodd"
                                                    />
                                                </svg>
                                            </button>
                                        </span>
                                    </Dropdown.Trigger>

                                    <Dropdown.Content>
                                        <Dropdown.Link
                                            href={route("profile.edit")}
                                        >
                                            マイページ
                                        </Dropdown.Link>
                                        <Dropdown.Link
                                            href={route("logout")}
                                            method="post"
                                            as="button"
                                        >
                                            ログアウト
                                        </Dropdown.Link>
                                    </Dropdown.Content>
                                </Dropdown>
                            </div>
                        </div>

                        <div className="-me-2 flex items-center sm:hidden">
                            <button
                                onClick={() =>
                                    setShowingNavigationDropdown(
                                        (prev) => !prev,
                                    )
                                }
                                className="inline-flex items-center justify-center rounded-sm p-2 text-on-surface-variant transition-colors hover:bg-surface-container-high hover:text-primary focus:outline-none"
                            >
                                <svg
                                    className="h-6 w-6"
                                    stroke="currentColor"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        className={
                                            !showingNavigationDropdown
                                                ? "inline-flex"
                                                : "hidden"
                                        }
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                        strokeWidth="2"
                                        d="M4 6h16M4 12h16M4 18h16"
                                    />
                                    <path
                                        className={
                                            showingNavigationDropdown
                                                ? "inline-flex"
                                                : "hidden"
                                        }
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                        strokeWidth="2"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                {/* Mobile menu */}
                <div
                    className={
                        (showingNavigationDropdown ? "block" : "hidden") +
                        " sm:hidden"
                    }
                >
                    <div className="space-y-1 pb-3 pt-2">
                        <ResponsiveNavLink
                            href={route("home")}
                            active={route().current("home")}
                        >
                            ホーム
                        </ResponsiveNavLink>
                        <ResponsiveNavLink
                            href={route("reports.create")}
                            active={route().current("reports.create")}
                        >
                            報告する
                        </ResponsiveNavLink>
                    </div>

                    <div className="border-t border-outline-variant/15 pb-1 pt-4">
                        <div className="px-4">
                            <div className="text-sm font-semibold text-on-surface">
                                {user.name}
                            </div>
                            <div className="text-xs text-on-surface-variant">
                                {user.email}
                            </div>
                        </div>
                        <div className="mt-3 space-y-1">
                            <ResponsiveNavLink href={route("profile.edit")}>
                                マイページ
                            </ResponsiveNavLink>
                            <ResponsiveNavLink
                                method="post"
                                href={route("logout")}
                                as="button"
                            >
                                ログアウト
                            </ResponsiveNavLink>
                        </div>
                    </div>
                </div>
            </nav>

            {/* Content — pushed below fixed nav */}
            <div className="pt-14">
                {header && (
                    <div className="bg-surface-container-low">
                        <div className="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
                            {header}
                        </div>
                    </div>
                )}
                <main>{children}</main>
            </div>
        </div>
    );
}
