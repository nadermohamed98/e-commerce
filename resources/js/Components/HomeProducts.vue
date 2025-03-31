<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import ProductCard from './ProductCard.vue'
import NavigationNextButton from './NavigationNextButton.vue'
import NavigationPrevButton from './NavigationPrevButton.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'

const props = defineProps({
    products: {
        type: Array,
        default: () => []
    },
    sectionTitle: String,
    viewAllProducts: {
        type: Boolean,
        default: false
    },
    viewAllProductsButtonTitle:{
        type:String,
        default: 'View All Products'
    },
    viewAllProductsButtonHref:{
        type:String,
        default: '/shop'
    },
});

const currentSlide = ref(0)
const slidesToShow = ref(4)
const productsData = ref([]);
const productsLength = computed(() => productsData.value.length);

onMounted(async () => {
    window.addEventListener('resize', updateSlidesToShow)
    updateSlidesToShow()

    productsData.value = props.products;
    
    // console.log('props.products :',productsData.value);
})

onUnmounted(() => {
    window.removeEventListener('resize', updateSlidesToShow)
})


const showNavigation = computed(() => {
    return productsData.value.length > slidesToShow.value
})

const updateSlidesToShow = () => {
    const width = window.innerWidth
    if (width < 640) slidesToShow.value = 1
    else if (width < 768) slidesToShow.value = 2
    else if (width < 1024) slidesToShow.value = 3
    else slidesToShow.value = 4
}
</script>

<template>
    <div class="relative px-4 py-8 bg-white">
        <h2 class="text-4xl font-bold text-[#5A4634] mb-6">{{ sectionTitle }}</h2>

        <!-- Slider Container -->
        <div class="relative overflow-hidden">
            <!-- Slider Track -->
            <div class="flex transition-transform duration-300"
                :style="`transform: translateX(-${currentSlide * 100 / slidesToShow}%)`">
                <!-- Product Cards -->
                <ProductCard v-for="product in productsData" :product="product" />
            </div>

            <!-- Navigation Arrows -->
            <NavigationNextButton 
                :showNavigation="showNavigation" 
                :currentSlide="currentSlide" 
                @update:currentSlide="currentSlide = $event" 
            />
            <NavigationPrevButton 
                :showNavigation="showNavigation" 
                :currentSlide="currentSlide" 
                @update:currentSlide="currentSlide = $event" 
                :productsLength="productsLength" 
                :slidesToShow="slidesToShow" 
            />
        </div>

        <!-- View All Products Button -->
        <PrimaryButton v-if="viewAllProducts" :title="viewAllProductsButtonTitle" :href="viewAllProductsButtonHref" />
    </div>
</template>

<style scoped>
/* Custom scrollbar for product cards */
.product-card::-webkit-scrollbar {
    height: 4px;
}

.product-card::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.product-card::-webkit-scrollbar-thumb {
    background: #C2A08C;
    border-radius: 2px;
}

/* Additional smooth transitions */
.transition-all {
    transition-property: all;
}

.group:hover .transition-transform {
    transition-duration: 500ms;
}

/* Optional: Add a slight lift effect on card hover */
.group:hover div {
    transform: translateY(-4px);
}
</style>