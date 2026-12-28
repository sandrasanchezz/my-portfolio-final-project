<script setup lang="ts">
import { CodeXml, Coffee, Terminal, PenTool, Database, Braces, Music2, Gamepad2, Film } from '@lucide/vue';
const skills = [
    { title: 'HTML & CSS', icon: CodeXml }, { title: 'Java', icon: Coffee },
    { title: 'Python', icon: Terminal }, { title: 'Figma', icon: PenTool },
    { title: 'PostgreSQL', icon: Database }, { title: 'C Language', icon: Braces },
];
</script>

<template>
    <section id="about" class="block-section">
        <div class="wrap about-inner">
            <div>
                <p class="eyebrow">About me</p>
                <h2>Design meets <em>code.</em></h2>
            </div>
            <div class="bio">
                <p>As the PRO for Graphics of the Society of Information Technology Students (SITeS),
                    I make posters and other graphics for campus events. I also like exploring new design tools
                    and practicing programming.</p>
                <p>I hope to work in web or UI/UX design after graduation.</p>
                <ul class="hobbies">
                    <li><Gamepad2 /> Online games</li>
                    <li><Film /> Movies</li>
                    <li><Music2 /> Music</li>
                </ul>
            </div>
        </div>
    </section>
    <section id="skills" class="block-section">
        <div class="wrap">
            <h2>My <em>skills</em></h2>
            <ul class="skill-grid">
                <li v-for="skill in skills" :key="skill.title">
                    <component :is="skill.icon" aria-hidden="true" />
                    {{ skill.title }}
                </li>
            </ul>
        </div>
    </section>
</template>
