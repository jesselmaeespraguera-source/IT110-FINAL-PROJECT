<script setup lang="ts">
import { FormKit, FormKitProvider, defaultConfig } from '@formkit/vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import { destroy, index, store, update } from '@/routes/projects';

type Project = {
    id: number;
    title: string;
    description: string;
    category: string | null;
    project_url: string | null;
};

defineProps<{ projects: Project[] }>();
defineOptions({
    layout: { breadcrumbs: [{ title: 'Manage Projects', href: index() }] },
});

const config = defaultConfig();
const form = useForm({
    title: '',
    description: '',
    category: '',
    project_url: '',
});
const editingId = ref<number | null>(null);
const formKey = ref(0); // changing this gives a fresh FormKit form

function resetForm() {
    editingId.value = null;
    form.reset();
    form.clearErrors();
    formKey.value++;
}

function edit(project: Project) {
    resetForm();
    editingId.value = project.id;
    form.title = project.title;
    form.description = project.description;
    form.category = project.category ?? '';
    form.project_url = project.project_url ?? '';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function save() {
    const options = { preserveScroll: true, onSuccess: resetForm };

    if (editingId.value) {
        form.put(update(editingId.value).url, options);
    } else {
        form.post(store().url, options);
    }
}

function remove(project: Project) {
    if (confirm(`Delete "${project.title}"?`)) {
        router.delete(destroy(project.id).url, {
            preserveScroll: true,
            onSuccess: resetForm,
        });
    }
}

const fields = [
    { name: 'title', label: 'Title', type: 'text' },
    { name: 'description', label: 'Description', type: 'textarea' },
    { name: 'category', label: 'Category (optional)', type: 'text' },
    { name: 'project_url', label: 'Project URL (optional)', type: 'url' },
] as const;
</script>

<template>
    <Head title="Manage Projects" />
    <div class="grid gap-8 p-4 lg:grid-cols-2">
        <section>
            <h1 class="mb-4 text-xl font-semibold">
                {{ editingId ? 'Edit project' : 'Add project' }}
            </h1>
            <FormKitProvider :config="config">
                <FormKit
                    :key="formKey"
                    type="form"
                    :actions="false"
                    @submit="save"
                >
                    <FormKit
                        v-for="field in fields"
                        :key="field.name"
                        v-model="form[field.name]"
                        :type="field.type"
                        :name="field.name"
                        :label="field.label"
                        :errors="
                            form.errors[field.name]
                                ? [form.errors[field.name]!]
                                : []
                        "
                        outer-class="mb-4"
                        label-class="mb-1 block text-sm font-medium"
                        input-class="w-full rounded-md border border-input bg-background px-3 py-2"
                        messages-class="mt-1 text-sm text-red-600"
                    />
                    <div class="flex gap-2">
                        <Button type="submit" :disabled="form.processing">{{
                            editingId ? 'Save changes' : 'Add project'
                        }}</Button>
                        <Button
                            v-if="editingId"
                            type="button"
                            variant="outline"
                            @click="resetForm"
                            >Cancel</Button
                        >
                    </div>
                </FormKit>
            </FormKitProvider>
        </section>

        <section>
            <h2 class="mb-4 text-xl font-semibold">Saved projects</h2>
            <p v-if="!projects.length" class="text-muted-foreground">
                No projects yet. Add your first one with the form.
            </p>
            <ul class="divide-y">
                <li
                    v-for="project in projects"
                    :key="project.id"
                    class="flex items-start justify-between gap-3 py-3"
                >
                    <div class="min-w-0 break-words">
                        <p class="font-medium">{{ project.title }}</p>
                        <p class="text-sm text-muted-foreground">
                            {{ project.category }}
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <Button
                            size="sm"
                            variant="outline"
                            @click="edit(project)"
                            >Edit</Button
                        >
                        <Button
                            size="sm"
                            variant="destructive"
                            @click="remove(project)"
                            >Delete</Button
                        >
                    </div>
                </li>
            </ul>
        </section>
    </div>
</template>
