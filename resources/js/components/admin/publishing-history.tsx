import Heading from '@/components/heading';

export type HistoryEntry = {
    id: number;
    user: string;
    description: string;
    comment: string | null;
    created_at: string;
};

export default function PublishingHistory({
    history,
}: {
    history: HistoryEntry[];
}) {
    return (
        <section className="space-y-4">
            <Heading variant="small" title="History" />
            {history.length === 0 ? (
                <p className="text-sm text-muted-foreground">
                    No status changes yet.
                </p>
            ) : (
                <ol className="space-y-4">
                    {history.map((entry) => (
                        <li key={entry.id} className="text-sm">
                            <div>
                                <span className="font-medium">
                                    {entry.user}
                                </span>{' '}
                                {entry.description}
                                <span className="text-muted-foreground">
                                    {' '}
                                    · {entry.created_at}
                                </span>
                            </div>
                            {entry.comment && (
                                <p className="mt-1 border-l-2 pl-3 whitespace-pre-line text-muted-foreground">
                                    {entry.comment}
                                </p>
                            )}
                        </li>
                    ))}
                </ol>
            )}
        </section>
    );
}
