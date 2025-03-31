<script setup>
import SupportingNavBar from '@/Components/SupportingNavBar.vue';
import { Head } from '@inertiajs/vue3';
import NavBar from '@/Components/NavBar.vue';
import Footer from '@/Components/Footer.vue';
import MainMenu from '@/Components/MainMenu.vue';
import HomeProducts from '@/Components/HomeProducts.vue';
import HomeCategories from '@/Components/HomeCategories.vue';
import HomeWidgets from '@/Components/HomeWidgets.vue';
import axios from 'axios';
import { onMounted, ref } from 'vue';
import PulseLoader from 'vue-spinner/src/PulseLoader.vue';

const isLoading = ref(true);
const headerData = ref({});
const productsData = ref([]);
const bestSellingProductsData = ref([]);
const newArrivalProductsData = ref([]);

onMounted(async () => {
    try {
        const response = await axios.get('http://127.0.0.1:8000/api/header');
        headerData.value = response.data;

        const productResponse = await axios.get('http://127.0.0.1:8000/api/products'); // Added 'await'
        productsData.value = productResponse.data.data ?? [];

        const bestSellingProductResponse = await axios.get('http://127.0.0.1:8000/api/products?sort=best_selling'); // Added 'await'
        bestSellingProductsData.value = bestSellingProductResponse.data.data ?? [];

        const newArrivalProductResponse = await axios.get('http://127.0.0.1:8000/api/products?sort=new_arrivals'); // Added 'await'
        newArrivalProductsData.value = newArrivalProductResponse.data.data ?? [];
    } catch (error) {
        console.error('Error fetching data:', error);
    } finally {
        isLoading.value = false;
    }
});

</script>

<template>

    <Head title="Home" />
    <SupportingNavBar :msg="headerData?.data?.supporting_menu_title" :coupon="headerData?.data?.coupon" />
    <NavBar :brandName="headerData?.data?.brand_name" :navLinks="headerData?.data?.links" />
    <MainMenu />
    <div class="max-w-7xl mx-auto px-4">
        <PulseLoader v-if="isLoading" class="text-center" size="8px" color="#E8D6C1" />
        <div v-else>
            <hr />
            <HomeProducts :products="productsData" sectionTitle="Featured Products" :viewAllProducts="true" />
        </div>
        <PulseLoader v-if="isLoading" class="text-center" size="8px" color="#E8D6C1" />
        <div v-else>
            <hr />
            <HomeCategories />
        </div>
        <PulseLoader v-if="isLoading" class="text-center" size="8px" color="#E8D6C1" />
        <div v-else>
            <hr />
            <HomeProducts :products="bestSellingProductsData" sectionTitle="Best Selling Products" />
        </div>
        <PulseLoader v-if="isLoading" class="text-center" size="8px" color="#E8D6C1" />
        <div v-else class="text-center m-5">
            <hr />
            <img src="@/Assets/imgs/home-panner.png" class="m-5" alt="">
        </div>
        <PulseLoader v-if="isLoading" class="text-center" size="8px" color="#E8D6C1" />
        <div v-else>
            <hr />
            <HomeProducts :products="newArrivalProductsData" sectionTitle="New Arrivals" />
        </div>
    </div>
    <PulseLoader v-if="isLoading" class="text-center" size="8px" color="#E8D6C1" />
    <div v-else>
        <hr />
        <HomeWidgets />
    </div>
    <Footer :brandName="headerData?.data?.brand_name" />
</template>
