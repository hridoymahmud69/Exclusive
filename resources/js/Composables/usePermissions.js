import { usePage } from '@inertiajs/vue3';

/** For showing or hiding controls only. The server enforces every permission itself. */
export function usePermissions() {
    const page = usePage();

    return { can: (permission) => page.props.auth.permissions.includes(permission) };
}
