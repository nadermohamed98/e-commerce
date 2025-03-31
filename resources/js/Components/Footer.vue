<script setup>

defineProps({
    brandName: {
        type: String,
        default: 'Exclusive',
    },
})
</script>

<template>
    <footer class="bg-dark-brown text-light-beige py-10 px-6">
        <div class="container mx-auto grid grid-cols-1 md:grid-cols-5 gap-6">

            <!-- Subscribe Section -->
            <div>
                <h3 class="text-lg font-bold">{{ brandName }}</h3>
                <p class="mt-2">Subscribe</p>
                <p class="text-beige-brown text-sm">Get 10% off your first order</p>
                <div class="flex items-center bg-light-beige text-dark-brown rounded-md mt-3 p-1">
                    <input type="email" placeholder="Enter your email"
                        class="border-0 outline-none flex-1 px-2 text-sm bg-transparent text-dark-brown placeholder:text-gray-600 focus:ring-0">
                    <button class="bg-dark-brown text-light-beige px-3 py-2 rounded-md hover:bg-beige-brown">
                        ➜
                    </button>
                </div>
            </div>

            <!-- Support Section -->
            <div>
                <h3 class="text-lg font-bold">Support</h3>
                <p class="text-beige-brown text-sm mt-2">
                    111 Bijoy sarani, Dhaka, <br> DH 1515, Bangladesh.
                </p>
                <p class="text-beige-brown text-sm mt-2">exclusive@gmail.com</p>
                <p class="text-beige-brown text-sm mt-2">+88015-88888-9999</p>
            </div>

            <!-- Account Section -->
            <div>
                <h3 class="text-lg font-bold">Account</h3>
                <ul class="mt-2 space-y-2 text-beige-brown text-sm">
                    <li><a href="#" class="hover:text-light-beige">My Account</a></li>
                    <li><a href="/login" class="hover:text-light-beige">Login / Register</a></li>
                    <li><a href="#" class="hover:text-light-beige">Cart</a></li>
                    <li><a href="#" class="hover:text-light-beige">Wishlist</a></li>
                    <li><a href="#" class="hover:text-light-beige">Shop</a></li>
                </ul>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-lg font-bold">Quick Link</h3>
                <ul class="mt-2 space-y-2 text-beige-brown text-sm">
                    <li><a href="#" class="hover:text-light-beige">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-light-beige">Terms Of Use</a></li>
                    <li><a href="#" class="hover:text-light-beige">FAQ</a></li>
                    <li><a href="#" class="hover:text-light-beige">Contact</a></li>
                </ul>
            </div>

            <!-- Download App Section -->
            <div>
                <h3 class="text-lg font-bold">Download App</h3>
                <p class="text-beige-brown text-sm mt-2">Save $3 with App New User Only</p>
                <div class="flex space-x-2 mt-2">
                    <img src="@/Assets/imgs/Qr-code.png" alt="QR Code" class="w-16 h-16">
                    <div class="flex flex-col space-y-2">
                        <img src="@/Assets/imgs/google-play.png" alt="Google Play" class="w-24">
                        <img src="@/Assets/imgs/app-store.png" alt="App Store" class="w-24">
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="mt-10 text-center text-beige-brown text-sm border-t border-light-beige pt-4">
            © Copyright Rimel 2022. All rights reserved
        </div>
    </footer>
</template>

<style>
.bg-dark-brown {
    background-color: #5A4634; /* Dark Brown */
}

.text-light-beige {
    color: #E8D6C1; /* Light Beige */
}

.text-beige-brown {
    color: #C2A08C; /* Beige Brown */
}

.border-light-beige {
    border-color: #E8D6C1; /* Light Beige */
}

.hover\:text-light-beige:hover {
    color: #E8D6C1; /* Light Beige */
}

.bg-light-beige {
    background-color: #E8D6C1; /* Light Beige */
}

.bg-dark-brown {
    background-color: #5A4634; /* Dark Brown */
}

.hover\:bg-beige-brown:hover {
    background-color: #C2A08C; /* Beige Brown */
}
</style>
