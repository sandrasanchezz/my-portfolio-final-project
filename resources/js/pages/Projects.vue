<script setup lang="ts">
import { Head, useForm } from "@inertiajs/vue3";
import { ref } from "vue";
import { FormKit } from "@formkit/vue";

import type { Project } from "@/types/project";
defineProps<{ projects: Project[] }>();

const projectForm =
    useForm({ title: "", category: "", description: "", project_url: "", image: "" });
const editing = ref<number | null>(null);
const notice = ref("");

function clearForm() {
    editing.value = null;
    projectForm.reset();
    projectForm.clearErrors();
}

function edit(project: Project) {
    notice.value = "";
    projectForm.clearErrors();
    editing.value = project.id;
    projectForm.title = project.title;
    projectForm.category = project.category;
    projectForm.description = project.description;
    projectForm.project_url = project.project_url ?? "";
    projectForm.image = project.image ?? "";
    window.scrollTo(0, 0);
}

function save() {
    if (projectForm.processing) return;
    notice.value = "";
    const options = {
        preserveScroll: true,
        onError: () => {
            // The field at the top may be out of sight on a phone.
            const firstError = Object.keys(projectForm.errors)[0];
            document.getElementsByName(firstError)[0]?.focus();
        },
        onSuccess: () => {
            notice.value = editing.value ? "Project updated." : "Project added.";
            clearForm();
        },
    };
    if (editing.value) {
        projectForm.put("/projects/" + editing.value, options);
    } else {
        projectForm.post("/projects", options);
    }
}

function remove(project: Project) {
    if (!confirm("Delete “" + project.title + "”?")) return;
    projectForm.delete("/projects/" + project.id, {
        preserveScroll: true,
        onSuccess: () => {
            if (editing.value === project.id) clearForm();
            notice.value = "Project deleted.";
        },
    });
}
</script>

<template>
    <Head title="Manage Projects" />
    <div class="min-w-0 p-5 md:p-9">
        <h1 class="text-3xl font-semibold tracking-tight">Manage Projects</h1>
        <p class="mt-2 mb-6 text-muted-foreground">
            Saved changes appear on your
            <a class="underline" href="/" target="_blank" rel="noopener noreferrer">public portfolio</a> after a refresh.
        </p>
        <p role="status" v-if="notice" class="mb-4 rounded-lg bg-green-100 p-3 text-green-900">
            {{ notice }}
        </p>
        <div class="grid items-start gap-6 xl:grid-cols-[2fr_3fr]">
            <section class="min-w-0 rounded-2xl border bg-muted/40 p-5">
                <h2>{{ editing ? "Edit project" : "New project" }}</h2>
                <FormKit type="form" :actions="false" @submit="save">
                    <FormKit
                        type="text"
                        name="title"
                        label="Title"
                        v-model="projectForm.title"
                        maxlength="100"
                        :errors="projectForm.errors.title ? [projectForm.errors.title] : []"
                    />
                    <FormKit
                        type="text"
                        name="category"
                        label="Category or tool"
                        placeholder="e.g. Figma"
                        v-model="projectForm.category"
                        maxlength="45"
                        :errors="projectForm.errors.category ? [projectForm.errors.category] : []"
                    />
                    <FormKit
                        type="textarea"
                        name="description"
                        label="Description"
                        v-model="projectForm.description"
                        rows="4"
                        maxlength="700"
                        :errors="
                            projectForm.errors.description ? [projectForm.errors.description] : []
                        "
                    />
                    <FormKit
                        type="text"
                        name="project_url"
                        label="Project URL (optional)"
                        placeholder="Optional project link"
                        maxlength="2048"
                        v-model="projectForm.project_url"
                        :errors="
                            projectForm.errors.project_url ? [projectForm.errors.project_url] : []
                        "
                    />
                    <FormKit
                        type="text"
                        name="image"
                        label="Image filename (optional)"
                        placeholder="example.png"
                        help="Copy the file to public/images or leave this blank for a designed cover."
                        maxlength="150"
                        v-model="projectForm.image"
                        :errors="projectForm.errors.image ? [projectForm.errors.image] : []"
                    />
                    <button
                        type="submit"
                        :disabled="projectForm.processing"
                        class="rounded-lg bg-purple-900 px-4 py-2 text-white"
                    >
                        {{ editing ? "Save changes" : "Add project" }}
                    </button>
                    <button v-if="editing" type="button" class="ml-3" :disabled="projectForm.processing" @click="clearForm">
                        Cancel
                    </button>
                </FormKit>
            </section>
            <section class="min-w-0">
                <h2>Published ({{ projects.length }})</h2>
                <p v-if="!projects.length">Add your first project using the form.</p>
                <article
                    v-for="project in projects"
                    :key="project.id"
                    class="mb-3 rounded-xl border p-5 [overflow-wrap:anywhere]"
                >
                    <small class="font-medium text-muted-foreground">{{ project.category }}</small>
                    <h3 class="text-lg font-semibold">{{ project.title }}</h3>
                    <p class="my-2 text-sm">{{ project.description }}</p>
                    <button :disabled="projectForm.processing" @click="edit(project)">Edit</button>
                    <button
                        :disabled="projectForm.processing"
                        class="ml-5 text-red-600 dark:text-red-400"
                        @click="remove(project)"
                    >
                        Delete
                    </button>
                </article>
            </section>
        </div>
    </div>
</template>
<style scoped>
h2 {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 16px;
}
button {
    cursor: pointer;
    font-weight: 600;
    font-size: 14px;
}
button:disabled {
    opacity: 0.5;
}
:deep(.formkit-label) {
    font-size: 14px;
    font-weight: 500;
}
:deep(.formkit-outer) {
    margin-bottom: 14px;
}
:deep(.formkit-input) {
    display: block;
    margin-top: 5px;
    border: 1px solid #9898ac;
    border-radius: 8px;
    width: 100%;
    padding: 9px;
    background: var(--background);
}
:deep(.formkit-help) { font-size: 13px; color: var(--muted-foreground); margin-top: 6px; }
:deep(.formkit-message) {
    color: #dc4242;
    font-size: 14px;
}
</style>
