<script setup lang="ts">
import { ArrowUpRight } from '@lucide/vue';
import Cover from './ProjectCover.vue';
import type { Project } from '@/types/project';
defineProps<{ projects: Project[] }>();
</script>

<template>
    <section id="projects" class="block-section">
        <div class="wrap">
            <h2>My <em>projects</em></h2>
            <div class="project-grid">
                <article v-for="project in projects" :key="project.id">
                    <Cover :project="project" />
                    <div class="project-info">
                        <span class="eyebrow">{{ project.category }}</span>
                        <h3>{{ project.title }}</h3>
                        <p>{{ project.description }}</p>
                        <a v-if="project.project_url" class="text-link" :href="project.project_url"
                            target="_blank" rel="noopener noreferrer">
                            View project <ArrowUpRight :size="18" />
                        </a>
                    </div>
                </article>
            </div>
            <p v-if="projects.length === 0">Check back soon for new work.</p>
        </div>
    </section>
</template>
