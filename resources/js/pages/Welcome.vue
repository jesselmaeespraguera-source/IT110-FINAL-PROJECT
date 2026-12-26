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

const profile = {
    name: 'Jessel Mae Ramos',
    role: 'BS Information Technology student',
    intro: 'I design and build simple user-friendly website.',
    email: 'jesselmae.espraguera@carsu.edu.ph',
    school: 'Caraga State University',
};
const skills = [
    { group: 'Frontend', items: ['HTML', 'CSS', 'JavaScript', 'Vue'] },
    { group: 'Backend', items: ['PHP', 'Laravel', 'SQLite'] },
    { group: 'Tools', items: ['GitHub', 'VSCode'] },
];
</script>

<template>
    <Head :title="profile.name" />
    <div class="min-h-screen bg-[#fff7f9] text-[#4a1d3a]">
        <header class="bg-[#f8c8d8] text-[#4a1d3a]">
            <div class="mx-auto max-w-5xl px-5 pt-5 pb-20">
                <nav class="flex items-center justify-between gap-4 text-sm">
                    <div class="flex gap-5">
                        <a href="#projects" class="hover:underline">Projects</a>
                        <a href="#skills" class="hover:underline">Skills</a>
                    </div>
                    <Link
                        :href="$page.props.auth.user ? dashboard() : login()"
                        class="rounded-full border border-[#4a1d3a]/40 px-4 py-1.5 hover:bg-white/50"
                    >
                        {{
                            $page.props.auth.user
                                ? 'Dashboard'
                                : 'Owner sign in'
                        }}
                    </Link>
                </nav>
                <div
                    class="mt-12 flex flex-col-reverse items-start gap-8 md:flex-row md:items-center md:justify-between"
                >
                    <div class="min-w-0">
                        <p class="text-lg text-[#8a2e5c]">
                            {{ profile.role }}, {{ profile.school }}
                        </p>
                        <h1
                            class="mt-2 text-5xl font-bold tracking-tight break-words sm:text-7xl"
                        >
                            {{ profile.name }}
                        </h1>
                        <p
                            class="mt-5 max-w-xl text-lg leading-relaxed text-[#4a1d3a]"
                        >
                            {{ profile.intro }}
                        </p>
                        <a
                            :href="`mailto:${profile.email}`"
                            class="mt-8 inline-block rounded-full bg-[#8a2e5c] px-6 py-3 font-semibold text-white hover:bg-[#4a1d3a]"
                            >Email me</a
                        >
                    </div>
                    <img
                        src="/photo.jpg"
                        :alt="profile.name"
                        class="size-44 shrink-0 rounded-full border-4 border-white object-cover sm:size-64"
                    />
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-5xl px-5 py-16">
            <section id="projects">
                <h2 class="text-3xl font-bold tracking-tight">Projects</h2>
                <p v-if="!projects.length" class="mt-4 text-[#6e4a60]">
                    No projects yet.
                </p>
                <div class="mt-6 grid gap-5 sm:grid-cols-2">
                    <article
                        v-for="project in projects"
                        :key="project.id"
                        class="flex min-w-0 flex-col items-start rounded-2xl border border-[#f4c2d2] bg-white p-6 break-words"
                    >
                        <span
                            v-if="project.category"
                            class="rounded-full bg-[#fde4ec] px-3 py-1 text-sm text-[#8a2e5c]"
                            >{{ project.category }}</span
                        >
                        <h3 class="mt-4 text-xl font-semibold">
                            {{ project.title }}
                        </h3>
                        <p
                            class="mt-2 flex-1 whitespace-pre-line text-[#6e4a60]"
                        >
                            {{ project.description }}
                        </p>
                        <a
                            v-if="project.project_url"
                            :href="project.project_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-4 font-semibold text-[#8a2e5c] underline underline-offset-4"
                            >View project</a
                        >
                    </article>
                </div>
            </section>

            <section id="skills" class="mt-20">
                <h2 class="text-3xl font-bold tracking-tight">Skills</h2>
                <dl
                    class="mt-6 divide-y divide-[#f4c2d2] border-y border-[#f4c2d2]"
                >
                    <div
                        v-for="skill in skills"
                        :key="skill.group"
                        class="grid gap-2 py-5 sm:grid-cols-[12rem_1fr]"
                    >
                        <dt class="font-semibold">{{ skill.group }}</dt>
                        <dd class="text-[#6e4a60]">
                            {{ skill.items.join(', ') }}
                        </dd>
                    </div>
                </dl>
            </section>
        </main>

        <footer
            class="border-t border-[#f4c2d2] px-5 py-8 text-center text-sm break-words text-[#6e4a60]"
        >
            {{ profile.name }}, {{ profile.email }}
        </footer>
    </div>
</template>
