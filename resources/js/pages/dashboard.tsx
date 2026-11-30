import { Head, Link } from '@inertiajs/react';
import { ArrowRight, ArrowUpRight, CalendarDays, CircleCheck, Settings2, Wallet } from 'lucide-react';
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
            <main className="mx-auto w-full max-w-7xl space-y-8 p-4 pb-24 md:p-8 md:pb-24">
                <header className="relative isolate flex flex-wrap items-end justify-between gap-6 overflow-hidden rounded-2xl bg-[#002941] px-6 py-8 text-white md:px-10 md:py-10">
                    <div aria-hidden="true" className="pointer-events-none absolute -top-24 right-0 -z-10 size-80 rounded-full border-[36px] border-[#bdf0fd]/10" />
                    <div className="min-w-0 space-y-2.5">
                        <p className="text-sm font-medium tracking-wide text-[#bdf0fd]">{praktijkmanager ? 'Praktijkoverzicht' : 'Mijn SmilePro'}</p>
                        <h1 className="text-3xl font-semibold tracking-tight [overflow-wrap:anywhere] sm:text-4xl">{naam ? `Welkom, ${naam}` : 'Welkom bij SmilePro'}</h1>
                    </div>
                    <div className="flex flex-wrap gap-2">
                        <Button asChild variant="outline" className="border-[#bdf0fd]/40 bg-[#bdf0fd]/15 text-[#bdf0fd] hover:bg-[#bdf0fd] hover:text-[#002941]">
                            <a href="/agenda">Agendaoverzicht</a>
                        </Button>
                        <Button asChild variant="outline" className="border-[#bdf0fd]/40 bg-[#bdf0fd]/15 text-[#bdf0fd] hover:bg-[#bdf0fd] hover:text-[#002941]">
                            <a href="/dossier">Dossieroverzicht</a>
                        </Button>
                        <Button asChild variant="outline" className="border-white/30 bg-white/10 text-white hover:bg-white hover:text-[#002941]">
                            <a href="/">Homepage <ArrowUpRight aria-hidden="true" /></a>
                        </Button>
                    </div>
                </header>
                {metrics ? (
                    <section aria-label="Praktijkcijfers" className="grid gap-4 md:grid-cols-3">
                        {metrics.map(({ label, value, icon: Icon }) => (
                            <Card key={label} className="gap-0 rounded-2xl">
                                <CardContent className="flex items-start justify-between gap-4">
                                    <div className="space-y-2">
                                        <p className="text-sm font-medium text-muted-foreground">{label}</p>
                                        <p className="text-3xl font-semibold tracking-tight tabular-nums">{value}</p>
                                    </div>
                                    <span className="shrink-0 rounded-xl bg-[#bdf0fd]/55 p-3 text-[#002941] dark:bg-[#bdf0fd]/15 dark:text-[#bdf0fd]">
                                        <Icon className="size-5" aria-hidden="true" />
                                    </span>
                                </CardContent>
                            </Card>
                        ))}
                    </section>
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
                    <div className="grid gap-4 lg:grid-cols-3">
                        <Card className="gap-5 rounded-2xl lg:col-span-2">
                            <CardHeader className="flex-row flex-wrap items-center justify-between gap-3">
                                <CardTitle className="text-lg">Mijn afspraken</CardTitle>
                                <Button asChild variant="ghost" size="sm" className="-mr-2">
                                    <Link href={afsprakenUrl}>Bekijk alle afspraken <ArrowRight aria-hidden="true" /></Link>
                                </Button>
                            </CardHeader>
                            <CardContent className="space-y-4">
                                {recenteAfspraken.length ? (
                                    <AppointmentList appointments={recenteAfspraken} />
                                ) : <p role="status" className="text-muted-foreground">Er staan nog geen afspraken bij dit account.</p>}
                            </CardContent>
                        </Card>
                        {profielUrl && (
                            <Card className="gap-4 rounded-2xl">
                                <CardHeader className="flex-row items-center justify-between gap-3">
                                    <CardTitle className="text-lg">Mijn profiel</CardTitle>
                                    <Settings2 className="size-5 text-muted-foreground" aria-hidden="true" />
                                </CardHeader>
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
