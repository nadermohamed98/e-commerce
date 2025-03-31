<script setup>
import SupportingNavBar from '@/Components/SupportingNavBar.vue';
import PulseLoader from 'vue-spinner/src/PulseLoader.vue'
import NavBar from '@/Components/NavBar.vue';
import Footer from '@/Components/Footer.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import axios from 'axios';

const loading = ref(false);
const headerData = ref({});
onMounted(async () => {
    const response = await axios.get('http://127.0.0.1:8000/api/header');
    headerData.value = response.data;
});

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const handleSubmit = () => {
    loading.value = true;
    console.log('form :', form.email);

    form.post(route('login'), {
        onFinish: () => {
            form.reset('password');
            loading.value = false;
        },
    });
};
</script>

<template>

    <Head title="Login" />
    <SupportingNavBar :msg="headerData?.data?.supporting_menu_title" :coupon="headerData?.data?.coupon" />
    <NavBar :brandName="headerData?.data?.brand_name" :navLinks="headerData?.data?.links" />

    <div class="min-h-screen flex items-center justify-center bg-[#E8D8C1] p-5">
        <div class="w-full max-w-md bg-white rounded-lg shadow-md p-8">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-semibold text-[#5A4634] mb-2">Login To Your Account</h2>
            </div>

            <form @submit.prevent="handleSubmit" class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-[#5A4634] mb-1">Email</label>
                    <input type="text" id="email" v-model="form.email" required placeholder="Enter your email"
                        class="w-full px-4 py-3 border border-[#C2A08C] rounded-md focus:outline-none focus:ring-1 focus:ring-[#5A4634]">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-[#5A4634] mb-1">Password</label>
                    <input type="password" id="password" v-model="form.password" required
                        placeholder="Enter your password"
                        class="w-full px-4 py-3 border border-[#C2A08C] rounded-md focus:outline-none focus:ring-1 focus:ring-[#5A4634]">
                </div>

                <button type="submit"
                    class="w-full py-3 px-4 bg-[#5A4634] text-white font-semibold rounded-md hover:bg-[#3d2e21] transition-colors flex items-center justify-center">
                    <PulseLoader v-if="loading" color="#E8D6C1" size="8px" />
                    <span v-else>Login</span>
                </button>

            </form>

            <div class="flex items-center my-6">
                <div class="flex-grow border-t border-[#C2A08C]"></div>
                <span class="mx-4 text-sm text-[#5A4634] opacity-70">or</span>
                <div class="flex-grow border-t border-[#C2A08C]"></div>
            </div>

            <button
                class="w-full py-2.5 px-4 bg-white border border-[#C2A08C] text-[#5A4634] font-medium rounded-md hover:bg-gray-50 transition-colors flex items-center justify-center gap-2">
                <img src="@/Assets/imgs/Icon-Google.png" alt="Google logo" class="w-5 h-5">
                Login with Google
            </button>

            <div class="text-center mt-6 text-sm text-[#5A4634]">
                <p>Don't have an account?
                    <a href="/register" class="font-semibold hover:underline">
                        register
                    </a>
                </p>
            </div>
        </div>
    </div>

    <Footer :brandName="headerData?.data?.brand_name" />
</template>
