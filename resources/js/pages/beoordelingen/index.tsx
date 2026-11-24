import { Head } from '@inertiajs/react';
import { AlertCircle, MessageSquareOff } from 'lucide-react';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';

type Beoordeling = {
    id: number;
    patient: string;
    score: number;
    feedback: string | null;
    datum: string | null;
};

type Props = {
    beoordelingen: Beoordeling[];
    gemiddelde: number | null;
    aantal: number;
    fout: string | null;
};

function formatDatum(datum: string | null): string {
    return datum
        ? new Date(datum).toLocaleDateString('nl-NL', {
              day: 'numeric',
              month: 'long',
              year: 'numeric',
          })
        : '';
}

function Sterren({ score }: { score: number }) {
    return (
        <span
            className="whitespace-nowrap text-amber-500"
            aria-label={`${score} van 5 sterren`}
        >
            {'★'.repeat(score)}
            <span className="text-muted-foreground/40">
                {'★'.repeat(5 - score)}
            </span>
        </span>
    );
}

// #1771: overzicht van beoordelingen en feedback voor praktijkmedewerkers.
export default function BeoordelingenIndex({
    beoordelingen,
    gemiddelde,
    aantal,
    fout,
}: Props) {
    const leeg = beoordelingen.length === 0 && !fout;

    return (
        <>
            <Head title="Beoordelingen en feedback" />
            <div className="flex flex-1 flex-col gap-4 p-4">
                <h1 className="text-2xl font-semibold">
                    Beoordelingen en feedback
                </h1>

                {fout && (
                    <Alert variant="destructive">
                        <AlertCircle />
                        <AlertTitle>Er ging iets mis</AlertTitle>
                        <AlertDescription>{fout}</AlertDescription>
                    </Alert>
                )}

                <div className="grid gap-4 md:grid-cols-[1fr_2fr]">
                    <Card className="h-fit">
                        <CardHeader>
                            <CardTitle>Samenvatting</CardTitle>
                        </CardHeader>
                        <CardContent className="grid grid-cols-2 gap-3">
                            <div className="rounded-lg border p-3">
                                <p className="text-2xl font-semibold">
                                    {gemiddelde !== null
                                        ? `★ ${gemiddelde.toLocaleString('nl-NL')}`
                                        : '–'}
                                </p>
                                <p className="text-sm text-muted-foreground">
                                    Gemiddelde score (1 t/m 5)
                                </p>
                            </div>
                            <div className="rounded-lg border p-3">
                                <p className="text-2xl font-semibold">
                                    {aantal}
                                </p>
                                <p className="text-sm text-muted-foreground">
                                    Aantal beoordelingen
                                </p>
                            </div>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>
                                Beoordelingen (nieuwste bovenaan)
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            {leeg && (
                                <div className="flex flex-col items-center gap-2 rounded-lg border border-dashed p-6 text-center text-muted-foreground">
                                    <MessageSquareOff className="size-6" />
                                    <p>
                                        Er zijn nog geen beoordelingen
                                        ontvangen.
                                    </p>
                                </div>
                            )}

                            {beoordelingen.length > 0 && (
                                <>
                                    {/* Laptop: tabel */}
                                    <table className="hidden w-full text-left text-sm md:table">
                                        <thead className="border-b text-muted-foreground">
                                            <tr>
                                                <th className="py-2 pr-3 font-medium">
                                                    Patiënt
                                                </th>
                                                <th className="py-2 pr-3 font-medium">
                                                    Score
                                                </th>
                                                <th className="py-2 pr-3 font-medium">
                                                    Feedback
                                                </th>
                                                <th className="py-2 font-medium">
                                                    Datum
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {beoordelingen.map((b) => (
                                                <tr
                                                    key={b.id}
                                                    className="border-b align-top last:border-0"
                                                >
                                                    <td className="py-2 pr-3">
                                                        {b.patient}
                                                    </td>
                                                    <td className="py-2 pr-3">
                                                        <Sterren
                                                            score={b.score}
                                                        />
                                                    </td>
                                                    <td className="py-2 pr-3">
                                                        {b.feedback ?? (
                                                            <span className="text-muted-foreground">
                                                                Geen feedback
                                                            </span>
                                                        )}
                                                    </td>
                                                    <td className="py-2 whitespace-nowrap">
                                                        {formatDatum(b.datum)}
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>

                                    {/* Mobiel: kaarten */}
                                    <div className="flex flex-col gap-3 md:hidden">
                                        {beoordelingen.map((b) => (
                                            <article
                                                key={b.id}
                                                className="rounded-lg border p-3"
                                            >
                                                <div className="flex items-center justify-between gap-2">
                                                    <b>{b.patient}</b>
                                                    <Sterren score={b.score} />
                                                </div>
                                                <p className="mt-2 text-sm">
                                                    {b.feedback ?? (
                                                        <span className="text-muted-foreground">
                                                            Geen feedback
                                                        </span>
                                                    )}
                                                </p>
                                                <p className="mt-2 text-sm text-muted-foreground">
                                                    {formatDatum(b.datum)}
                                                </p>
                                            </article>
                                        ))}
                                    </div>
                                </>
                            )}
                        </CardContent>
                    </Card>
                </div>
            </div>
        </>
    );
}

BeoordelingenIndex.layout = {
    breadcrumbs: [{ title: 'Beoordelingen', href: '/beoordelingen' }],
};
