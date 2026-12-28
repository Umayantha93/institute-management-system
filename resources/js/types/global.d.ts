import type { Auth } from '@/types/auth';

declare module 'react' {
    interface InputHTMLAttributes<T> {
        passwordrules?: string;
    }
}

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            name: string;
            auth: Auth;
            sidebarOpen: boolean;
            workspace: {
                role: string;
                title: string | null;
                tenant: { name: string; city: string | null } | null;
            } | null;
            flash: {
                success?: string | null;
            };
            [key: string]: unknown;
        };
    }
}
