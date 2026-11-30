import { Head } from '@inertiajs/react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { dashboard } from '@/routes';

type Overview = { afspraken: number; behandelingen: number; omzet: number };
type Appointment = { Id: number; Datum: string; Starttijd: string; Eindtijd: string; Status: string; Naam: string };
type Props = {
    overzicht: Overview | null;
    recenteAfspraken: Appointment[];
    praktijkmanager: boolean;
    gegevensOnbeschikbaar: boolean;
    naam: string | null;
    afsprakenUrl: string;
    profielUrl: string | null;
};

export default function Dashboard({
    overzicht, recenteAfspraken, praktijkmanager, gegevensOnbeschikbaar, naam, afsprakenUrl, profielUrl,
}: Props) {
    const metrics = overzicht && [
        { label: 'Afspraken', value: overzicht.afspraken },
        { label: 'Afgeronde behandelingen', value: overzicht.behandelingen },
        { label: 'Omzet uit betaalde facturen', value: new Intl.NumberFormat('nl-NL', { style: 'currency', currency: 'EUR' }).format(overzicht.omzet) },
    ];
    return (
        <>
            <Head title="Dashboard" />
            <div className="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
                <header className="space-y-2">
                    <h1 className="text-2xl font-semibold">{naam ? `Welkom, ${naam}` : 'Welkom bij SmilePro'}</h1>
                    <a href="/" className="text-sm underline">Naar de homepage</a>
                </header>
                {metrics ? (
                    <div className="grid gap-4 md:grid-cols-3">
                        {metrics.map(({ label, value }) => (
                            <Card key={label}>
                                <CardHeader><CardTitle>{label}</CardTitle></CardHeader>
                                <CardContent className="text-2xl font-semibold">{value}</CardContent>
                            </Card>
                        ))}
                    </div>
                ) : praktijkmanager || gegevensOnbeschikbaar ? (
                    <Card>
                        <CardHeader><CardTitle>{praktijkmanager ? 'Praktijkoverzicht' : 'Mijn SmilePro-portaal'}</CardTitle></CardHeader>
                        <CardContent role="status">Gegevens zijn momenteel niet beschikbaar.</CardContent>
                    </Card>
                ) : (
                    <div className="grid items-start gap-4 lg:grid-cols-3">
                        <Card className="lg:col-span-2">
                            <CardHeader><CardTitle>Mijn afspraken</CardTitle></CardHeader>
                            <CardContent className="space-y-4">
                                {recenteAfspraken.length ? (
                                    <ul className="divide-y">
                                        {recenteAfspraken.map((afspraak) => (
                                            <li key={afspraak.Id} className="flex flex-wrap items-center justify-between gap-2 py-3">
                                                <div>
                                                    <p className="font-medium">{afspraak.Naam}</p>
                                                    <p className="text-sm text-muted-foreground">
                                                        {afspraak.Datum.split('-').reverse().join('-')} · {afspraak.Starttijd.slice(0, 5)}–{afspraak.Eindtijd.slice(0, 5)}
                                                    </p>
                                                </div>
                                                <span className="rounded-full bg-muted px-3 py-1 text-sm">{afspraak.Status}</span>
                                            </li>
                                        ))}
                                    </ul>
                                ) : <p role="status" className="text-muted-foreground">Er staan nog geen afspraken bij dit account.</p>}
                                <a href={afsprakenUrl} className="text-sm font-medium underline">Bekijk alle afspraken</a>
                            </CardContent>
                        </Card>
                        {profielUrl && (
                            <Card>
                                <CardHeader><CardTitle>Mijn profiel</CardTitle></CardHeader>
                                <CardContent className="space-y-4">
                                    <p className="text-sm text-muted-foreground">Beheer je naam, e-mailadres en wachtwoord.</p>
                                    <a href={profielUrl} className="text-sm font-medium underline">Accountinstellingen</a>
                                </CardContent>
                            </Card>
                        )}
                    </div>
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
