<script setup>
import SupportingNavBar from '@/Components/SupportingNavBar.vue';
import NavBar from '@/Components/NavBar.vue';
import Footer from '@/Components/Footer.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import axios from 'axios';
import PulseLoader from 'vue-spinner/src/PulseLoader.vue';

const loading = ref(false);
const headerData = ref({});

onMounted(async () => {
    const response = await axios.get('http://127.0.0.1:8000/api/header');
    headerData.value = response.data;
});

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const registerRequest = () => {
    loading.value = true;
    form.post(route('register'), {
        onFinish: () => {
            form.reset('password', 'password_confirmation'),
            loading.value = false;
        },
    });
};
</script>

<template>

    <Head title="Register" />

    <SupportingNavBar :msg="headerData?.data?.supporting_menu_title" :coupon="headerData?.data?.coupon" />
    <NavBar :brandName="headerData?.data?.brand_name" :navLinks="headerData?.data?.links" />

    <div class="min-h-[calc(100vh-160px)] flex flex-col md:flex-row bg-[#E8D8C1]">
        <!-- Left Side - Image/Illustration -->
        <div class="w-full md:w-1/2 bg-[#5A4634] flex items-center justify-center p-8 md:p-12">
            <div class="max-w-md text-center">
                <img src="@/Assets/imgs/loginImg.png" alt="Welcome illustration"
                    class="w-full h-auto max-h-96 object-contain mx-auto mb-8">
                <h1 class="text-3xl font-bold text-[#E8D8C1] mb-4">Welcome to Our Community</h1>
                <p class="text-[#C2A08C]">Join thousands of happy customers who trust our services</p>
            </div>
        </div>

        <!-- Right Side - Registration Form -->
        <div class="w-full md:w-1/2 flex items-center justify-center p-5 md:p-8">
            <div class="w-full max-w-md bg-white rounded-lg shadow-md p-8">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-semibold text-[#5A4634] mb-2">Create an account</h2>
                    <p class="text-[#5A4634] opacity-80">Enter your details below</p>
                </div>

                <form @submit.prevent="registerRequest" class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-[#5A4634] mb-1">Name</label>
                        <input type="text" id="name" v-model="form.name" required placeholder="Enter your name"
                            class="w-full px-4 py-3 border border-[#C2A08C] rounded-md focus:outline-none focus:ring-1 focus:ring-[#5A4634]">
                        <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-[#5A4634] mb-1">Email or Phone
                            Number</label>
                        <input type="text" id="email" v-model="form.email" required
                            placeholder="Enter your email or phone"
                            class="w-full px-4 py-3 border border-[#C2A08C] rounded-md focus:outline-none focus:ring-1 focus:ring-[#5A4634]">
                        <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-[#5A4634] mb-1">Password</label>
                        <input type="password" id="password" v-model="form.password" required
                            placeholder="Enter your password"
                            class="w-full px-4 py-3 border border-[#C2A08C] rounded-md focus:outline-none focus:ring-1 focus:ring-[#5A4634]">
                        <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</p>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-[#5A4634] mb-1">Confirm
                            Password</label>
                        <input type="password" id="password_confirmation" v-model="form.password_confirmation" required
                            placeholder="Confirm your password"
                            class="w-full px-4 py-3 border border-[#C2A08C] rounded-md focus:outline-none focus:ring-1 focus:ring-[#5A4634]">
                    </div>

                    <button type="submit" :disabled="form.processing"
                        class="w-full py-3 px-4 bg-[#5A4634] text-white font-semibold rounded-md hover:bg-[#3d2e21] transition-colors disabled:opacity-70">
                        <span v-if="!loading">Create Account</span>
                        <PulseLoader v-else color="#E8D6C1" size="8px" />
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
                    Sign up with Google
                </button>

                <div class="text-center mt-6 text-sm text-[#5A4634]">
                    <p>Already have an account?
                        <Link :href="route('login')" class="font-semibold hover:underline">
                        Log in
                        </Link>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <Footer :brandName="headerData?.data?.brand_name" />
</template>