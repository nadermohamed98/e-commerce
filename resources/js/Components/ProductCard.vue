<script setup>
import axios from 'axios';


const props = defineProps({
    product: Object
});

const toggleFavorite = async (id) => {
    try {
        if(!props.product.is_favorite){
            const response = await axios.post(`http://127.0.0.1:8000/api/products/${id}/favorite`,[]);
        }else{
            const response = await axios.delete(`http://127.0.0.1:8000/api/products/${id}/favorite`,[]);
        }
        props.product.is_favorite = !props.product.is_favorite
    } catch (error) {
        console.error('error :',error);
    }
}

const addToCart = (id) => {
    // Add your cart logic here
    console.log('Added to cart:', props.product.name)
}

</script>

<template>
    <div :key="product.id" class="flex-shrink-0 w-full sm:w-1/2 md:w-1/3 lg:w-1/4 px-3">
        <div class="border border-[#C2A08C] rounded-lg p-4 h-full flex flex-col">
            <!-- Product Image with Labels -->
            <div class="relative mb-4 overflow-hidden">
                <div class="relative pt-[100%]"> <!-- Aspect ratio container -->
                    <img :src="product.image" :alt="product.name"
                        class="absolute top-0 left-0 w-full h-full object-contain transition-transform duration-300 hover:scale-105">
                </div>

                <!-- Discount/New Arrival Badge -->
                <div v-if="product.discount || product.isNew"
                    class="absolute top-2 left-2 bg-[#5A4634] text-white text-xs px-2 py-1 rounded-full">
                    {{ product.discount ? `${product.discount}% OFF` : 'New Arrival' }}
                </div>

                <!-- Favorite Button -->
                <button @click="toggleFavorite(product.id)"
                    class="absolute top-2 right-2 p-2 bg-white rounded-full shadow-md">
                    <svg class="w-5 h-5"
                        :class="{ 'text-red-500': product.is_favorite, 'text-gray-400': !product.is_favorite }"
                        fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
                            clip-rule="evenodd" />
                    </svg>
                </button>
            </div>

            <!-- Product Info -->
            <div class="flex-grow">
                <h3 class="text-lg font-semibold text-[#5A4634]">{{ product.name }}</h3>

                <!-- Rating -->
                <div class="flex items-center my-2">
                    <div class="flex">
                        <svg v-for="star in 5" :key="star" class="w-4 h-4"
                            :class="star <= product.rating ? 'text-yellow-400' : 'text-gray-300'" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>
                    <span class="text-xs text-gray-500 ml-1">({{ product.review_count }})</span>
                </div>

                <!-- Pricing -->
                <div class="mt-2">
                    <span class="text-lg font-bold text-[#5A4634]">${{ product.sale_price }}</span>
                    <span v-if="product.price" class="ml-2 text-sm text-gray-500 line-through">${{
                        product.price }}</span>
                </div>
            </div>

            <!-- Add to Cart Button -->
            <button @click="addToCart(product.id)"
                class="mt-4 w-full py-2 bg-[#5A4634] text-white rounded-md hover:bg-[#3d2e21] transition-colors">
                Add to Cart
            </button>
        </div>
    </div>
</template>