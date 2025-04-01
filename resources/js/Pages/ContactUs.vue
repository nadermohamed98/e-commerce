<script setup>
import SupportingNavBar from '@/Components/SupportingNavBar.vue';
import NavBar from '@/Components/NavBar.vue';
import Footer from '@/Components/Footer.vue';
import { Head } from '@inertiajs/vue3';
import axios from 'axios';
import { onMounted, ref } from 'vue';
import Breadcrumb from '@/Components/Breadcrumb.vue';
import PulseLoader from 'vue-spinner/src/PulseLoader.vue';

const isSubmitLoading = ref(false);
const headerData = ref({});

const fetchHeaderData = async () => {
    try {
        const response = await axios.get('/api/header');
        headerData.value = response.data;
    } catch (error) {
        console.log('Error Fetching Header');
    }
}

onMounted(() => {
    fetchHeaderData();
});

const form = ref({
    name: '',
    email: '',
    message: '',
    privacy: false
});

const submitForm = () => {
    // Handle form submission
    isSubmitLoading.value = true;
    console.log('Form submitted:', form);
    setTimeout(() => {
        isSubmitLoading.value = false;
    },1000)
};
</script>

<template>

    <Head title="Contact Us" />

    <SupportingNavBar :msg="headerData?.data?.supporting_menu_title" :coupon="headerData?.data?.coupon" />
    <NavBar :brandName="headerData?.data?.brand_name" :navLinks="headerData?.data?.links" />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <Breadcrumb />

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Information -->
            <div class="space-y-8">
                <div class="bg-white p-8 rounded-lg shadow-sm">
                    <h2 class="text-2xl font-bold text-[#5A4634] mb-6">Call To Us</h2>
                    <p class="text-[#5A4634] mb-6">
                        We are available 24/7, 7 days a week. <br>
                        Phone: +8801611112222
                    </p>
                </div>
                <hr />
                <div class="bg-white p-8 rounded-lg shadow-sm">
                    <h2 class="text-2xl font-bold text-[#5A4634] mb-6">Write To US</h2>
                    <p class="text-[#5A4634]">
                        Fill out our form and we will contact you within 24 hours.<br>
                        Emails: customer@exclusive.com <br>
                        Emails: support@exclusive.com
                    </p>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="p-8 rounded-lg shadow-sm bg-[#E8D6C1] border border-[#C2A08C]">
                <h2 class="text-2xl font-bold text-[#5A4634] mb-6">Contact Us</h2>

                <form @submit.prevent="submitForm" class="space-y-6">
                    <!-- Email -->
                    <div>
                        <label class="block text-[#5A4634] font-medium mb-2">Your Email?</label>
                        <input v-model="form.email" type="email"
                            class="w-full px-4 py-3 border border-[#C2A08C] rounded-lg focus:ring-2 focus:ring-[#5A4634] focus:border-[#5A4634]"
                            placeholder="example@email.com" required>
                    </div>

                    <!-- Privacy -->
                    <!-- <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input v-model="form.privacy" id="privacy" type="checkbox"
                                class="w-4 h-4 text-[#5A4634] border-[#C2A08C] rounded focus:ring-[#5A4634]" required>
                        </div>
                        <label for="privacy" class="ml-3 text-sm text-[#5A4634]">
                            Your Privacy?
                        </label>
                    </div> -->

                    <!-- Message -->
                    <div>
                        <label class="block text-[#5A4634] font-medium mb-2">Your Message</label>
                        <textarea v-model="form.message" rows="4"
                            class="w-full px-4 py-3 border border-[#C2A08C] rounded-lg focus:ring-2 focus:ring-[#5A4634] focus:border-[#5A4634]"
                            required></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit"
                        class="w-full bg-[#5A4634] text-[#E8D6C1] py-3 px-6 rounded-lg hover:bg-[#C2A08C] hover:text-[#5A4634] transition-colors duration-300 font-medium"
                    >
                        <PulseLoader v-if="isSubmitLoading" size="8px" color="#CCC" />
                        <span v-else>Send Message</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <Footer :brandName="headerData?.data?.brand_name" />
</template>