import { HTMLAttributes } from "react";

export default function InputError({
    message,
    className = "",
    ...props
}: HTMLAttributes<HTMLParagraphElement> & { message?: string }) {
    return message ? (
        <p
            {...props}
            className={
                "text-xs font-medium text-on-error-container " + className
            }
        >
            {message}
        </p>
    ) : null;
}
