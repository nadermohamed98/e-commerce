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
import ProductCardSkeleton from '@/Components/Skeleton/ProductCardSkeleton.vue';
import CategoryCardSkeleton from '@/Components/Skeleton/CategoryCardSkeleton.vue';
import WidgetCardSkeleton from '@/Components/Skeleton/WidgetCardSkeleton.vue';
import BannerSkeleton from '@/Components/Skeleton/BannerSkeleton.vue';
import Breadcrumb from '@/Components/Breadcrumb.vue';

// Separate Isloading states
const headerIsLoading = ref(true);
const productsIsLoading = ref(true);
const categoriesIsLoading = ref(true);
const bestSellingIsLoading = ref(true);
const newArrivalsIsLoading = ref(true);

const headerData = ref({});
const productsData = ref([]);
const bestSellingProductsData = ref([]);
const newArrivalProductsData = ref([]);


const fetchHeaderData = async() => {
    try {
        const response = await axios.get('/api/header');
        headerData.value = response.data;
    } catch (error) {
        console.log('Error Fetching Header');
    }finally{
        headerIsLoading.value = false;
    }
}

const fetchProductData = async() => {
    try {
        const response = await axios.get('/api/products');
        productsData.value = response.data.data;
    } catch (error) {
        console.log('Error Fetching Products');
    }finally{
        productsIsLoading.value = false;
    }
}

const fetchCategoriesData = async() => {
    try {
        const response = await axios.get('/api/categories');
        categoriesData.value = response.data.data;
    } catch (error) {
        console.log('Error Fetching Products');
    }finally{
        categoriesIsLoading.value = false;
    }
}

const fetchBestSellingProductData = async() => {
    try {
        const response = await axios.get('/api/products?sort=best_selling');
        bestSellingProductsData.value = response.data.data;
    } catch (error) {
        console.log('Error Fetching Products');
    }finally{
        bestSellingIsLoading.value = false;
    }
}

const fetchNewArrivalProductData = async() => {
    try {
        const response = await axios.get('/api/products?sort=new_arrivals');
        newArrivalProductsData.value = response.data.data;
    } catch (error) {
        console.log('Error Fetching Products');
    }finally{
        newArrivalsIsLoading.value = false;
    }
}

onMounted(() => {
    fetchHeaderData();
    fetchProductData();
    fetchCategoriesData();
    fetchBestSellingProductData();
    fetchNewArrivalProductData();
});
</script>

<template>

    <Head title="Home" />

    <!-- Header Sections -->
    <SupportingNavBar :msg="headerData?.data?.supporting_menu_title" :coupon="headerData?.data?.coupon" />
    <NavBar :brandName="headerData?.data?.brand_name" :navLinks="headerData?.data?.links" />
    <MainMenu />

    <div class="max-w-7xl mx-auto px-4">        
        <!-- Featured Products -->
        <div>
            <hr />
            <ProductCardSkeleton v-if="productsIsLoading" />
            <HomeProducts v-else :products="productsData" sectionTitle="Featured Products" :viewAllProducts="true" />
        </div>

        <!-- Categories -->
        <div>
            <hr />
            <CategoryCardSkeleton  v-if="categoriesIsLoading"/>
            <HomeCategories v-else />
        </div>

        <!-- Best Selling Products -->
        <div>
            <hr />
            <ProductCardSkeleton v-if="bestSellingIsLoading" />
            <HomeProducts v-else :products="bestSellingProductsData" sectionTitle="Best Selling Products" />
        </div>

        <!-- Banner -->
        <div>
            <hr />
            <BannerSkeleton v-if="headerIsLoading"/>
            <div v-else class="text-center m-5">
                <img src="@/Assets/imgs/home-panner.png" class="m-5" alt="">
            </div>
        </div>

        <!-- New Arrivals -->
        <div>
            <hr />
            <ProductCardSkeleton v-if="newArrivalsIsLoading" />
            <HomeProducts v-else :products="newArrivalProductsData" sectionTitle="New Arrivals" />
        </div>
    </div>

    <!-- Widgets -->
    <div>
        <hr />
        <WidgetCardSkeleton v-if="headerIsLoading"/>
        <HomeWidgets v-else />
    </div>

    <!-- Footer -->
    <Footer :brandName="headerData?.data?.brand_name" />
</template>