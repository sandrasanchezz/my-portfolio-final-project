<script setup lang="ts">
import { Head, router } from "@inertiajs/vue3";
defineProps<{
    messages: {
        id: number;
        name: string;
        email: string;
        subject: string | null;
        message: string;
        read_at: string | null;
        created_at: string;
    }[];
}>();
</script>
<template>
    <Head title="Inbox" />
    <div class="min-w-0 p-5 md:p-10">
        <h1 class="mb-6 text-3xl font-semibold">Inbox</h1>
        <p v-if="!messages.length">No messages yet.</p>
        <article
            v-for="item in messages"
            :key="item.id"
            class="mb-4 rounded-xl border p-5 [overflow-wrap:anywhere]"
        >
            <h2 class="mb-2 text-lg font-semibold">{{ item.subject || "Portfolio message" }}</h2>
            <strong>{{ item.name }} · {{ item.read_at ? "Read" : "Unread" }}</strong>
            <p class="text-sm text-muted-foreground">
                {{ item.email }} · {{ new Date(item.created_at).toLocaleString() }}
            </p>
            <p class="my-4 whitespace-pre-wrap">{{ item.message }}</p>
            <button
                v-if="!item.read_at"
                class="cursor-pointer underline"
                @click="router.patch('/inbox/' + item.id, {}, { preserveScroll: true })"
            >
                Mark as read
            </button>
        </article>
    </div>
</template>
