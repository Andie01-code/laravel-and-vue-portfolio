<script setup>
import { reactive, ref } from 'vue';

const name = 'ANDIE';
const role = 'Full-Stack Developer';
const profileImage = '/images/profile/andie-workshop.webp';
const whatsappUrl = 'https://wa.me/254797599048?text=Hello%20Andie%2C%20I%20saw%20your%20portfolio.';

const socialLinks = [
    { name: 'GitHub', url: 'https://github.com/Andie01-code' },
    { name: 'LinkedIn', url: 'https://www.linkedin.com/in/andrew-kariuki01' },
    { name: 'Instagram', url: 'https://www.instagram.com/andie.dev.1' },
];

const contactForm = reactive({
    name: '',
    email: '',
    message: '',
});
const sendingMessage = ref(false);
const contactStatus = ref('');
const contactError = ref('');

async function submitContactForm() {
    contactStatus.value = '';
    contactError.value = '';
    sendingMessage.value = true;

    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        if (!csrfToken) {
            contactError.value = 'The page security token is missing. Refresh and try again.';
            return;
        }

        const response = await fetch('/contact', {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify(contactForm),
        });
        const result = await response.json();

        if (!response.ok) {
            const firstValidationError = result.errors
                ? Object.values(result.errors).flat()[0]
                : null;
            contactError.value = firstValidationError
                || result.message
                || 'Your message could not be sent. Please try WhatsApp instead.';
            return;
        }

        contactStatus.value = result.message;
        Object.assign(contactForm, { name: '', email: '', message: '' });
    } catch {
        contactError.value = 'Could not reach the server. Please try WhatsApp instead.';
    } finally {
        sendingMessage.value = false;
    }
}

const focusAreas = [
    {
        title: 'Full-Stack Development',
        description: 'Building web applications and practical digital solutions.',
    },
    {
        title: 'Desktop Applications',
        description: 'Creating Java applications connected to databases.',
    },
    {
        title: 'Graphic Design',
        description: 'Developing visual identities, posters, and promotional graphics.',
    },
    {
        title: 'IT Support',
        description: 'Troubleshooting hardware and software and helping users with technology.',
    },
];

const softwareProjects = [
    {
        title: 'Student Management System',
        description: 'Manages student records with database connectivity and CRUD operations.',
        technologies: ['Java', 'MySQL'],
        image: '/images/projects/student-management-login.jpg',
        imageAlt: 'Login form for the Student Management System',
    },
    {
        title: 'Library Management System',
        description: 'A Java application for managing library records and books.',
        technologies: ['Java'],
        image: '/images/projects/library-management-book.jpg',
        imageAlt: 'Book entry form in the Library Management System',
    },
    {
        title: 'Point of Sale System',
        description: 'Supports sales and transaction management for retail workflows.',
        technologies: ['Java', 'MySQL'],
        image: '/images/projects/pos-system-sales-screen.jpg',
        imageAlt: 'Sales and checkout screen for the Point of Sale System',
    },
    {
        title: 'Personal Portfolio',
        status: 'In progress',
        description: 'This site, being built with Laravel and Vue to present my work and experience.',
        technologies: ['Laravel', 'Vue', 'Vite'],
    },
];

const designWork = [
    {
        title: 'Kern PixelLab Logo',
        category: 'Brand identity',
        description: 'A logo design for Kern PixelLab.',
        image: '/images/design/Kern%20PixelLab%20Logo.png',
        imageAlt: 'Kern PixelLab graphic design logo',
    },
    {
        title: 'Church Cross Over Service',
        category: 'Event poster',
        description: 'An event poster for P.C.E.A Miguta Church.',
        image: '/images/design/church%20christmas%20poster.jpg',
        imageAlt: 'Cross Over Service event poster for P.C.E.A Miguta Church',
    },
    {
        title: 'Church Thank You Poster',
        category: 'Community design',
        description: 'A thank-you poster created for the P.C.E.A Miguta Church community.',
        image: '/images/design/client.jpg',
        imageAlt: 'Thank-you poster for the P.C.E.A Miguta Church community',
    },
    {
        title: 'Season’s Greetings',
        category: 'Brand promotion',
        description: 'A seasonal greeting design for Kern PixelLab.',
        image: '/images/design/kern%20season%20greetings-Recovered.jpg',
        imageAlt: 'Kern PixelLab season’s greetings poster',
    },
    {
        title: 'Nyama Choma Fest',
        category: 'Food event promotion',
        description: 'A promotional poster for a Nyama Choma event.',
        image: '/images/design/goate%20eater%20tf.jpg',
        imageAlt: 'Nyama Choma Fest promotional poster',
    },
    {
        title: 'Maries Munch House',
        category: 'Food promotion',
        description: 'A menu and delivery promotion for Maries Munch House.',
        image: '/images/design/darequest-safari-poster.webp',
        imageAlt: 'Maries Munch House menu and delivery promotional poster',
    },
];

