import AppLayoutTemplate from '@/layouts/app/app-sidebar-layout';
import type { BreadcrumbItem } from '@/types';

export default function AppLayout({
    breadcrumbs = [],
    children,
}: {
    breadcrumbs?: BreadcrumbItem[];
    children: React.ReactNode;
}) {
    const confirmation = usePage<{ registrationConfirmation?: string }>().props
        .registrationConfirmation;

    return (
        <AppLayoutTemplate breadcrumbs={breadcrumbs}>
            {confirmation && <p role="status" className="mx-4 mt-4">{confirmation}</p>}
            {children}
        </AppLayoutTemplate>
    );
}
import { usePage } from '@inertiajs/react';
