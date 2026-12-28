<script setup lang="ts">
import { WashingMachine, LayoutDashboard, PenTool, Sparkle } from '@lucide/vue';
import type { Project } from '@/types/project';
defineProps<{ project: Project }>();
</script>

<template>
    <div class="cover">
        <img v-if="project.cover_url" :src="project.cover_url" :alt="project.title" loading="lazy" />
        <div v-else-if="project.image === 'dashboardsystem.png'" class="cover-design phismets" aria-hidden="true">
            <LayoutDashboard /><span>PHISMETS<small>Dashboard</small></span>
        </div>
        <div v-else-if="project.image === 'generalassembly.png'" class="cover-design assembly" aria-hidden="true">
            <Sparkle fill="currentColor" /><span>SITeS<small>General Assembly</small></span><Sparkle fill="currentColor" />
        </div>
        <div v-else-if="project.image === 'laundrysystem.png'" class="cover-design laundry" aria-hidden="true">
            <WashingMachine /><span>Laundry<small>Management system</small></span>
        </div>
        <div v-else class="cover-design custom" aria-hidden="true">
            <PenTool /><span>{{ project.title.slice(0, 1) }}</span>
        </div>
    </div>
</template>

<style scoped>
.cover { container-type:inline-size; aspect-ratio:1.8; overflow:hidden; }
.cover img { width:100%; height:100%; object-fit:cover; }
.cover-design { display:flex; position:relative; height:100%; align-items:center; justify-content:center; gap:3cqw; isolation:isolate; }
.cover-design::before, .cover-design::after { content:""; position:absolute; z-index:-1; }
.cover-design svg { width:14cqw; height:14cqw; stroke-width:1.6; }
.cover-design span { font-size:8.5cqw; font-weight:800; line-height:1; letter-spacing:-.05em; }
.cover-design small { display:block; font-size:3.2cqw; letter-spacing:.17em; text-transform:uppercase; margin-top:1.4cqw; font-weight:650; }
.phismets { background:#204e48; color:#ebfccf; }
.phismets::before { inset:0; background-image:linear-gradient(#ddffcd17 1px, transparent 1px),linear-gradient(90deg,#ddffcd17 1px,transparent 1px); background-size:6cqw 6cqw; transform:rotate(-14deg) scale(1.6); }
.phismets::after { width:110%; height:100%; border-radius:50%; border:.4cqw solid #d2f88270; transform:rotate(-15deg); }
.phismets svg { color:#d5f481; }
.assembly { color:#ffefa9; background:#683a9b; text-align:center; }
.assembly span { font:italic 750 16cqw/.9 'Fraunces Variable',Georgia,serif; transform:rotate(-7deg); }
.assembly small { font:700 3.2cqw 'DM Sans Variable',sans-serif; }
.assembly::before,.assembly::after { width:58cqw; height:58cqw; background:#e780ad; border-radius:42% 58% 68% 32%; top:-32cqw; left:-16cqw; transform:rotate(40deg); }
.assembly::after { top:auto; left:auto; bottom:-32cqw; right:-16cqw; }
.assembly svg { width:9cqw; }
.laundry { color:#153977; background:#a8e6ff; }
.laundry::before,.laundry::after { border:.7cqw solid #f6fcff; width:33cqw; height:33cqw; border-radius:50%; left:-10cqw; top:34cqw; box-shadow:0 0 0 3cqw #d0f3ff; }
.laundry::after { left:auto; right:-12cqw; top:-16cqw; }
.laundry svg { width:18cqw; height:18cqw; transform:rotate(-9deg); }
.laundry span { font-size:11cqw; }
.laundry small { font-size:3cqw; letter-spacing:.09em; }
.custom { background:#ecdaf9; color:#633787; }
.custom span { font:italic 650 22cqw 'Fraunces Variable',Georgia,serif; }
</style>