const supportServices = [
    'Laptop and desktop troubleshooting',
    'Operating system installation and software configuration',
    'Phone diagnostics, flashing, and unlocking',
    'Computer hardware maintenance',
    'Software troubleshooting and technical customer support',
];

const explorations = [
    {
        title: 'JavaFX Student Registration System',
        status: 'Concept',
        technologies: ['JavaFX', 'JDBC', 'MySQL'],
    },
    {
        title: 'Electronics POS',
        status: 'Concept',
        technologies: ['Java', 'MySQL'],
    },
    {
        title: 'Smart Pay Property Management',
        status: 'Concept',
        technologies: ['Java'],
    },
    {
        title: 'Darequest Adventures Platform',
        status: 'Proposed',
        technologies: ['React', 'Laravel', 'MySQL'],
    },
];
</script>

<template>
    <header class="border-b border-white/10 bg-charcoal">
        <nav
            class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-6 py-5"
            aria-label="Main navigation"
        >
            <a href="#" class="text-lg font-bold tracking-tight text-soft-white">ANDIE</a>
            <div class="flex flex-wrap gap-x-5 gap-y-2 text-sm font-medium text-soft-white/70">
                <a href="#about" class="transition hover:text-vibrant-orange">About</a>
                <a href="#projects" class="transition hover:text-vibrant-orange">Projects</a>
                <a href="#design" class="transition hover:text-vibrant-orange">Design</a>
                <a href="#support" class="transition hover:text-vibrant-orange">IT Support</a>
                <a href="#contact" class="transition hover:text-vibrant-orange">Contact</a>
            </div>
        </nav>
    </header>

    <main class="min-h-screen bg-matte-black text-soft-white">
        <section class="mx-auto grid min-h-[85vh] max-w-6xl items-center gap-12 px-6 py-24 lg:grid-cols-[minmax(0,1.4fr)_minmax(16rem,0.6fr)]">
            <div class="max-w-3xl">
                <p class="mb-6 inline-flex rounded-full border border-warm-brown/60 bg-deep-brown px-4 py-2 text-sm font-medium text-soft-white">
                    Applied Computer Science student
                </p>

                <h1 class="text-5xl font-semibold tracking-tight sm:text-7xl">
                    Hi, I'm <span class="text-vibrant-orange">{{ name }}</span>.
                </h1>

                <p class="mt-6 text-xl font-medium text-soft-white/80 sm:text-2xl">
                    {{ role }} <span aria-hidden="true">·</span> Graphic Designer
                    <span aria-hidden="true">·</span> IT Support
                </p>

                <p class="mt-6 max-w-2xl text-lg leading-8 text-soft-white/70">
                    I enjoy building practical digital solutions, solving technical problems, and
                    turning ideas into functional applications. My experience spans software
                    development, troubleshooting, hardware maintenance, digital design, and
                    technology sales.
                </p>

                <p class="mt-8 text-sm font-medium uppercase tracking-[0.2em] text-warm-brown">
                    Building thoughtful web experiences.
                </p>

                <a
                    href="#projects"
                    class="mt-8 inline-flex rounded-full bg-vibrant-orange px-6 py-3 text-sm font-semibold text-matte-black transition hover:bg-burnt-orange focus:outline-none focus:ring-2 focus:ring-vibrant-orange focus:ring-offset-2 focus:ring-offset-matte-black"
                >
                    Explore my work
                </a>
            </div>

            <div class="mx-auto w-full max-w-sm">
                <img
                    :src="profileImage"
                    alt="Portrait of Andie in a computer workshop"
                    class="h-auto w-full drop-shadow-2xl"
                    fetchpriority="high"
                >
            </div>
        </section>

        <section id="about" class="border-t border-white/10 bg-charcoal">
            <div class="mx-auto max-w-6xl px-6 py-24">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-vibrant-orange">
                    About me
                </p>
                <h2 class="mt-4 max-w-2xl text-3xl font-semibold tracking-tight sm:text-4xl">
                    Curious about technology, focused on useful solutions.
                </h2>
                <p class="mt-6 max-w-3xl text-lg leading-8 text-soft-white/70">
                    I'm an Applied Computer Science student and aspiring full-stack developer. I
                    bring together software development, IT support, hardware maintenance, graphic
                    design, and technology sales, and enjoy learning by solving real problems.
                </p>

                <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <article
                        v-for="area in focusAreas"
                        :key="area.title"
                        class="rounded-2xl border border-warm-brown/40 bg-matte-black p-6"
                    >
                        <h3 class="text-lg font-semibold">{{ area.title }}</h3>
                        <p class="mt-3 leading-7 text-soft-white/70">{{ area.description }}</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="projects" class="border-t border-white/10 bg-matte-black">
            <div class="mx-auto max-w-6xl px-6 py-24">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-vibrant-orange">
                    Software development
                </p>
                <h2 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">
                    Selected projects
                </h2>

                <div class="mt-10 grid gap-6 sm:grid-cols-2">
                    <article
                        v-for="project in softwareProjects"
                        :key="project.title"
                        class="rounded-2xl border border-white/10 bg-charcoal p-7 shadow-sm"
                    >
                        <img
                            v-if="project.image"
                            :src="project.image"
                            :alt="project.imageAlt"
                            class="mb-6 aspect-[4/3] w-full rounded-xl bg-matte-black object-contain"
                            loading="lazy"
                        >
                        <p v-if="project.status" class="text-sm font-medium text-vibrant-orange">
                            {{ project.status }}
                        </p>
                        <h3 class="mt-3 text-xl font-semibold">{{ project.title }}</h3>
                        <p class="mt-3 leading-7 text-soft-white/70">{{ project.description }}</p>
                        <ul class="mt-6 flex flex-wrap gap-2" aria-label="Technologies used">
                            <li
                                v-for="technology in project.technologies"
                                :key="technology"
                                class="rounded-full bg-deep-brown px-3 py-1 text-sm text-soft-white"
                            >
                                {{ technology }}
                            </li>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <section id="design" class="border-t border-white/10 bg-charcoal">
            <div class="mx-auto max-w-6xl px-6 py-24">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-vibrant-orange">
                    Graphic design
                </p>
                <h2 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">
                    Selected design work
                </h2>
                <p class="mt-4 max-w-2xl leading-7 text-soft-white/70">
                    A selection of brand identity, event, and promotional designs.
                </p>

                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <article
                        v-for="item in designWork"
                        :key="item.title"
                        class="rounded-2xl border border-warm-brown/40 bg-matte-black p-6"
                    >
                        <img
                            :src="item.image"
                            :alt="item.imageAlt"
                            class="aspect-[4/3] w-full rounded-xl bg-charcoal object-contain"
                            loading="lazy"
                        >
                        <p class="mt-5 text-xs font-semibold uppercase tracking-[0.16em] text-vibrant-orange">
                            {{ item.category }}
                        </p>
                        <h3 class="mt-2 text-lg font-semibold">{{ item.title }}</h3>
                        <p class="mt-3 leading-7 text-soft-white/70">{{ item.description }}</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="support" class="border-t border-white/10 bg-matte-black">
            <div class="mx-auto max-w-6xl px-6 py-24">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-vibrant-orange">
                    IT & technical support
                </p>
                <h2 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">
                    Practical help with technology
                </h2>
                <ul class="mt-8 grid gap-4 sm:grid-cols-2">
                    <li
                        v-for="service in supportServices"
                        :key="service"
                        class="rounded-xl border border-white/10 bg-charcoal p-5 text-soft-white/80"
                    >
                        {{ service }}
                    </li>
                </ul>
            </div>
        </section>

        <section class="border-t border-white/10 bg-charcoal">
            <div class="mx-auto max-w-6xl px-6 py-24">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-vibrant-orange">
                    Ideas in development
                </p>
                <h2 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">
                    Concepts & explorations
                </h2>
                <p class="mt-4 max-w-2xl leading-7 text-soft-white/70">
                    These are concepts or proposed applications, listed separately from completed
                    projects.
                </p>

                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <article
                        v-for="item in explorations"
                        :key="item.title"
                        class="rounded-2xl border border-warm-brown/40 bg-matte-black p-6"
                    >
                        <p class="text-sm font-medium text-warm-brown">{{ item.status }}</p>
                        <h3 class="mt-3 text-lg font-semibold">{{ item.title }}</h3>
                        <ul class="mt-5 flex flex-wrap gap-2" aria-label="Planned technologies">
                            <li
                                v-for="technology in item.technologies"
                                :key="technology"
                                class="rounded-full bg-deep-brown px-3 py-1 text-sm text-soft-white"
                            >
                                {{ technology }}
                            </li>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <section id="contact" class="border-t border-white/10 bg-matte-black">
            <div class="mx-auto grid max-w-6xl gap-12 px-6 py-24 lg:grid-cols-2">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-vibrant-orange">
                        Get in touch
                    </p>
                    <h2 class="mt-4 text-3xl font-semibold tracking-tight sm:text-4xl">
                        Let’s talk about your next idea.
                    </h2>
                    <p class="mt-5 max-w-xl leading-7 text-soft-white/70">
                        Send me a message or reach out through one of my social profiles.
                    </p>

                    <a
                        :href="whatsappUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-8 inline-flex rounded-full bg-vibrant-orange px-6 py-3 text-sm font-semibold text-matte-black transition hover:bg-burnt-orange focus:outline-none focus:ring-2 focus:ring-vibrant-orange focus:ring-offset-2 focus:ring-offset-matte-black"
                    >
                        Message me on WhatsApp
                    </a>

                    <nav class="mt-8 flex flex-wrap gap-x-6 gap-y-3" aria-label="Social profiles">
                        <a
                            v-for="link in socialLinks"
                            :key="link.name"
                            :href="link.url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="font-medium text-soft-white/80 underline decoration-warm-brown underline-offset-4 transition hover:text-vibrant-orange"
                        >
                            {{ link.name }}
                        </a>
                    </nav>
                </div>

                <form
                    class="rounded-2xl border border-white/10 bg-charcoal p-6 sm:p-8"
                    @submit.prevent="submitContactForm"
                >
                    <div class="grid gap-5">
                        <div>
                            <label for="contact-name" class="mb-2 block text-sm font-medium">
                                Your name
                            </label>
                            <input
                                id="contact-name"
                                v-model="contactForm.name"
                                name="name"
                                type="text"
                                autocomplete="name"
                                maxlength="100"
                                required
                                class="w-full rounded-lg border border-white/15 bg-matte-black px-4 py-3 text-soft-white outline-none transition placeholder:text-soft-white/40 focus:border-vibrant-orange focus:ring-2 focus:ring-vibrant-orange/30"
                            >
                        </div>

                        <div>
                            <label for="contact-email" class="mb-2 block text-sm font-medium">
                                Your email
                            </label>
                            <input
                                id="contact-email"
                                v-model="contactForm.email"
                                name="email"
                                type="email"
                                autocomplete="email"
                                maxlength="254"
                                required
                                class="w-full rounded-lg border border-white/15 bg-matte-black px-4 py-3 text-soft-white outline-none transition placeholder:text-soft-white/40 focus:border-vibrant-orange focus:ring-2 focus:ring-vibrant-orange/30"
                            >
                        </div>

                        <div>
                            <label for="contact-message" class="mb-2 block text-sm font-medium">
                                Message
                            </label>
                            <textarea
                                id="contact-message"
                                v-model="contactForm.message"
                                name="message"
                                rows="5"
                                minlength="10"
                                maxlength="5000"
                                required
                                class="w-full resize-y rounded-lg border border-white/15 bg-matte-black px-4 py-3 text-soft-white outline-none transition placeholder:text-soft-white/40 focus:border-vibrant-orange focus:ring-2 focus:ring-vibrant-orange/30"
                            ></textarea>
                        </div>
                    </div>

                    <p v-if="contactStatus" class="mt-5 text-sm text-vibrant-orange" role="status">
                        {{ contactStatus }}
                    </p>
                    <p v-if="contactError" class="mt-5 text-sm text-amber-300" role="alert">
                        {{ contactError }}
                    </p>

                    <button
                        type="submit"
                        :disabled="sendingMessage"
                        class="mt-6 inline-flex rounded-full bg-vibrant-orange px-6 py-3 text-sm font-semibold text-matte-black transition hover:bg-burnt-orange focus:outline-none focus:ring-2 focus:ring-vibrant-orange focus:ring-offset-2 focus:ring-offset-charcoal disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        {{ sendingMessage ? 'Sending…' : 'Send message' }}
                    </button>
                </form>
            </div>
        </section>
    </main>
</template>