import { CircleAlert } from 'lucide-react';
import type { ReactNode } from 'react';

export default function DatabaseError({ children }: { children: ReactNode }) {
    return (
        <div role="alert" className="flex items-start gap-3 rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-900 dark:border-red-800 dark:bg-red-950/70 dark:text-red-200">
            <CircleAlert className="mt-0.5 size-4 shrink-0" aria-hidden="true" />
            <div>{children}</div>
        </div>
    );
}
