<script></script>

<template>
    <div class="py-8">
        <div class="bg-[#E8D6C1] h-6 w-1/4 animate-pulse rounded mb-6"></div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
            <div v-for="n in 5" :key="n" class="text-center">
                <div class="bg-[#E8D6C1] h-16 w-16 mx-auto animate-pulse rounded-full mb-2"></div>
                <div class="bg-[#E8D6C1] h-4 w-3/4 mx-auto animate-pulse rounded"></div>
            </div>
        </div>
    </div>
</template>