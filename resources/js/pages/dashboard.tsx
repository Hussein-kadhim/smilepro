import { Head } from '@inertiajs/react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { dashboard } from '@/routes';

type Overview = { afspraken: number; behandelingen: number; omzet: number };

export default function Dashboard({ overzicht }: { overzicht: Overview | null }) {
    const metrics = overzicht && [
        { label: 'Afspraken', value: overzicht.afspraken },
        { label: 'Afgeronde behandelingen', value: overzicht.behandelingen },
        { label: 'Omzet uit betaalde facturen', value: new Intl.NumberFormat('nl-NL', { style: 'currency', currency: 'EUR' }).format(overzicht.omzet) },
    ];
    return (
        <>
            <Head title="Dashboard" />
            <div className="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
                <a href="/" className="w-fit text-sm underline">Naar de homepage</a>
                {metrics ? (
                    <div className="grid gap-4 md:grid-cols-3">
                        {metrics.map(({ label, value }) => (
                            <Card key={label}>
                                <CardHeader><CardTitle>{label}</CardTitle></CardHeader>
                                <CardContent className="text-2xl font-semibold">{value}</CardContent>
                            </Card>
                        ))}
                    </div>
                ) : (
                    <Card><CardContent role="status">Er zijn geen dashboardgegevens beschikbaar.</CardContent></Card>
                )}
            </div>
        </>
    );
}

Dashboard.layout = {
    breadcrumbs: [
        {
            title: 'Dashboard',
            href: dashboard(),
        },
    ],
};
