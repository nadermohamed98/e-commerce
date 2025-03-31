<script setup>

defineProps({
    icon: String,
    title: String,
    subTitle: String
});
</script>

<template>
    <div class="bg-white p-6 rounded-lg shadow-sm flex items-start">
        <img :src="icon" alt="">
        <div class="ml-4 mt-4">
            <h3 class="text-lg font-bold text-[#5A4634] mb-1">{{ title }}</h3>
            <p class="text-sm text-[#5A4634]">{{ subTitle }}</p>
        </div>
    </div>
</template>

<style scoped>
/* Optional hover effect */
.bg-white:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    transition: all 0.2s ease;
}
</style>