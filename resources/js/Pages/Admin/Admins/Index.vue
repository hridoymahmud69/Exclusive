<script setup>
import { Head, Link, setLayoutProps } from '@inertiajs/vue3';
import { UserPlus } from '@lucide/vue';
import { Badge } from '@/Components/ui/badge';
import { Button } from '@/Components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/Components/ui/table';
import { usePermissions } from '@/Composables/usePermissions';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({ admins: { type: Object, required: true } });

const { can } = usePermissions();

defineOptions({ layout: AdminLayout });
setLayoutProps({ title: 'Administrators' });
</script>

<template>
    <div class="grid gap-6">
        <Head title="Administrators" />
        <div v-if="can('admins.create')" class="flex justify-end">
            <Button as-child>
                <Link :href="route('admin.admins.create')"><UserPlus />Add administrator</Link>
            </Button>
        </div>
        <Table>
            <TableHeader>
                <TableRow>
                    <TableHead>Name</TableHead>
                    <TableHead>Email</TableHead>
                    <TableHead>Role</TableHead>
                    <TableHead>Status</TableHead>
                    <TableHead><span class="sr-only">Actions</span></TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow v-for="admin in admins.data" :key="admin.id">
                    <TableCell>{{ admin.name }}</TableCell>
                    <TableCell>{{ admin.email }}</TableCell>
                    <TableCell>{{ admin.role ?? 'None' }}</TableCell>
                    <TableCell>
                        <Badge :variant="admin.is_active ? 'secondary' : 'outline'">
                            {{ admin.is_active ? 'Active' : 'Disabled' }}
                        </Badge>
                    </TableCell>
                    <TableCell class="text-right">
                        <Button v-if="admin.can_update" as-child variant="outline" size="sm">
                            <Link :href="route('admin.admins.edit', admin.id)" :aria-label="`Edit ${admin.name}`">Edit</Link>
                        </Button>
                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>
        <nav v-if="admins.last_page > 1" aria-label="Pages" class="flex gap-2">
            <Button v-if="admins.prev_page_url" as-child variant="outline">
                <Link :href="admins.prev_page_url">Previous</Link>
            </Button>
            <Button v-if="admins.next_page_url" as-child variant="outline">
                <Link :href="admins.next_page_url">Next</Link>
            </Button>
        </nav>
    </div>
</template>
