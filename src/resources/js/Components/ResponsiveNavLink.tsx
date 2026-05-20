import { InertiaLinkProps, Link } from "@inertiajs/react";

export default function ResponsiveNavLink({
    active = false,
    className = "",
    children,
    ...props
}: InertiaLinkProps & { active?: boolean }) {
    return (
        <Link
            {...props}
            className={`flex w-full items-start border-l-4 py-2 pe-4 ps-3 ${
                active
                    ? "border-primary bg-primary/5 text-primary"
                    : "border-transparent text-on-surface-variant hover:border-primary/40 hover:bg-surface-container-low hover:text-primary"
            } text-base font-semibold transition-colors duration-150 focus:outline-none ${className}`}
        >
            {children}
        </Link>
    );
}
