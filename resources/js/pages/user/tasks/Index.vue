<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, type PaginatedData, type Task } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Eye } from 'lucide-vue-next';

interface Props {
    tasks: PaginatedData<Task>;
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/tms/dashboard',
    },
    {
        title: 'My Tasks',
        href: '/tms/user/tasks',
    },
];

const getStatusBadgeVariant = (status: string) => {
    switch (status) {
        case 'completed':
            return 'default';
        case 'in_progress':
            return 'secondary';
        case 'cancelled':
            return 'destructive';
        default:
            return 'outline';
    }
};

const getPriorityBadgeVariant = (priority: string) => {
    switch (priority) {
        case 'high':
            return 'destructive';
        case 'medium':
            return 'secondary';
        default:
            return 'outline';
    }
};

const formatStatus = (status: string) => {
    return status.replace('_', ' ').replace(/\b\w/g, (l) => l.toUpperCase());
};
</script>

<template>
    <Head title="My Tasks" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 p-4">
            <Card>
                <CardHeader>
                    <div>
                        <CardTitle>My Tasks</CardTitle>
                        <CardDescription>
                            View and update the status of tasks assigned to you
                        </CardDescription>
                    </div>
                </CardHeader>
                <CardContent>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-border">
                                    <th class="px-4 py-3 text-left font-medium">Title</th>
                                    <th class="px-4 py-3 text-left font-medium">Status</th>
                                    <th class="px-4 py-3 text-left font-medium">Priority</th>
                                    <th class="px-4 py-3 text-left font-medium">Due Date</th>
                                    <th class="px-4 py-3 text-left font-medium">Assigned By</th>
                                    <th class="px-4 py-3 text-right font-medium">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="task in props.tasks.data"
                                    :key="task.id"
                                    class="border-b border-border hover:bg-muted/50"
                                >
                                    <td class="px-4 py-3 font-medium">{{ task.title }}</td>
                                    <td class="px-4 py-3">
                                        <Badge :variant="getStatusBadgeVariant(task.status)">
                                            {{ formatStatus(task.status) }}
                                        </Badge>
                                    </td>
                                    <td class="px-4 py-3">
                                        <Badge :variant="getPriorityBadgeVariant(task.priority)">
                                            {{ task.priority }}
                                        </Badge>
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ task.due_date ? new Date(task.due_date).toLocaleDateString() : '-' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ task.creator?.name || 'Unknown' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex justify-end gap-2">
                                            <Link :href="`/tms/user/tasks/${task.id}`">
                                                <Button variant="ghost" size="icon" title="View & Update Status">
                                                    <Eye class="h-4 w-4" />
                                                </Button>
                                            </Link>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="props.tasks.data.length === 0">
                                    <td colspan="6" class="px-4 py-8 text-center text-muted-foreground">
                                        No tasks assigned to you yet.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div
                        v-if="props.tasks.data.length > 0"
                        class="mt-4 flex items-center justify-between border-t pt-4"
                    >
                        <div class="text-sm text-muted-foreground">
                            Showing {{ props.tasks.from || 1 }} to {{ props.tasks.to || props.tasks.data.length }} of
                            {{ props.tasks.total || props.tasks.data.length }} tasks
                        </div>
                        <div v-if="props.tasks.last_page > 1" class="flex gap-1">
                            <Link
                                v-for="link in props.tasks.links"
                                :key="link.label"
                                :href="link.url || ''"
                                :class="[
                                    'px-3 py-1 rounded-md text-sm border',
                                    link.active
                                        ? 'bg-primary text-primary-foreground border-primary'
                                        : 'hover:bg-muted border-border',
                                    !link.url && 'opacity-50 cursor-not-allowed pointer-events-none',
                                ]"
                                v-html="link.label"
                            />
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
