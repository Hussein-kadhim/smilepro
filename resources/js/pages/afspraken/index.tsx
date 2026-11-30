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
            <main className="mx-auto w-full max-w-5xl space-y-6 p-4 md:p-8">
                <header>
                    <h1 className="text-3xl font-semibold tracking-tight">Mijn afspraken</h1>
                    <p className="mt-1 text-sm text-muted-foreground">Bekijk je behandelingen, tijden en bevestigingsstatus.</p>
                </header>
                <Card>
                    <CardHeader><CardTitle>Afsprakenoverzicht</CardTitle></CardHeader>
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
