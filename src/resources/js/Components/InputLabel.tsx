import { LabelHTMLAttributes } from "react";

export default function InputLabel({
    value,
    className = "",
    children,
    ...props
}: LabelHTMLAttributes<HTMLLabelElement> & { value?: string }) {
    return (
        <label
            {...props}
            className={
                `block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant ` +
                className
            }
        >
            {value ? value : children}
        </label>
    );
}
