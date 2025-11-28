<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import type { Task } from '@/types';

defineProps<{
    tasks: Task[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/tms/dashboard' },
    { title: 'My Tasks', href: '/tms/user/tasks' },
];

const getStatusBadge = (status: string) => {
    switch (status) {
        case 'pending':
            return 'secondary';
        case 'in_progress':
            return 'default';
        case 'completed':
            return 'outline';
        case 'cancelled':
            return 'destructive';
        default:
            return 'secondary';
    }
};

const getPriorityBadge = (priority: string) => {
    switch (priority) {
        case 'low':
            return 'secondary';
        case 'medium':
            return 'default';
        case 'high':
            return 'destructive';
        default:
            return 'secondary';
    }
};

const formatDate = (date: string | null) => {
    if (!date) return 'No due date';
    return new Date(date).toLocaleDateString();
};
</script>

<template>
    <Head title="My Tasks" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
            <Card>
                <CardHeader>
                    <CardTitle>My Tasks</CardTitle>
                    <CardDescription>View all tasks assigned to you</CardDescription>
                </CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>Title</TableHead>
                                <TableHead>Status</TableHead>
                                <TableHead>Priority</TableHead>
                                <TableHead>Due Date</TableHead>
                                <TableHead>Assigned By</TableHead>
                                <TableHead class="text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="task in tasks" :key="task.id">
                                <TableCell class="font-medium">{{ task.title }}</TableCell>
                                <TableCell>
                                    <Badge :variant="getStatusBadge(task.status)">
                                        {{ task.status.replace('_', ' ') }}
                                    </Badge>
                                </TableCell>
                                <TableCell>
                                    <Badge :variant="getPriorityBadge(task.priority)">
                                        {{ task.priority }}
                                    </Badge>
                                </TableCell>
                                <TableCell>{{ formatDate(task.due_date) }}</TableCell>
                                <TableCell>{{ task.creator?.name ?? 'Unknown' }}</TableCell>
                                <TableCell class="text-right">
                                    <Link :href="`/tms/user/tasks/${task.id}`">
                                        <Button variant="outline" size="sm">View</Button>
                                    </Link>
                                </TableCell>
                            </TableRow>
                            <TableRow v-if="tasks.length === 0">
                                <TableCell colspan="6" class="text-center text-muted-foreground">
                                    No tasks assigned to you yet.
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
