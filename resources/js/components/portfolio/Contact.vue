<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Send, CheckCircle2 } from '@lucide/vue';

const contact = useForm({ name: '', email: '', subject: '', message: '' });
const sent = ref(false);
function send() {
    if (contact.processing) return;
    sent.value = false;
    contact.post('/contact', {
        preserveScroll: true,
        onSuccess: () => {
            contact.reset();
            sent.value = true;
        },
    });
}
</script>

<template>
    <section id="contact" class="block-section">
        <div class="wrap contact-inner">
            <div>
                <p class="eyebrow">Contact me</p>
                <h2>Let’s <em>talk.</em></h2>
                <p>Have a question about my work or an idea for a project? Send me a message here.</p>
            </div>
            <form class="contact-form" @submit.prevent="send" @input="sent = false">
                <div class="contact-row">
                    <label>Name<input v-model="contact.name" name="name" autocomplete="name" required maxlength="100" placeholder="Your name" /></label>
                    <label>Email<input v-model="contact.email" name="email" autocomplete="email" type="email" required maxlength="255" placeholder="you@example.com" /></label>
                </div>
                <label>Subject<input v-model="contact.subject" name="subject" required maxlength="150" placeholder="What is this about?" /></label>
                <label>Message<textarea v-model="contact.message" name="message" required maxlength="2000" rows="4" placeholder="Write your message here…"></textarea></label>
                <p class="error" role="alert" v-for="error in contact.errors" :key="error">{{ error }}</p>
                <button type="submit" class="action" :disabled="contact.processing">
                    {{ contact.processing ? 'Sending…' : 'Send message' }} <Send :size="17" />
                </button>
                <p v-if="sent" role="status"><CheckCircle2 :size="19" /> Thanks! Your message is in my inbox.</p>
            </form>
        </div>
    </section>
</template>
