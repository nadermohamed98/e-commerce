<script setup>
import axios from 'axios';
import { onMounted, ref } from 'vue'

const categories = ref([]);

onMounted(async() => {
    try {
        const response = await axios.get('http://127.0.0.1:8000/api/categories');
        categories.value = response.data.data;
    } catch (error) {
        console.log('Error Fetching Categories');
    }
});

const scrollLeft = () => {
    const container = document.querySelector('.overflow-x-auto')
    container.scrollBy({ left: -200, behavior: 'smooth' })
}

const scrollRight = () => {
    const container = document.querySelector('.overflow-x-auto')
    container.scrollBy({ left: 200, behavior: 'smooth' })
}
</script>

<template>
    <div class="px-4 py-8 bg-white">
        <h2 class="text-4xl font-bold text-[#5A4634] mb-6">Browse By Category</h2>

        <div class="relative">
            <!-- Slider Track -->
            <div class="flex overflow-x-auto pb-4 scrollbar-hide space-x-4">
                <!-- Category Cards -->
                <div v-for="(category, index) in categories" :key="index" class="flex-shrink-0 w-36">
                    <a :href="`${'/shop/'+category.slug}`"
                        class="block border border-[#C2A08C] rounded-lg p-4 text-center hover:bg-[#E8D8C1] transition-colors">
                        <div class="h-16 w-16 mx-auto mb-3 flex items-center justify-center">
                            <img :src="category.image" :alt="category.name" class="max-h-full max-w-full">
                        </div>
                        <h3 class="text-[#5A4634] font-medium">{{ category.name }}</h3>
                        <p class="text-xs text-[#5A4634] mt-1">{{ category.count }} items</p>
                    </a>
                </div>
            </div>

            <!-- Navigation Arrows -->
            <button @click="scrollLeft"
                class="absolute left-0 top-1/2 -translate-y-1/2 bg-white p-2 rounded-full shadow-md hover:bg-[#E8D8C1] hidden md:block">
                <svg class="w-6 h-6 text-[#5A4634]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button @click="scrollRight"
                class="absolute right-0 top-1/2 -translate-y-1/2 bg-white p-2 rounded-full shadow-md hover:bg-[#E8D8C1] hidden md:block">
                <svg class="w-6 h-6 text-[#5A4634]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>
    </div>
</template>

<style scoped>
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>