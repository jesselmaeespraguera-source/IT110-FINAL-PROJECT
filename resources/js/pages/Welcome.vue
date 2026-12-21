<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard, login } from '@/routes';

defineProps<{
    projects: {
        id: number;
        title: string;
        description: string;
        category: string | null;
        project_url: string | null;
    }[];
}>();

// Edit these with your own details.
const profile = {
    name: 'Jessel Mae Ramos',
    intro: 'Information Technology student at Caraga State University. I build web applications with Laravel and Vue.',
    email: 'jesselmae.espraguera@carsu.edu.ph',
};
const skills = ['HTML', 'CSS', 'JavaScript', 'Vue', 'Laravel', 'SQL'];
</script>

<template>
    <Head title="Portfolio" />
    <div class="min-h-screen bg-white text-slate-900">
        <header class="bg-emerald-900 text-white">
            <div class="mx-auto max-w-4xl px-5 pt-5 pb-14">
                <nav class="flex justify-end text-sm">
                    <Link :href="$page.props.auth.user ? dashboard() : login()" class="underline underline-offset-4">
                        {{ $page.props.auth.user ? 'Dashboard' : 'Owner sign in' }}
                    </Link>
                </nav>
                <h1 class="mt-10 text-4xl font-semibold tracking-tight break-words sm:text-6xl">{{ profile.name }}</h1>
                <p class="mt-4 max-w-xl text-lg text-emerald-100">{{ profile.intro }}</p>
                <a :href="`mailto:${profile.email}`" class="mt-4 inline-block underline underline-offset-4">{{ profile.email }}</a>
            </div>
        </header>

        <main class="mx-auto max-w-4xl space-y-12 px-5 py-12">
            <section>
                <h2 class="text-2xl font-semibold">Skills</h2>
                <ul class="mt-4 flex flex-wrap gap-2">
                    <li v-for="skill in skills" :key="skill" class="rounded-md bg-emerald-50 px-3 py-1 text-emerald-900">{{ skill }}</li>
                </ul>
            </section>

            <section>
                <h2 class="text-2xl font-semibold">Projects</h2>
                <p v-if="!projects.length" class="mt-4 text-slate-600">No projects yet.</p>
                <article v-for="project in projects" :key="project.id" class="grid gap-1 border-b border-slate-200 py-6 sm:grid-cols-[10rem_1fr]">
                    <p class="text-sm text-slate-500">{{ project.category }}</p>
                    <div class="min-w-0 break-words">
                        <h3 class="text-lg font-semibold">{{ project.title }}</h3>
                        <p class="mt-1 whitespace-pre-line text-slate-600">{{ project.description }}</p>
                        <a v-if="project.project_url" :href="project.project_url" target="_blank" rel="noopener noreferrer" class="mt-2 inline-block text-emerald-800 underline">View project</a>
                    </div>
                </article>
            </section>
        </main>
    </div>
</template>
