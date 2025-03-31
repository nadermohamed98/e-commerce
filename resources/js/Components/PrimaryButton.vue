<script setup>

defineProps({
    title: String,
    href: String
})
</script>

<template>
    
    <div class="text-center mt-6">
        <a href="/shop"
            class="inline-flex items-center px-6 py-3 border border-[#5A4634] text-[#5A4634] font-medium rounded-md hover:bg-[#5A4634] hover:text-white transition-colors">
            {{ title }}
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
        </a>
    </div>

</template>
