import { Badge } from '@/components/ui/badge';
import { cn } from '@/lib/utils';
import type { PublishingStatus } from '@/types';

const statusClasses: Record<PublishingStatus, string> = {
    draft: 'bg-muted text-muted-foreground',
    in_review:
        'bg-amber-100 text-amber-900 dark:bg-amber-500/20 dark:text-amber-200',
    approved:
        'bg-emerald-100 text-emerald-900 dark:bg-emerald-500/20 dark:text-emerald-200',
    cancelled: 'bg-red-100 text-red-900 dark:bg-red-500/20 dark:text-red-200',
};

export default function PublishingStatusBadge({
    status,
    label,
}: {
    status: PublishingStatus;
    label: string;
}) {
    return (
        <Badge className={cn('border-transparent', statusClasses[status])}>
            {label}
        </Badge>
    );
}
