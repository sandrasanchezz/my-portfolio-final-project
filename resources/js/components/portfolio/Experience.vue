<script setup lang="ts">
import { ArrowUpRight } from '@lucide/vue';
</script>

<template>
    <section id="experience" class="block-section">
        <div class="wrap">
            <h2>Experience <em>&amp; education</em></h2>
            <table>
                <thead>
                    <tr><th>Year</th><th>Role or program</th><th>Organization</th><th>Details</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td>2026 – Present</td><th scope="row">PRO in Graphics</th>
                        <td>Society of Information Technology Students (SITeS)</td>
                        <td>I create graphics for student activities.</td>
                    </tr>
                    <tr>
                        <td>2024 – Present</td><th scope="row">BS Information Technology</th>
                        <td>Caraga State University</td><td>Currently in my third year</td>
                    </tr>
                    <tr>
                        <td>2026</td><th scope="row">Responsive Web Design Certificate</th>
                        <td>freeCodeCamp</td>
                        <td><a class="text-link" href="https://www.freecodecamp.org/certification/sandrarars/responsive-web-design"
                            target="_blank" rel="noopener noreferrer">View certificate <ArrowUpRight :size="17" /></a></td>
                    </tr>
                    <tr>
                        <td>2022 – 2024</td><th scope="row">Science, Technology, Engineering, and Mathematics (STEM)</th>
                        <td>Agusan National High School</td>
                        <td>High Honors and Outstanding Performance in Work Immersion</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</template>
