import { ButtonHTMLAttributes } from "react";

export default function PrimaryButton({
    className = "",
    disabled,
    children,
    ...props
}: ButtonHTMLAttributes<HTMLButtonElement>) {
    return (
        <button
            {...props}
            className={
                `inline-flex items-center rounded-md border-0 bg-gradient-to-br from-primary to-primary-container px-5 py-2.5 text-xs font-bold uppercase tracking-widest text-white transition-all duration-150 hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-primary/40 focus:ring-offset-2 active:opacity-80 ${
                    disabled && "opacity-40"
                } ` + className
            }
            disabled={disabled}
        >
            {children}
        </button>
    );
}
