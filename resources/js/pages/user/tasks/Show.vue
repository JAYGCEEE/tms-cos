<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import type { Task } from '@/types';
import { ref } from 'vue';

const props = defineProps<{
    task: Task;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/tms/dashboard' },
    { title: 'My Tasks', href: '/tms/user/tasks' },
    { title: props.task.title, href: `/tms/user/tasks/${props.task.id}` },
];

const selectedStatus = ref(props.task.status);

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

const updateStatus = () => {
    router.patch(`/tms/user/tasks/${props.task.id}/status`, {
        status: selectedStatus.value,
    });
};
</script>

<template>
    <Head :title="task.title" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold">Task Details</h1>
                <Link href="/tms/user/tasks">
                    <Button variant="outline">Back to Tasks</Button>
                </Link>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>{{ task.title }}</CardTitle>
                        <CardDescription>Task information</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div>
                            <h3 class="text-sm font-medium text-muted-foreground">Description</h3>
                            <p class="mt-1">{{ task.description || 'No description provided.' }}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <h3 class="text-sm font-medium text-muted-foreground">Priority</h3>
                                <Badge :variant="getPriorityBadge(task.priority)" class="mt-1">
                                    {{ task.priority }}
                                </Badge>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-muted-foreground">Due Date</h3>
                                <p class="mt-1">{{ formatDate(task.due_date) }}</p>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-muted-foreground">Assigned By</h3>
                            <p class="mt-1">{{ task.creator?.name ?? 'Unknown' }}</p>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Update Status</CardTitle>
                        <CardDescription>Change the status of this task</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div>
                            <h3 class="text-sm font-medium text-muted-foreground mb-2">Current Status</h3>
                            <Badge :variant="getStatusBadge(task.status)">
                                {{ task.status.replace('_', ' ') }}
                            </Badge>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium">New Status</label>
                            <Select v-model="selectedStatus">
                                <SelectTrigger>
                                    <SelectValue placeholder="Select status" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="pending">Pending</SelectItem>
                                    <SelectItem value="in_progress">In Progress</SelectItem>
                                    <SelectItem value="completed">Completed</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                        <Button @click="updateStatus" class="w-full">
                            Update Status
                        </Button>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
