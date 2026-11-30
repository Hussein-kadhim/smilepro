import { Head, Link } from '@inertiajs/react';
import { ArrowUpRight, CalendarDays, CircleCheck, Wallet } from 'lucide-react';
import { AppointmentList } from '@/components/appointment-list';
import type { Appointment } from '@/components/appointment-list';
import DatabaseError from '@/components/database-error';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { dashboard } from '@/routes';

type Overview = { afspraken: number; behandelingen: number; omzet: number };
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
        { label: 'Afspraken', value: overzicht.afspraken, icon: CalendarDays },
        { label: 'Afgeronde behandelingen', value: overzicht.behandelingen, icon: CircleCheck },
        { label: 'Omzet uit betaalde facturen', value: new Intl.NumberFormat('nl-NL', { style: 'currency', currency: 'EUR' }).format(overzicht.omzet), icon: Wallet },
    ];
    return (
        <>
            <Head title="Dashboard" />
            <main className="mx-auto w-full max-w-6xl space-y-6 p-4 md:p-8">
                <header className="flex flex-wrap items-center justify-between gap-4 rounded-xl border bg-muted/40 p-6 md:p-8">
                    <div className="min-w-0">
                        <p className="mb-2 text-sm font-medium text-muted-foreground">{praktijkmanager ? 'Praktijkoverzicht' : 'Mijn SmilePro'}</p>
                        <h1 className="break-words text-3xl font-semibold tracking-tight">{naam ? `Welkom, ${naam}` : 'Welkom bij SmilePro'}</h1>
                    </div>
                    <Button asChild variant="outline">
                        <a href="/">Homepage <ArrowUpRight aria-hidden="true" /></a>
                    </Button>
                </header>
                {metrics ? (
                    <div className="grid gap-4 md:grid-cols-3">
                        {metrics.map(({ label, value, icon: Icon }) => (
                            <Card key={label}>
                                <CardHeader className="flex items-center justify-between gap-3">
                                    <CardTitle className="text-sm font-medium">{label}</CardTitle>
                                    <Icon className="size-4 shrink-0 text-muted-foreground" aria-hidden="true" />
                                </CardHeader>
                                <CardContent className="text-3xl font-semibold tabular-nums">{value}</CardContent>
                            </Card>
                        ))}
                    </div>
                ) : praktijkmanager || gegevensOnbeschikbaar ? (
                    <Card>
                        <CardHeader><CardTitle>{praktijkmanager ? 'Praktijkoverzicht' : 'Mijn SmilePro-portaal'}</CardTitle></CardHeader>
                        <CardContent>
                            {gegevensOnbeschikbaar ? (
                                <DatabaseError>Gegevens zijn momenteel niet beschikbaar.</DatabaseError>
                            ) : <p role="status">Gegevens zijn momenteel niet beschikbaar.</p>}
                        </CardContent>
                    </Card>
                ) : null}
                {!gegevensOnbeschikbaar && (!praktijkmanager || recenteAfspraken.length > 0) && (
                    <div className="grid items-start gap-4 lg:grid-cols-3">
                        <Card className="lg:col-span-2">
                            <CardHeader><CardTitle>Mijn afspraken</CardTitle></CardHeader>
                            <CardContent className="space-y-4">
                                {recenteAfspraken.length ? (
                                    <AppointmentList appointments={recenteAfspraken} />
                                ) : <p role="status" className="text-muted-foreground">Er staan nog geen afspraken bij dit account.</p>}
                                <Button asChild variant="outline"><Link href={afsprakenUrl}>Bekijk alle afspraken</Link></Button>
                            </CardContent>
                        </Card>
                        {profielUrl && (
                            <Card>
                                <CardHeader><CardTitle>Mijn profiel</CardTitle></CardHeader>
                                <CardContent className="space-y-4">
                                    <p className="text-sm text-muted-foreground">Beheer je naam, e-mailadres en wachtwoord.</p>
                                    <Button asChild variant="outline"><Link href={profielUrl}>Accountinstellingen</Link></Button>
                                </CardContent>
                            </Card>
                        )}
                    </div>
                )}
            </main>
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
