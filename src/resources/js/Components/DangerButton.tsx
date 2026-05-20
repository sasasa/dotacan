import { ButtonHTMLAttributes } from "react";

export default function DangerButton({
    className = "",
    disabled,
    children,
    ...props
}: ButtonHTMLAttributes<HTMLButtonElement>) {
    return (
        <button
            {...props}
            className={
                `inline-flex items-center rounded-md border-0 bg-error-container px-5 py-2.5 text-xs font-bold uppercase tracking-widest text-on-error-container transition-all duration-150 hover:bg-error-zen hover:text-white focus:outline-none focus:ring-2 focus:ring-error-zen/40 focus:ring-offset-2 active:opacity-80 ${
                    disabled && "opacity-25"
                } ` + className
            }
            disabled={disabled}
        >
            {children}
        </button>
    );
}
