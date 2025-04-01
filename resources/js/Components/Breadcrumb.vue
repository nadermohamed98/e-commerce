<script setup>
import { computed } from 'vue';
import { useRoute, RouterLink } from 'vue-router';

const route = useRoute();

const breadcrumbs = computed(() => {
    const paths = route.path.split('/').filter(path => path);
    const crumbs = [];

    let fullPath = '';
    paths.forEach((path, index) => {
        fullPath += `/${path}`;
        crumbs.push({
            title: path.charAt(0).toUpperCase() + path.slice(1).replace(/-/g, ' '),
            to: fullPath,
            isLast: index === paths.length - 1
        });
    });

    return crumbs;
});
</script>

<template>
    <div class="flex items-center text-sm text-[#5A4634] mb-4">
        <a href="/" class="text-[#C2A08C] hover:underline">Home</a>

        <span v-for="(crumb, index) in breadcrumbs" :key="index" class="flex items-center">
            <span class="mx-2">/</span>
            <a v-if="!crumb.isLast" :href="crumb.to" class="text-[#C2A08C] hover:underline">
                {{ crumb.title }}
            </a>
            <span v-else class="text-[#5A4634]">
                {{ crumb.title }}
            </span>
        </span>
    </div>
</template>