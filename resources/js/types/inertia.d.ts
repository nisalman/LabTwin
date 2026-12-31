import type { AuthUser, Toast } from '.';

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: { auth: { user: AuthUser | null } };
        flashDataType: { toast?: Toast };
    }
}
