import { Link } from '@inertiajs/react';
import { ArrowDown, ArrowUp } from 'lucide-react';
import type { RouteDefinition } from '@/wayfinder';

/**
 * Up and down buttons for reordering a list that is shown on the website.
 */
export default function MoveButtons({
    route,
    isFirst,
    isLast,
    label,
}: {
    route: RouteDefinition<'post'>;
    isFirst: boolean;
    isLast: boolean;
    label: string;
}) {
    const buttonClass =
        'rounded-md p-1.5 text-muted-foreground hover:bg-accent hover:text-foreground disabled:pointer-events-none disabled:opacity-30';

    return (
        <div className="flex gap-1">
            <Link
                href={route}
                data={{ direction: 'up' }}
                as="button"
                preserveScroll
                disabled={isFirst}
                className={buttonClass}
                aria-label={`Move ${label} up`}
            >
                <ArrowUp className="size-4" />
            </Link>
            <Link
                href={route}
                data={{ direction: 'down' }}
                as="button"
                preserveScroll
                disabled={isLast}
                className={buttonClass}
                aria-label={`Move ${label} down`}
            >
                <ArrowDown className="size-4" />
            </Link>
        </div>
    );
}
