import { Head, Link } from '@inertiajs/react';
import MoveButtons from '@/components/admin/move-buttons';
import Heading from '@/components/heading';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { create, edit, index, move } from '@/routes/admin/sponsors';

type SponsorRow = {
    id: number;
    name: string;
    category: string | null;
    logo_url: string | null;
    is_visible: boolean;
};

export default function SponsorsIndex({
    sponsors,
}: {
    sponsors: SponsorRow[];
}) {
    return (
        <>
            <Head title="Sponsors" />
            <div className="space-y-6 p-4">
                <div className="flex flex-wrap items-start justify-between gap-4">
                    <Heading
                        title="Sponsors"
                        description="Shown on the homepage in this order"
                    />
                    <Button asChild>
                        <Link href={create()}>Add sponsor</Link>
                    </Button>
                </div>

                <div className="overflow-x-auto rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <table className="w-full text-left text-sm">
                        <tbody>
                            {sponsors.map((sponsor, position) => (
                                <tr
                                    key={sponsor.id}
                                    className="border-b last:border-0"
                                >
                                    <td className="w-20 px-4 py-3">
                                        <MoveButtons
                                            route={move(sponsor.id)}
                                            isFirst={position === 0}
                                            isLast={
                                                position === sponsors.length - 1
                                            }
                                            label={sponsor.name}
                                        />
                                    </td>
                                    <td className="w-24 px-4 py-3">
                                        {sponsor.logo_url ? (
                                            <img
                                                src={sponsor.logo_url}
                                                alt=""
                                                className="h-10 w-20 object-contain"
                                            />
                                        ) : (
                                            <span className="text-muted-foreground">
                                                No logo
                                            </span>
                                        )}
                                    </td>
                                    <td className="px-4 py-3">
                                        <div className="font-medium">
                                            {sponsor.name}
                                        </div>
                                        {sponsor.category && (
                                            <div className="text-muted-foreground">
                                                {sponsor.category}
                                            </div>
                                        )}
                                    </td>
                                    <td className="px-4 py-3">
                                        {!sponsor.is_visible && (
                                            <Badge variant="secondary">
                                                Hidden
                                            </Badge>
                                        )}
                                    </td>
                                    <td className="px-4 py-3 text-right">
                                        <Link
                                            href={edit(sponsor.id)}
                                            className="underline underline-offset-4"
                                        >
                                            Edit
                                        </Link>
                                    </td>
                                </tr>
                            ))}
                            {sponsors.length === 0 && (
                                <tr>
                                    <td
                                        colSpan={5}
                                        className="px-4 py-6 text-center text-muted-foreground"
                                    >
                                        No sponsors yet.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </>
    );
}

SponsorsIndex.layout = {
    breadcrumbs: [{ title: 'Sponsors', href: index() }],
};
