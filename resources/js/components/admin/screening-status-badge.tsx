import { Badge } from '@/components/ui/badge';
import { cn } from '@/lib/utils';
import type { ScreeningStatus } from '@/types';

const statusClasses: Record<ScreeningStatus, string> = {
    draft: 'bg-muted text-muted-foreground',
    in_review:
        'bg-amber-100 text-amber-900 dark:bg-amber-500/20 dark:text-amber-200',
    approved:
        'bg-emerald-100 text-emerald-900 dark:bg-emerald-500/20 dark:text-emerald-200',
    cancelled: 'bg-red-100 text-red-900 dark:bg-red-500/20 dark:text-red-200',
};

export default function ScreeningStatusBadge({
    status,
    label,
}: {
    status: ScreeningStatus;
    label: string;
}) {
    return (
        <Badge className={cn('border-transparent', statusClasses[status])}>
            {label}
        </Badge>
    );
}
