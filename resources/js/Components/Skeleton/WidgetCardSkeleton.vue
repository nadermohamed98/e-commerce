<script></script>

<template>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 py-8 px-4 bg-[#E8D6C1]">
        <div v-for="n in 3" :key="n" class="bg-white p-6 rounded-lg">
            <div class="flex items-start">
                <div class="bg-[#E8D6C1] h-12 w-12 rounded-full mr-4"></div>
                <div class="flex-1 space-y-2">
                    <div class="bg-[#E8D6C1] h-5 w-3/4 animate-pulse rounded"></div>
                    <div class="bg-[#E8D6C1] h-4 w-full animate-pulse rounded"></div>
                </div>
            </div>
        </div>
    </div>
</template>