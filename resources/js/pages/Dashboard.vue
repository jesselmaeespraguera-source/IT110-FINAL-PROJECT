<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { home } from '@/routes';
import { index as projects } from '@/routes/projects';

defineOptions({
    layout: { breadcrumbs: [{ title: 'Dashboard', href: '/dashboard' }] },
});

const user = usePage().props.auth.user;
</script>

<template>
    <Head title="Dashboard" />
    <div class="p-4">
        <h1 class="text-2xl font-bold">Welcome, {{ user.name }}</h1>
        <p class="mt-1 text-muted-foreground">
            {{
                user.is_owner
                    ? 'Manage what appears on your public portfolio.'
                    : 'You are signed in as a visitor. Only the portfolio owner can manage projects.'
            }}
        </p>
        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <Link
                v-if="user.is_owner"
                :href="projects()"
                class="rounded-2xl border bg-card p-6 hover:bg-accent"
            >
                <h2 class="text-lg font-semibold">Manage Projects</h2>
                <p class="mt-1 text-sm text-muted-foreground">
                    Add, edit or delete the projects on your portfolio.
                </p>
            </Link>
            <Link
                :href="home()"
                class="rounded-2xl border bg-card p-6 hover:bg-accent"
            >
                <h2 class="text-lg font-semibold">View my portfolio</h2>
                <p class="mt-1 text-sm text-muted-foreground">
                    See the public page the way visitors see it.
                </p>
            </Link>
        </div>
    </div>
</template>
