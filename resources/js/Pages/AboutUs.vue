<script setup>
import SupportingNavBar from '@/Components/SupportingNavBar.vue';
import NavBar from '@/Components/NavBar.vue';
import Footer from '@/Components/Footer.vue';
import { Head } from '@inertiajs/vue3';
import HomeWidgets from '@/Components/HomeWidgets.vue';
import WidgetCardSkeleton from '@/Components/Skeleton/WidgetCardSkeleton.vue';
import Breadcrumb from '@/Components/Breadcrumb.vue';
import axios from 'axios';
import { onMounted, ref } from 'vue';
// import Swiper from 'swiper';
// import { Swiper, SwiperSlide } from 'swiper/vue';
// import 'swiper/css';
// import 'swiper/css/pagination';


const headerData = ref({});
const headerIsLoading = ref(true);
const statsData = [
    {
        img: new URL('@/Assets/imgs/sales.png', import.meta.url).href,
        img_hover: new URL('@/Assets/imgs/sales-active.png', import.meta.url).href,
        title: 'Sellers active our site',
        amount: '10.5K'
    },
    {
        img: new URL('@/Assets/imgs/monthly.png', import.meta.url).href,
        img_hover: new URL('@/Assets/imgs/monthly-active.png', import.meta.url).href,
        title: 'Monthly Product Sale',
        amount: '33K'
    },
    {
        img: new URL('@/Assets/imgs/customer.png', import.meta.url).href,
        img_hover: new URL('@/Assets/imgs/customer-active.png', import.meta.url).href,
        title: 'Customer active in our site',
        amount: '45.5K'
    },
    {
        img: new URL('@/Assets/imgs/annual.png', import.meta.url).href,
        img_hover: new URL('@/Assets/imgs/annual-active.png', import.meta.url).href,
        title: 'Annual gross sale in our site',
        amount: '25K'
    },
];

const teamMembers = [
    {
        id: 1,
        name: 'Tom Cruise',
        position: 'Founder & Chairman',
        img: new URL('@/Assets/imgs/person1.png', import.meta.url).href,
    },
    {
        id: 2,
        name: 'Emma Watson',
        position: 'Managing Director',
        img: new URL('@/Assets/imgs/person2.png', import.meta.url).href,
    },
    {
        id: 3,
        name: 'Will Smith',
        position: 'Product Designer',
        img: new URL('@/Assets/imgs/person3.png', import.meta.url).href,
    },
];

const fetchHeaderData = async () => {
    try {
        const response = await axios.get('/api/header');
        headerData.value = response.data;
    } catch (error) {
        console.log('Error Fetching Header');
    } finally {
        headerIsLoading.value = false;
    }
}

onMounted(() => {
    fetchHeaderData();
});

</script>

<template>

    <Head title="About Us" />

    <SupportingNavBar :msg="headerData?.data?.supporting_menu_title" :coupon="headerData?.data?.coupon" />
    <NavBar :brandName="headerData?.data?.brand_name" :navLinks="headerData?.data?.links" />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Breadcrumb -->
        <Breadcrumb />
        
        <!-- Our Story Section -->
        <section class="mb-6">

            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Text Content (Left) -->
                <div class="lg:w-[48%] p-6 flex flex-col justify-center">
                    <h1 class="text-3xl font-bold mb-6 text-[#5A4634]">Our Story</h1>
                    <div class="space-y-4 text-lg text-[#5A4634]">
                        <p>Launched in 2015, Exclusive is South Asia's premier online shopping marketplace with an
                            active presence in Bangladesh. Supported by wide range of tailored marketing, data and
                            service solutions, Exclusive has 10,500 sellers and 300 brands and serves 3 millions
                            customers across the region.</p>
                        <p>Exclusive has more than 1 Million products to offer, growing at a very fast. Exclusive offers
                            a diverse assortment in categories ranging from consumer.</p>
                    </div>
                </div>

                <!-- Image (Right) -->
                <div class="lg:w-[48%] flex">
                    <img src="@/Assets/imgs/our-story.png" alt="Our Story"
                        class="w-full h-auto rounded-lg object-cover shadow-lg self-center"
                        style="min-height: 400px; max-height: 500px;">
                </div>
            </div>
        </section>

        <hr />
        <WidgetCardSkeleton v-if="headerIsLoading" />
        <!-- Stats Section -->
        <section v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mt-6 mb-6">
            <!-- Stat 1 -->
            <div v-for="statRow in statsData"
                class="block border border-[#C2A08C] text-[#5A4634] rounded-lg p-6 text-center hover:bg-[#5A4634] hover:text-white transition-colors duration-300 group relative">
                <!-- Default Image (shown initially) -->
                <div class="flex justify-center mb-4 p-4 group-hover:hidden">
                    <img class="mx-auto max-h-16" :src="statRow.img" :alt="statRow.title">
                </div>

                <!-- Hover Image (shown on hover) -->
                <div class="flex justify-center mb-4 p-4 hidden group-hover:block">
                    <img class="mx-auto max-h-16" :src="statRow.img_hover" :alt="statRow.title">
                </div>

                <p class="text-4xl font-bold mb-2 group-hover:scale-105 transition-transform duration-300">
                    {{ statRow.amount }}</p>
                <p class="group-hover:font-medium">{{ statRow.title }}</p>
            </div>

        </section>

        <hr />
        <!-- Team Section -->
        <WidgetCardSkeleton v-if="headerIsLoading" />
        <section v-else class="mb-16 p-8 rounded-lg bg-white">
            <h2 class="text-2xl font-bold mb-12 text-center text-[#5A4634]">Our Team</h2>

            <div class="flex flex-col md:flex-row justify-center items-stretch gap-8">
                <div v-for="person in teamMembers" class="flex-1 max-w-xs mx-auto md:mx-0">
                    <div class="text-center px-4 py-6 h-full">
                        <div
                            class="w-40 h-40 rounded-full mx-auto mb-6 overflow-hidden border-4 border-[#C2A08C] hover:border-[#5A4634] transition-colors duration-300">
                            <img :src="person.img" :alt="person.name"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                        </div>
                        <p class="font-bold text-xl text-[#5A4634] mb-2">{{ person.name }}</p>
                        <p class="text-[#5A4634] mb-4">{{ person.position }}</p>
                        <div class="flex justify-center space-x-4">
                            <a href="#"
                                class="text-[#5A4634] hover:text-[#C2A08C] transition-colors duration-300 transform hover:scale-125">
                                <i class="fab fa-linkedin-in text-lg"></i>
                            </a>
                            <a href="#"
                                class="text-[#5A4634] hover:text-[#C2A08C] transition-colors duration-300 transform hover:scale-125">
                                <i class="fab fa-twitter text-lg"></i>
                            </a>
                            <a href="#"
                                class="text-[#5A4634] hover:text-[#C2A08C] transition-colors duration-300 transform hover:scale-125">
                                <i class="fab fa-instagram text-lg"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- Widgets -->
    <div>
        <hr />
        <WidgetCardSkeleton v-if="headerIsLoading" />
        <HomeWidgets v-else />
    </div>

    <!-- Footer -->
    <Footer :brandName="headerData?.data?.brand_name" />
</template>
