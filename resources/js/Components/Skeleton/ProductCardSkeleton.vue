<script></script>
<template>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 py-8">
        <div v-for="n in 4" :key="n" class="border border-[#E8D6C1] rounded-lg p-4">
            <div class="bg-[#E8D6C1] h-48 w-full animate-pulse rounded"></div>
            <div class="mt-4 space-y-2">
                <div class="bg-[#E8D6C1] h-4 w-3/4 animate-pulse rounded"></div>
                <div class="bg-[#E8D6C1] h-4 w-1/2 animate-pulse rounded"></div>
                <div class="bg-[#E8D6C1] h-8 w-full animate-pulse rounded mt-4"></div>
            </div>
        </div>
    </div>
</template>