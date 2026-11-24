import { Head } from '@inertiajs/react';
import { AlertCircle, ShieldQuestion } from 'lucide-react';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';

type Gegeven = { naam: string; doel: string };
type Recht = { naam: string; uitleg: string };
type Toestemming = {
    gegevensverwerking: boolean;
    communicatie: boolean;
    datum_akkoord: string;
};

type Props = {
    gegevens: Gegeven[];
    rechten: Recht[];
    toestemming: Toestemming | null;
    fout: string | null;
};

function JaNee({ waarde }: { waarde: boolean }) {
    return (
        <Badge variant={waarde ? 'default' : 'outline'}>
            {waarde ? 'Ja' : 'Nee'}
        </Badge>
    );
}

// #1809: overzicht van de AVG-privacyregels, de rechten en de toestemming van de patiënt.
export default function PrivacyIndex({
    gegevens,
    rechten,
    toestemming,
    fout,
}: Props) {
    return (
        <>
            <Head title="Privacy en rechten" />
            <div className="flex flex-1 flex-col gap-4 p-4">
                <h1 className="text-2xl font-semibold">Privacy en rechten</h1>

                {fout && (
                    <Alert variant="destructive">
                        <AlertCircle />
                        <AlertTitle>Let op</AlertTitle>
                        <AlertDescription>{fout}</AlertDescription>
                    </Alert>
                )}

                <div className="grid gap-4 lg:grid-cols-3">
                    <Card>
                        <CardHeader>
                            <CardTitle>Welke gegevens wij verwerken</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <ul className="flex flex-col gap-3">
                                {gegevens.map((gegeven) => (
                                    <li
                                        key={gegeven.naam}
                                        className="rounded-lg border p-3"
                                    >
                                        <b>{gegeven.naam}</b>
                                        <p className="mt-1 text-sm text-muted-foreground">
                                            {gegeven.doel}
                                        </p>
                                    </li>
                                ))}
                            </ul>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Mijn rechten (AVG)</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <ul className="flex flex-col gap-3">
                                {rechten.map((recht) => (
                                    <li
                                        key={recht.naam}
                                        className="rounded-lg border p-3"
                                    >
                                        <b>{recht.naam}</b>
                                        <p className="mt-1 text-sm text-muted-foreground">
                                            {recht.uitleg}
                                        </p>
                                    </li>
                                ))}
                            </ul>
                            <p className="mt-3 text-sm text-muted-foreground">
                                Wilt u een recht gebruiken? Neem dan contact op
                                met de praktijk.
                            </p>
                        </CardContent>
                    </Card>

                    <Card className="h-fit">
                        <CardHeader>
                            <CardTitle>Mijn toestemming</CardTitle>
                        </CardHeader>
                        <CardContent className="flex flex-col gap-3">
                            {toestemming ? (
                                <>
                                    <div className="flex items-center justify-between rounded-lg border p-3">
                                        <b>Gegevensverwerking</b>
                                        <JaNee
                                            waarde={
                                                toestemming.gegevensverwerking
                                            }
                                        />
                                    </div>
                                    <div className="flex items-center justify-between rounded-lg border p-3">
                                        <b>Communicatie</b>
                                        <JaNee
                                            waarde={toestemming.communicatie}
                                        />
                                    </div>
                                    <p className="text-sm text-muted-foreground">
                                        Datum akkoord:{' '}
                                        {new Date(
                                            toestemming.datum_akkoord,
                                        ).toLocaleDateString('nl-NL')}
                                    </p>
                                </>
                            ) : (
                                !fout && (
                                    <div className="flex flex-col items-center gap-2 rounded-lg border border-dashed p-6 text-center text-muted-foreground">
                                        <ShieldQuestion className="size-6" />
                                        <p>
                                            U heeft nog geen toestemming
                                            vastgelegd.
                                        </p>
                                    </div>
                                )
                            )}
                        </CardContent>
                    </Card>
                </div>
            </div>
        </>
    );
}

PrivacyIndex.layout = {
    breadcrumbs: [{ title: 'Privacy en rechten', href: '/privacy' }],
};
