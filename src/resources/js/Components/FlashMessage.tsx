import { usePage } from "@inertiajs/react";
import { useEffect, useState } from "react";

export default function FlashMessage() {
    const { flash } = usePage().props as any;
    const [visible, setVisible] = useState(true);

    useEffect(() => {
        setVisible(true);
        const timer = setTimeout(() => setVisible(false), 4000);
        return () => clearTimeout(timer);
    }, [flash]);

    if (!flash || !visible) return null;

    const success = (flash as any).success;
    const error = (flash as any).error;

    if (!success && !error) return null;

    return (
        <div
            className={`fixed top-4 right-4 z-50 rounded-sm px-4 py-3 shadow-[0_12px_40px_rgba(26,28,30,0.06)] ${success ? "bg-surface-container-lowest text-primary border-l-4 border-primary" : "bg-error-container text-on-error-container border-l-4 border-error-zen"}`}
        >
            {success || error}
        </div>
    );
}
