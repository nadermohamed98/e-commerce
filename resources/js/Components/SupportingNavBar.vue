<script setup>

defineProps({
    msg: {
        type: String,
        default: "Summer Sale For All Swim Suits And Free Express Delivery - OFF 50%!"
    },
    coupon: {
        type: Object,
        default: {
            id: "0",
            name: "ShopNow",
        }
    }
})
</script>

<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <div class="bg-dark-brown text-light-beige text-center p-2">
                    {{ msg }} <span class="coupon-class"> {{ coupon?.name }} </span>
                </div>
            </div>
        </div>
    </div>
</template>

<style>
.bg-dark-brown {
    background-color: #5A4634; /* Dark Brown */
}

.text-light-beige {
    color: #E8D6C1; /* Light Beige */
}

.coupon-class {
    font-weight: bolder;
    text-decoration: underline;
    color: #C2A08C; /* Beige Brown */
}
</style>
