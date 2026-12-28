<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Folder, Mail, ArrowUpRight, ArrowRight } from '@lucide/vue';
import type { Project } from '@/types/project';

defineProps<{ projectCount: number; unreadCount: number; recent: Project[] }>();
</script>

<template>
    <Head title="Dashboard" />
    <div class="mx-auto w-full max-w-6xl p-5 md:p-10">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-3xl font-bold tracking-tight md:text-4xl">Dashboard</h1>
            <a href="/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold hover:bg-accent">
                View portfolio <ArrowUpRight :size="17" />
            </a>
        </div>
        <div class="mt-8 grid gap-5 md:grid-cols-2">
            <Link href="/projects" class="rounded-3xl bg-[#4c1d64] p-6 text-white hover:bg-[#612d7d] md:p-8">
                <div class="flex items-center justify-between"><Folder /><ArrowRight :size="22" /></div>
                <h2 class="mt-10 text-2xl font-bold">Manage Projects</h2>
                <p class="mt-1 text-purple-100">{{ projectCount }} published {{ projectCount === 1 ? 'project' : 'projects' }}</p>
            </Link>
            <Link href="/inbox" class="rounded-3xl bg-[#f8dbea] p-6 text-[#421944] hover:bg-[#f7c9e1] md:p-8">
                <div class="flex items-center justify-between"><Mail /><ArrowRight :size="22" /></div>
                <h2 class="mt-10 text-2xl font-bold">Inbox</h2>
                <p class="mt-1">{{ unreadCount }} unread {{ unreadCount === 1 ? 'message' : 'messages' }}</p>
            </Link>
        </div>
        <section class="mt-10">
            <h2 class="mb-4 text-xl font-bold">Recently updated</h2>
            <div v-for="project in recent" :key="project.id" class="flex flex-col gap-2 border-t py-5 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                <div class="max-w-full [overflow-wrap:anywhere]">
                    <h3 class="text-base font-semibold">{{ project.title }}</h3>
                    <p class="mt-1 text-sm text-muted-foreground">{{ project.category }}</p>
                </div>
                <time :datetime="project.updated_at" class="text-sm text-muted-foreground">{{ new Date(project.updated_at).toLocaleDateString('en-PH', { month:'short', day:'numeric', year:'numeric' }) }}</time>
            </div>
            <p v-if="!recent.length">Use Manage Projects to publish your first project.</p>
        </section>
    </div>
</template>
