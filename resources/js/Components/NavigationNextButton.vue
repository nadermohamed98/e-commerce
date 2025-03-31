<script setup>

const props = defineProps({
    showNavigation: {
        type: Boolean,
        default: false
    },
    currentSlide: Number
})

const prevSlide = () => {
    if (props.currentSlide > 0) {
        emit('update:currentSlide',props.currentSlide - 1);
    }
}

const emit = defineEmits(['update:currentSlide']);

</script>

<template>
    <button v-if="showNavigation" @click="prevSlide"
        class="absolute left-0 top-1/2 -translate-y-1/2 bg-white p-2 rounded-full shadow-md hover:bg-[#E8D8C1]">
        <svg class="w-6 h-6 text-[#5A4634]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
    </button>
</template>