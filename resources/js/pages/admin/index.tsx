import { Head, Link } from '@inertiajs/react';
import Heading from '@/components/heading';
import { index } from '@/routes/admin';
import type { AdminSection } from '@/types';

export default function AdminIndex({ sections }: { sections: AdminSection[] }) {
    return (
        <>
            <Head title="Admin" />
            <div className="p-4">
                <Heading
                    title="Admin"
                    description="Manage the cinema's programme and people"
                />
                <div className="grid gap-4 md:grid-cols-3">
                    {sections.map((section) => (
                        <Link
                            key={section.key}
                            href={section.href}
                            className="rounded-xl border border-sidebar-border/70 p-6 font-medium transition-colors hover:bg-accent dark:border-sidebar-border"
                        >
                            {section.title}
                        </Link>
                    ))}
                </div>
            </div>
        </>
    );
}

AdminIndex.layout = {
    breadcrumbs: [{ title: 'Admin', href: index() }],
};
