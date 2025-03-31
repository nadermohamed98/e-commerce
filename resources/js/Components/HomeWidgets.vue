<script setup>
import HomeWidget from './HomeWidget.vue';

const widgets = [
    {
        icon: new URL('@/Assets/imgs/free-delivery.png',import.meta.url).href,
        title: 'FREE AND FAST DELIVERY',
        subTitle: 'Free delivery for all orders over $400'
    },
    {
        icon: new URL('@/Assets/imgs/customer-service.png',import.meta.url).href,
        title: '24/7 CUSTOMER SERVICE',
        subTitle: 'Thursday 24/7 customer support'
    },
    {
        icon: new URL('@/Assets/imgs/money-back.png',import.meta.url).href,
        title: 'MONEY BACK GUARANTEE',
        subTitle: 'We return money within 30 days'
    },
];
</script>

<template>
    <div class="bg-[#E8D8C1] py-12 px-4">
        <div class="container mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 max-w-7xl mx-auto px-4">
            <!-- Free Delivery Widget -->
            <HomeWidget v-for="widget in widgets" :title="widget.title" :subTitle="widget.subTitle" :icon="widget.icon" />
        </div>
    </div>
</template>
