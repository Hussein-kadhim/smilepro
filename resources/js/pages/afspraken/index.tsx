import { Head } from '@inertiajs/react';
import { AppointmentList } from '@/components/appointment-list';
import type { Appointment } from '@/components/appointment-list';
import DatabaseError from '@/components/database-error';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { index } from '@/routes/afspraken';

export default function Afspraken({ afspraken, databasefout }: { afspraken: Appointment[]; databasefout: boolean }) {
    return (
        <>
            <Head title="Mijn afspraken" />
            <main className="mx-auto w-full max-w-7xl space-y-8 p-4 pb-24 md:p-8 md:pb-24">
                <header className="relative isolate space-y-2.5 overflow-hidden rounded-2xl bg-[#002941] px-6 py-8 text-white md:px-10 md:py-10">
                    <div aria-hidden="true" className="pointer-events-none absolute -top-24 right-0 -z-10 size-80 rounded-full border-[36px] border-[#bdf0fd]/10" />
                    <h1 className="text-3xl font-semibold tracking-tight sm:text-4xl">Mijn afspraken</h1>
                    <p className="text-sm text-[#bdf0fd]">Bekijk je behandelingen, tijden en bevestigingsstatus.</p>
                </header>
                <Card className="gap-5 rounded-2xl">
                    <CardHeader><CardTitle className="text-lg">Afsprakenoverzicht</CardTitle></CardHeader>
                    <CardContent>
                        {databasefout ? (
                            <DatabaseError>Afspraken konden momenteel niet worden opgehaald.</DatabaseError>
                        ) : afspraken.length > 0 ? <AppointmentList appointments={afspraken} /> : (
                            <p role="status" className="text-sm text-muted-foreground">Er zijn geen afspraken beschikbaar.</p>
                        )}
                    </CardContent>
                </Card>
            </main>
        </>
    );
}

Afspraken.layout = {
    breadcrumbs: [{ title: 'Mijn afspraken', href: index() }],
};
