<script setup>
import { useRoute } from 'vue-router';
import NavLink from '@/Components/NavLink.vue'
import { ref } from 'vue';

defineProps({
    brandName: {
        type: String,
        default: "Exclusive"
    },
    navLinks: {
        type: Array,
    }
})

const isClearSearch = ref(false);
const searchInput = ref('');
const route = useRoute();
const isActiveLink = (currentRoute) => {
    return route.path === currentRoute;
}
const showClearSearch = () => {
    if (searchInput.value.length > 0) {
        isClearSearch.value = true;
    } else {
        isClearSearch.value = false;
    }
}
const clearSearch = () => {
    searchInput.value = '';
    isClearSearch.value = false;
}
</script>

<template>
    <nav class="w-full">
        <!-- Navbar -->
        <div class="flex items-center justify-between px-6 py-4 bg-light-beige shadow-md">
            <!-- Brand Name (Left) -->
            <div class="flex-1">
                <span class="text-2xl font-bold text-dark-brown">
                    <a href="/">{{ brandName }}</a>
                </span>
            </div>

            <!-- Navigation Links (Center) -->
            <ul class="flex-1 flex justify-center space-x-6 text-dark-brown">
                <li v-for="navLink in navLinks" :key="navLink.title">
                    <NavLink :href="navLink.link" :active="isActiveLink(navLink.link)"
                        class="hover:text-beige-brown font-medium">
                        {{ navLink.title }}
                    </NavLink>
                </li>
            </ul>

            <!-- Search Bar & Icons (Right) -->
            <div class="flex-1 flex justify-end items-center space-x-6">
                <!-- Search Bar -->
                <div
                    class="hidden md:flex items-center border border-2 border-[#5A4634] rounded-md px-3 py-2 w-64 bg-[#E8D6C1]">
                    <input type="text" placeholder="What are you looking for?" @keyup="showClearSearch"
                        v-model="searchInput"
                        class="border-0 outline-none bg-[#E8D6C1] text-sm w-full px-2 text-black placeholder:text-[#5A4634] focus:ring-0">
                    <button v-if="isClearSearch" @click="clearSearch"
                        class="flex items-center justify-center w-6 h-5 p-1 rounded-full bg-[#5A4634] text-[#E8D6C1] mr-2 hover:bg-[#C2A08C] hover:text-[#5A4634] transition-colors duration-300">x</button>
                    <svg class="w-5 h-5 text-dark-brown cursor-pointer" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 15l5 5m-5-5a7 7 0 1 0-2.2 2.2">
                        </path>
                    </svg>
                </div>

                <!-- Wishlist Icon -->
                <button>
                    <svg class="w-6 h-6 text-dark-brown hover:text-beige-brown" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 21l-1.5-1.32C5.4 15.36 2 12.28 2 8.5A5.5 5.5 0 0 1 12 5a5.5 5.5 0 0 1 10 3.5c0 3.78-3.4 6.86-8.5 11.18L12 21z">
                        </path>
                    </svg>
                </button>

                <!-- Cart Icon -->
                <button>
                    <svg class="w-6 h-6 text-dark-brown hover:text-beige-brown" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l1 7h12l1-7h2"></path>
                        <circle cx="10" cy="21" r="1"></circle>
                        <circle cx="18" cy="21" r="1"></circle>
                    </svg>
                </button>
            </div>
        </div>
    </nav>
</template>

<style>
.bg-light-beige {
    background-color: #E8D6C1;
    /* Light Beige */
}

.text-dark-brown {
    color: #5A4634;
    /* Dark Brown */
}

.hover\:text-beige-brown:hover {
    color: #C2A08C;
    /* Beige Brown */
}

.border-dark-brown {
    border-color: #5A4634;
    /* Dark Brown */
}
</style>
