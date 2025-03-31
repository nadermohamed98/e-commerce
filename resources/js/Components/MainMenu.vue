<script setup>
import { ref, computed, onMounted } from 'vue'

const activeMenu = ref(1)
const hoveredItem = ref(1)

const menuItems = ref([
    {
        id: 1,
        title: "Furniture",
        children: [
            "Chairs",
            "Desks",
            "Beds & Tables"
        ],
        products: [
            { title: "Desk Chair", image: new URL("@/Assets/imgs/prod1.png", import.meta.url).href, label: "30% Off" },
            { title: "Studying Wooden Desk", image: new URL("@/Assets/imgs/prod5.png", import.meta.url).href, label: "New Arrival" }
        ],
        showBanner: true
    },
    {
        id: 2,
        title: "Electronics",
        children: [
            "Laptops",
            "Smart Phones", 
            "Accessories", 
            "Play Stations"
        ],
        products: [
            { title: "Mechanical Keyboard", image: new URL("@/Assets/imgs/prod3.png", import.meta.url).href, label: "20% Off" },
            { title: "PS4 Controller", image: new URL("@/Assets/imgs/prod4.png", import.meta.url).href, label: "15% Off" }
        ],
        showBanner: false
    },
    {
        id: 3,
        title: "Men's Fashion",
        showBanner: true
    },
    {
        id: 4,
        title: "Home & Lifestyle",
        showBanner: false
    },
    {
        id: 5,
        title: "Medicine",
        showBanner: false
    },
    {
        id: 6,
        title: "Sports & Outdoor",
        showBanner: false
    },
    {
        id: 7,
        title: "Baby's & Toys",
        showBanner: false
    },
    {
        id: 8,
        title: "Groceries & Pets",
        showBanner: false
    },
    {
        id: 9,
        title: "Health & Beauty",
        showBanner: false
    }
])

const activeMenuData = computed(() => {
    return menuItems.value.find(item => item.id === activeMenu.value) || {}
})

const openMenu = (menuId) => {
    activeMenu.value = menuId
    hoveredItem.value = menuId
}

const closeMenu = () => {
    const el = document.querySelector('.group:hover')
    if (!el) {
        activeMenu.value = 1
        hoveredItem.value = 1
    }
}

onMounted(() => {
    openMenu(1)
})
</script>

<template>
    <div class="flex min-h-[60vh] bg-white">
        <!-- Vertical Menu -->
        <div class="w-64 bg-[#E8D8C1] p-4">
            <ul class="space-y-2">
                <li v-for="item in menuItems" :key="item.id" class="group relative" @mouseenter="openMenu(item.id)">
                    <a href="#"
                        class="flex items-center justify-between p-3 text-[#5A4634] rounded-lg transition-colors"
                        :class="{
                            'bg-[#C2A08C] !text-white': hoveredItem === item.id,
                            'hover:bg-[#C2A08C] hover:text-white': hoveredItem !== item.id
                        }">
                        <span>{{ item.title }}</span>
                        <svg v-if="item.children" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Mega Menu Panel (Persistent Right Section) -->
        <div v-if="activeMenu" class="flex-1 bg-white p-6" @mouseleave="closeMenu">
            <div class="grid grid-cols-3 h-full">
                <!-- Categories Column -->
                <div class="bg-[#F5F5F5] p-6 rounded-lg">
                    <h3 class="text-lg font-semibold text-[#5A4634] mb-4">Categories</h3>
                    <ul class="space-y-3">
                        <li v-for="(child, index) in activeMenuData.children" :key="index">
                            <a href="#" class="block p-2 text-[#5A4634] hover:bg-[#E8D8C1] rounded transition-colors">
                                {{ child }}
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Featured Products -->
                <div class="col-span-2 p-6">
                    <h3 class="text-lg font-semibold text-[#5A4634] mb-4">Featured Products</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Product 1 -->
                        <div v-if="activeMenuData.products?.[0]" class="border border-[#C2A08C] rounded-lg p-4">
                            <div class="h-40 bg-gray-100 flex items-center justify-center mb-3">
                                <img :src="activeMenuData.products[0].image" :alt="activeMenuData.products[0].title"
                                    class="h-full object-contain">
                            </div>
                            <div class="bg-[#5A4634] text-white text-xs px-2 py-1 rounded-full inline-block">
                                {{ activeMenuData.products[0].label }}
                            </div>
                            <h4 class="text-[#5A4634] font-medium mt-2">{{ activeMenuData.products[0].title }}</h4>
                            <a href="#" class="text-[#C2A08C] text-sm flex items-center mt-1">
                                Shop Now
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>

                        <!-- Product 2 -->
                        <div v-if="activeMenuData.products?.[1]" class="border border-[#C2A08C] rounded-lg p-4">
                            <div class="h-40 bg-gray-100 flex items-center justify-center mb-3">
                                <img :src="activeMenuData.products[1].image" :alt="activeMenuData.products[1].title"
                                    class="h-full object-contain">
                            </div>
                            <div class="bg-[#5A4634] text-white text-xs px-2 py-1 rounded-full inline-block">
                                {{ activeMenuData.products[1].label }}
                            </div>
                            <h4 class="text-[#5A4634] font-medium mt-2">{{ activeMenuData.products[1].title }}</h4>
                            <a href="#" class="text-[#C2A08C] text-sm flex items-center mt-1">
                                Shop Now
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>

                        <!-- iPhone Banner -->
                        <div v-if="activeMenuData.showBanner"
                            class="col-span-2 bg-[#5A4634] text-white p-6 rounded-lg flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-lg">iPhone 14 Series</h3>
                                <p class="text-[#E8D8C1] mt-1">Up to 10% off Voucher</p>
                            </div>
                            <a href="#" class="text-white font-medium flex items-center">
                                Shop Now
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Smooth transitions */
.menu-enter-active,
.menu-leave-active {
    transition: all 0.3s ease;
}

.menu-enter-from,
.menu-leave-to {
    opacity: 0;
    transform: translateX(10px);
}
</style>