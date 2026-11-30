import { CalendarDays } from 'lucide-react';
import { Badge } from '@/components/ui/badge';

export type Appointment = {
    Id: number;
    Datum: string;
    Starttijd: string;
    Eindtijd: string;
    Status: string;
    Naam: string;
};

export function AppointmentList({ appointments }: { appointments: Appointment[] }) {
    return (
        <ul className="divide-y">
            {appointments.map((appointment) => (
                <li key={appointment.Id} className="flex flex-wrap items-center justify-between gap-3 py-4 first:pt-0 last:pb-0">
                    <div className="flex items-center gap-3">
                        <div className="rounded-lg bg-muted p-2.5">
                            <CalendarDays className="size-4" aria-hidden="true" />
                        </div>
                        <div>
                            <p className="font-medium">{appointment.Naam}</p>
                            <p className="text-sm text-muted-foreground">
                                <time dateTime={appointment.Datum}>{appointment.Datum.split('-').reverse().join('-')}</time>
                                {' · '}{appointment.Starttijd.slice(0, 5)}–{appointment.Eindtijd.slice(0, 5)}
                            </p>
                        </div>
                    </div>
                    <Badge variant="secondary" className={['Geaccepteerd', 'Bevestigd'].includes(appointment.Status) ? 'bg-emerald-50 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-200' : undefined}>{appointment.Status}</Badge>
                </li>
            ))}
        </ul>
    );
}
