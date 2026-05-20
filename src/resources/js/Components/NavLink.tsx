import { InertiaLinkProps, Link } from "@inertiajs/react";

export default function NavLink({
    active = false,
    className = "",
    children,
    ...props
}: InertiaLinkProps & { active: boolean }) {
    return (
        <Link
            {...props}
            className={
                "inline-flex items-center border-b-2 px-1 pt-1 text-sm font-semibold leading-5 tracking-tight transition-colors duration-150 focus:outline-none " +
                (active
                    ? "border-primary text-primary"
                    : "border-transparent text-on-surface-variant hover:border-primary/40 hover:text-primary") +
                className
            }
        >
            {children}
        </Link>
    );
}
