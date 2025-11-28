<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, type PaginatedData, type Task } from '@/types';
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
import { Edit, Eye, Plus, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';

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
        title: 'Tasks',
        href: '/tms/admin/tasks',
    },
];

const taskToDelete = ref<Task | null>(null);
const showDeleteDialog = ref(false);

const confirmDelete = (task: Task) => {
    taskToDelete.value = task;
    showDeleteDialog.value = true;
};

const deleteTask = () => {
    if (taskToDelete.value) {
        router.delete(`/tms/admin/tasks/${taskToDelete.value.id}`, {
            onSuccess: () => {
                showDeleteDialog.value = false;
                taskToDelete.value = null;
            },
        });
    }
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
    <Head title="Tasks Management" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 p-4">
            <Card>
                <CardHeader class="flex flex-row items-center justify-between">
                    <div>
                        <CardTitle>Tasks</CardTitle>
                        <CardDescription>
                            Manage and assign tasks to users
                        </CardDescription>
                    </div>
                    <Link href="/tms/admin/tasks/create">
                        <Button>
                            <Plus class="mr-2 h-4 w-4" />
                            Add Task
                        </Button>
                    </Link>
                </CardHeader>
                <CardContent>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-border">
                                    <th class="px-4 py-3 text-left font-medium">Title</th>
                                    <th class="px-4 py-3 text-left font-medium">Assigned To</th>
                                    <th class="px-4 py-3 text-left font-medium">Status</th>
                                    <th class="px-4 py-3 text-left font-medium">Priority</th>
                                    <th class="px-4 py-3 text-left font-medium">Due Date</th>
                                    <th class="px-4 py-3 text-right font-medium">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="task in props.tasks.data"
                                    :key="task.id"
                                    class="border-b border-border hover:bg-muted/50"
                                >
                                    <td class="px-4 py-3">{{ task.title }}</td>
                                    <td class="px-4 py-3">
                                        {{ task.assigned_user?.name || 'Unassigned' }}
                                    </td>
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
                                        <div class="flex justify-end gap-2">
                                            <Link :href="`/tms/admin/tasks/${task.id}`">
                                                <Button variant="ghost" size="icon">
                                                    <Eye class="h-4 w-4" />
                                                </Button>
                                            </Link>
                                            <Link :href="`/tms/admin/tasks/${task.id}/edit`">
                                                <Button variant="ghost" size="icon">
                                                    <Edit class="h-4 w-4" />
                                                </Button>
                                            </Link>
                                            <Button
                                                variant="ghost"
                                                size="icon"
                                                @click="confirmDelete(task)"
                                            >
                                                <Trash2 class="h-4 w-4 text-destructive" />
                                            </Button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="props.tasks.data.length === 0">
                                    <td colspan="6" class="px-4 py-8 text-center text-muted-foreground">
                                        No tasks found. Create your first task!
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

        <!-- Delete Confirmation Dialog -->
        <Dialog v-model:open="showDeleteDialog">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Delete Task</DialogTitle>
                    <DialogDescription>
                        Are you sure you want to delete "{{ taskToDelete?.title }}"?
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
