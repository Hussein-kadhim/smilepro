import { Head, Link, router } from '@inertiajs/react';
import { AlertCircle, BellOff } from 'lucide-react';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';

type Melding = {
    id: number;
    titel: string;
    bericht: string;
    type: string;
    is_gelezen: boolean;
    datum: string | null;
};

type Props = {
    meldingen: Melding[];
    types: string[];
    actiefType: string | null;
    fout: string | null;
};

function formatDatum(datum: string | null): string {
    if (!datum) {
        return '';
    }

    return new Date(datum).toLocaleDateString('nl-NL', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
}

// #1762: overzicht van meldingen, behandeladvies en tips voor de patiënt.
export default function MeldingenIndex({
    meldingen,
    types,
    actiefType,
    fout,
}: Props) {
    const filters = [
        { label: 'Alles', type: null as string | null },
        ...types.map((type) => ({ label: type, type })),
    ];
    const aantalOngelezen = meldingen.filter(
        (melding) => !melding.is_gelezen,
    ).length;

    return (
        <>
            <Head title="Meldingen en tips" />
            <div className="flex flex-1 flex-col gap-4 p-4">
                <h1 className="text-2xl font-semibold">Meldingen en tips</h1>

                {fout && (
                    <Alert variant="destructive">
                        <AlertCircle />
                        <AlertTitle>Let op</AlertTitle>
                        <AlertDescription>{fout}</AlertDescription>
                    </Alert>
                )}

                <div className="grid gap-4 md:grid-cols-[1fr_1.6fr]">
                    <Card className="h-fit">
                        <CardHeader>
                            <CardTitle>Filter op type</CardTitle>
                        </CardHeader>
                        <CardContent className="flex flex-col gap-3">
                            <div className="flex flex-wrap gap-2">
                                {filters.map((filter) => (
                                    <Button
                                        key={filter.label}
                                        size="sm"
                                        variant={
                                            actiefType === filter.type
                                                ? 'default'
                                                : 'outline'
                                        }
                                        asChild
                                    >
                                        <Link
                                            href="/meldingen"
                                            data={
                                                filter.type
                                                    ? { type: filter.type }
                                                    : {}
                                            }
                                            preserveScroll
                                        >
                                            {filter.label}
                                        </Link>
                                    </Button>
                                ))}
                            </div>
                            <p className="text-sm text-muted-foreground">
                                <span className="mr-1 inline-block size-2 rounded-full bg-sky-500" />{' '}
                                = ongelezen bericht ({aantalOngelezen})
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Berichten (nieuwste bovenaan)</CardTitle>
                        </CardHeader>
                        <CardContent className="flex flex-col gap-3">
                            {meldingen.length === 0 && !fout && (
                                <div className="flex flex-col items-center gap-2 rounded-lg border border-dashed p-6 text-center text-muted-foreground">
                                    <BellOff className="size-6" />
                                    <p>
                                        Er zijn op dit moment geen meldingen of
                                        tips voor u.
                                    </p>
                                </div>
                            )}

                            {meldingen.map((melding) => (
                                <article
                                    key={melding.id}
                                    className="rounded-lg border p-4"
                                    data-testid="melding"
                                >
                                    <div className="flex flex-wrap items-start justify-between gap-2">
                                        <h2 className="flex items-center gap-2 font-medium">
                                            {!melding.is_gelezen && (
                                                <span
                                                    className="inline-block size-2 rounded-full bg-sky-500"
                                                    aria-label="Ongelezen"
                                                />
                                            )}
                                            {melding.titel}
                                        </h2>
                                        <Badge variant="secondary">
                                            {melding.type}
                                        </Badge>
                                    </div>
                                    <p className="mt-2 text-sm">
                                        {melding.bericht}
                                    </p>
                                    <div className="mt-3 flex flex-wrap items-center justify-between gap-2 text-sm text-muted-foreground">
                                        <span>
                                            {formatDatum(melding.datum)}
                                        </span>
                                        {!melding.is_gelezen && (
                                            <Button
                                                size="sm"
                                                variant="ghost"
                                                onClick={() =>
                                                    router.post(
                                                        `/meldingen/${melding.id}/gelezen`,
                                                        {},
                                                        {
                                                            preserveScroll: true,
                                                        },
                                                    )
                                                }
                                            >
                                                Markeer als gelezen
                                            </Button>
                                        )}
                                    </div>
                                </article>
                            ))}
                        </CardContent>
                    </Card>
                </div>
            </div>
        </>
    );
}

MeldingenIndex.layout = {
    breadcrumbs: [{ title: 'Meldingen en tips', href: '/meldingen' }],
};
