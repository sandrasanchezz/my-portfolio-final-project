<script setup lang="ts">
import { ArrowDown, ArrowDownRight, MousePointer2, PenTool, Type, Shapes, Hand, Sparkle } from '@lucide/vue';
defineProps<{ photo: string | null }>();
</script>

<template>
    <section id="home" class="introduction">
        <div class="wrap hero-inner">
            <div class="intro-text">
                <p class="eyebrow"><span class="marker"></span> IT student &amp; graphic designer</p>
                <h1>Sandra <em>Sanchez</em></h1>
                <p class="intro-copy">
                    Hi! I’m a third-year BS Information Technology student at Caraga State University.
                    I design graphics for SITeS and I’m learning to build websites and apps.
                </p>
                <div class="hero-actions">
                    <a href="#projects" class="action">View my projects <ArrowDownRight :size="19" /></a>
                    <a href="#about" class="text-link">About me <ArrowDown :size="17" /></a>
                </div>
            </div>
            <!-- The artboard switches to Sandra's own photo when the JPG is added. -->
            <div class="art-area">
                <div class="design-file">
                    <div class="titlebar" aria-hidden="true">
                        <i></i><i></i><i></i><span>{{ photo ? 'profilepicture.jpg' : 'sandra.design' }}</span>
                    </div>
                    <div class="artboard">
                        <div v-if="photo" class="portrait">
                            <img :src="photo" alt="Sandra Sanchez" />
                        </div>
                        <div v-else class="selection" aria-hidden="true">
                            <b v-for="n in 4" :key="n"></b>
                            <div class="flower">
                                <div class="petal" v-for="i in 10" :key="i" :style="{transform: 'rotate(' + (i * 36) + 'deg)'}"></div>
                                <div class="face"><span></span></div>
                            </div>
                        </div>
                        <div class="tools" aria-hidden="true">
                            <MousePointer2 fill="currentColor" /><PenTool /><Type /><Shapes /><Hand />
                        </div>
                        <div class="swatches" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
                        <div class="pointer" aria-hidden="true"><MousePointer2 fill="currentColor" /><strong>Sandra</strong></div>
                    </div>
                </div>
                <Sparkle class="star star-left" aria-hidden="true" fill="#ffd878" />
                <Sparkle class="star star-right" aria-hidden="true" fill="#fa91b1" />
                <p class="tagline">“tell none, until it’s done”</p>
            </div>
        </div>
    </section>
</template>
