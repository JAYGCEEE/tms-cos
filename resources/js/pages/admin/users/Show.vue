<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, type User } from '@/types';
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
    user: User;
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/tms/dashboard',
    },
    {
        title: 'Users',
        href: '/tms/admin/users',
    },
    {
        title: props.user.name,
        href: `/tms/admin/users/${props.user.id}`,
    },
];

const showDeleteDialog = ref(false);

const deleteUser = () => {
    router.delete(`/tms/admin/users/${props.user.id}`, {
        onSuccess: () => {
            showDeleteDialog.value = false;
        },
    });
};

const getRoleBadgeVariant = (role: string) => {
    return role === 'admin' ? 'default' : 'secondary';
};

const assignRole = (role: 'user' | 'admin') => {
    router.patch(`/tms/admin/users/${props.user.id}/assign-role`, {
        role,
    });
};
</script>

<template>
    <Head :title="user.name" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 p-4">
            <div class="flex items-center gap-4">
                <Link href="/tms/admin/users">
                    <Button variant="ghost" size="icon">
                        <ArrowLeft class="h-4 w-4" />
                    </Button>
                </Link>
                <h1 class="text-2xl font-semibold">User Details</h1>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>User Information</CardTitle>
                        <CardDescription>
                            Basic user details
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div>
                            <label class="text-sm font-medium text-muted-foreground">Name</label>
                            <p class="text-lg">{{ user.name }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-muted-foreground">Email</label>
                            <p class="text-lg">{{ user.email }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-muted-foreground">Role</label>
                            <div class="mt-1">
                                <Badge :variant="getRoleBadgeVariant(user.role)">
                                    {{ user.role }}
                                </Badge>
                            </div>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-muted-foreground">Email Verified</label>
                            <p class="text-lg">
                                {{ user.email_verified_at ? new Date(user.email_verified_at).toLocaleString() : 'Not verified' }}
                            </p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-muted-foreground">Created At</label>
                            <p class="text-lg">{{ new Date(user.created_at).toLocaleString() }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-muted-foreground">Updated At</label>
                            <p class="text-lg">{{ new Date(user.updated_at).toLocaleString() }}</p>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Actions</CardTitle>
                        <CardDescription>
                            Manage this user
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div>
                            <h3 class="text-sm font-medium mb-2">Assign Role</h3>
                            <div class="flex gap-2">
                                <Button
                                    :variant="user.role === 'user' ? 'default' : 'outline'"
                                    size="sm"
                                    @click="assignRole('user')"
                                >
                                    User
                                </Button>
                                <Button
                                    :variant="user.role === 'admin' ? 'default' : 'outline'"
                                    size="sm"
                                    @click="assignRole('admin')"
                                >
                                    Admin
                                </Button>
                            </div>
                        </div>

                        <div class="border-t pt-4">
                            <h3 class="text-sm font-medium mb-2">Edit User</h3>
                            <Link :href="`/tms/admin/users/${user.id}/edit`">
                                <Button variant="outline">
                                    <Edit class="mr-2 h-4 w-4" />
                                    Edit User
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
                                Delete User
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
                    <DialogTitle>Delete User</DialogTitle>
                    <DialogDescription>
                        Are you sure you want to delete "{{ user.name }}"?
                        This action cannot be undone.
                    </DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <DialogClose as-child>
                        <Button variant="outline">Cancel</Button>
                    </DialogClose>
                    <Button variant="destructive" @click="deleteUser">
                        Delete
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
