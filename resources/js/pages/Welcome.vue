<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ArrowUp, ArrowUpRight, Menu, X, LockKeyhole } from '@lucide/vue';
import { ref, onMounted, onUnmounted } from 'vue';
import Introduction from '@/components/portfolio/Introduction.vue';
import AboutSkills from '@/components/portfolio/AboutSkills.vue';
import ProjectGallery from '@/components/portfolio/ProjectGallery.vue';
import Experience from '@/components/portfolio/Experience.vue';
import Contact from '@/components/portfolio/Contact.vue';
import type { Project } from '@/types/project';
import '../../css/portfolio.css';

// Inertia passes the saved projects and optional profile photo from Laravel.
defineProps<{ projects: Project[]; profilePhoto: string | null }>();
const links = ['Home', 'About', 'Skills', 'Projects', 'Experience', 'Contact'];
const menuOpen = ref(false);
const active = ref('Home');

function followScroll() {
    const cutoff = window.innerHeight * .34;
    const visible = links.filter(name => {
        const section = document.getElementById(name.toLowerCase());
        return section && section.getBoundingClientRect().top <= cutoff;
    });
    active.value = visible.at(-1) ?? 'Home';
    if (window.scrollY + window.innerHeight >= document.documentElement.scrollHeight - 3) {
        active.value = 'Contact';
    }
}

onMounted(() => {
    followScroll();
    window.addEventListener('scroll', followScroll, { passive: true });
});
onUnmounted(() => window.removeEventListener('scroll', followScroll));
</script>

<template>
    <Head title="Sandra Sanchez" />
    <div class="folio" @keydown.esc="menuOpen = false">
        <header class="navbar">
            <nav class="wrap nav-inner" aria-label="Portfolio">
                <a class="brand" href="#home" aria-label="Sandra Sanchez home" @click="menuOpen = false">
                    <span aria-hidden="true">✿</span> SS
                </a>
                <button class="nav-toggle" type="button" aria-controls="navigation"
                        :aria-expanded="menuOpen" :aria-label="menuOpen ? 'Close menu' : 'Open menu'"
                        @click="menuOpen = !menuOpen">
                    <X v-if="menuOpen" /><Menu v-else />
                </button>
                <div id="navigation" class="nav-links" :class="{ expanded: menuOpen }">
                    <a v-for="name in links" :key="name" :href="'#' + name.toLowerCase()"
                       :aria-current="active === name ? 'location' : undefined"
                       @click="menuOpen = false">
                        {{ name }} <ArrowUpRight v-if="name === 'Contact'" :size="16" />
                    </a>
                </div>
            </nav>
        </header>
        <main @click="menuOpen = false">
            <Introduction :photo="profilePhoto" />
            <AboutSkills />
            <ProjectGallery :projects="projects" />
            <Experience />
            <Contact />
        </main>
        <footer>
            <div class="wrap">
                <span>© {{ new Date().getFullYear() }} Sandra Sanchez</span>
                <a href="/login"><LockKeyhole :size="15" /> Owner login</a>
                <a href="#home">Back to top <ArrowUp :size="16" /></a>
            </div>
        </footer>
    </div>
</template>
