<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, type Task } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { ArrowLeft, Edit, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';

interface Props {
    task: Task;
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/tms/dashboard',
    },
    {
        title: 'Tasks',
        href: '/tms/admin/tasks',
    },
    {
        title: props.task.title,
        href: `/tms/admin/tasks/${props.task.id}`,
    },
];

const showDeleteDialog = ref(false);

const deleteTask = () => {
    router.delete(`/tms/admin/tasks/${props.task.id}`, {
        onSuccess: () => {
            showDeleteDialog.value = false;
        },
    });
};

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
    <Head :title="task.title" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 p-4">
            <div class="flex items-center gap-4">
                <Link href="/tms/admin/tasks">
                    <Button variant="ghost" size="icon">
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                </Link>
                <h1 class="text-2xl font-semibold">Task Details</h1>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Task Information</CardTitle>
                        <CardDescription>
                            Details about this task
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div>
                            <label class="text-sm font-medium text-muted-foreground">Title</label>
                            <p class="text-lg">{{ task.title }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-muted-foreground">Description</label>
                            <p class="text-lg">{{ task.description || 'No description' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-muted-foreground">Status</label>
                            <div class="mt-1">
                                <Badge :variant="getStatusBadgeVariant(task.status)">
                                    {{ formatStatus(task.status) }}
                                </Badge>
                            </div>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-muted-foreground">Priority</label>
                            <div class="mt-1">
                                <Badge :variant="getPriorityBadgeVariant(task.priority)">
                                    {{ task.priority }}
                                </Badge>
                            </div>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-muted-foreground">Due Date</label>
                            <p class="text-lg">
                                {{ task.due_date ? new Date(task.due_date).toLocaleDateString() : 'No due date' }}
                            </p>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Assignment & Actions</CardTitle>
                        <CardDescription>
                            Task assignment and management
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div>
                            <label class="text-sm font-medium text-muted-foreground">Assigned To</label>
                            <p class="text-lg">{{ task.assigned_user?.name || 'Unassigned' }}</p>
                            <p v-if="task.assigned_user" class="text-sm text-muted-foreground">
                                {{ task.assigned_user.email }}
                            </p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-muted-foreground">Created By</label>
                            <p class="text-lg">{{ task.creator?.name || 'Unknown' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-muted-foreground">Created At</label>
                            <p class="text-lg">{{ new Date(task.created_at).toLocaleString() }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-muted-foreground">Updated At</label>
                            <p class="text-lg">{{ new Date(task.updated_at).toLocaleString() }}</p>
                        </div>

                        <div class="border-t pt-4">
                            <h3 class="text-sm font-medium mb-2">Edit Task</h3>
                            <Link :href="`/tms/admin/tasks/${task.id}/edit`">
                                <Button variant="outline">
                                    <Edit class="mr-2 h-4 w-4" />
                                    Edit Task
                                </Button>
                            </Link>
                        </div>

                        <div class="border-t pt-4">
                            <h3 class="text-sm font-medium mb-2 text-destructive">Danger Zone</h3>
                            <Button
                                variant="destructive"
                                @click="showDeleteDialog = true"
                            >
                                <Trash2 class="mr-2 h-4 w-4" />
                                Delete Task
                            </Button>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>

        <!-- Delete Confirmation Dialog -->
        <Dialog v-model:open="showDeleteDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Delete Task</DialogTitle>
                    <DialogDescription>
                        Are you sure you want to delete "{{ task.title }}"?
                        This action cannot be undone.
                    </DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <DialogClose as-child>
                        <Button variant="outline">Cancel</Button>
                    </DialogClose>
                    <Button variant="destructive" @click="deleteTask">
                        Delete
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
