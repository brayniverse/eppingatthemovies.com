import type { AdminSection } from '@/types/admin';
import type { Auth } from '@/types/auth';

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            name: string;
            appUrl: string;
            auth: Auth;
            adminSections: AdminSection[];
            sidebarOpen: boolean;
            [key: string]: unknown;
        };
    }
}
