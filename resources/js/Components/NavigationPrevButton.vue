<script setup>

const props = defineProps({
    showNavigation: {
        type: Boolean,
        default: false
    },
    currentSlide: Number,
    slidesToShow: Number,
    productsLength: Number
})

const emit = defineEmits(['update:currentSlide']);

const nextSlide = () => {
    if (props.currentSlide < props.productsLength - props.slidesToShow) {
        emit('update:currentSlide',props.currentSlide + 1);
    }
}

</script>

<template>
    <button v-if="showNavigation" @click="nextSlide"
        class="absolute right-0 top-1/2 -translate-y-1/2 bg-white p-2 rounded-full shadow-md hover:bg-[#E8D8C1]">
        <svg class="w-6 h-6 text-[#5A4634]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
    </button>
</template>