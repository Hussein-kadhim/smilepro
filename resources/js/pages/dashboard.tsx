import { Head } from '@inertiajs/react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { dashboard } from '@/routes';

type Overview = { afspraken: number; behandelingen: number; omzet: number };

export default function Dashboard({ overzicht, afsprakenUrl }: { overzicht: Overview | null; afsprakenUrl: string }) {
    const metrics = overzicht && [
        { label: 'Afspraken', value: overzicht.afspraken },
        { label: 'Afgeronde behandelingen', value: overzicht.behandelingen },
        { label: 'Omzet uit betaalde facturen', value: new Intl.NumberFormat('nl-NL', { style: 'currency', currency: 'EUR' }).format(overzicht.omzet) },
    ];
    return (
        <>
            <Head title="Dashboard" />
            <div className="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
                <div className="flex flex-wrap gap-4">
                    <a href="/" className="text-sm underline">Naar de homepage</a>
                    <a href={afsprakenUrl} className="text-sm underline">Mijn afspraken</a>
                </div>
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
                    <Card>
                        <CardHeader><CardTitle>Mijn SmilePro-portaal</CardTitle></CardHeader>
                        <CardContent>
                            <p role="status">Er zijn geen praktijkcijfers beschikbaar voor dit account.</p>
                            <p className="mt-2 text-muted-foreground">Je kunt je eigen afspraken en hun status bekijken via Mijn afspraken.</p>
                        </CardContent>
                    </Card>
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
