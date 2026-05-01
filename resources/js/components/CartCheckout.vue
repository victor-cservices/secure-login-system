<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    mode: {
        type: String,
        required: true,
    },
    lines: {
        type: Array,
        required: true,
    },
    total: {
        type: String,
        required: true,
    },
    checkoutUrl: {
        type: String,
        default: '',
    },
    checkoutSubmitUrl: {
        type: String,
        default: '',
    },
    cartUrl: {
        type: String,
        default: '',
    },
    productsUrl: {
        type: String,
        required: true,
    },
    csrf: {
        type: String,
        required: true,
    },
});

const gateway = ref('paypal');
const paymentOptions = [
    { value: 'paypal', label: 'PayPal' },
    { value: 'stripe', label: 'Stripe' },
    { value: 'gcash', label: 'GCash' },
];

const isCheckout = computed(() => props.mode === 'checkout');
</script>

<template>
    <div class="page-head">
        <div>
            <h1>{{ isCheckout ? 'Checkout' : 'Cart' }}</h1>
            <p class="muted">{{ isCheckout ? 'Review your order and choose a payment method.' : 'Review quantities before checkout.' }}</p>
        </div>
        <a class="button secondary" :href="productsUrl">Continue shopping</a>
    </div>

    <section class="panel">
        <div v-if="lines.length === 0" class="empty">
            Your cart is empty.
            <div class="actions">
                <a class="button" :href="productsUrl">Browse products</a>
            </div>
        </div>

        <div v-else class="checkout-grid">
            <div class="cart-lines">
                <article v-for="line in lines" :key="line.product.id" class="cart-line">
                    <img v-if="line.product.image_url" class="product-thumb" :src="line.product.image_url" :alt="`${line.product.name} image`">
                    <div v-else class="product-thumb placeholder">No image</div>

                    <div class="cart-line-main">
                        <strong>{{ line.product.name }}</strong>
                        <span class="muted">{{ line.product.sku }}</span>
                        <span>PHP {{ line.product.price }}</span>
                    </div>

                    <div class="cart-line-controls">
                        <form v-if="!isCheckout" method="POST" :action="line.product.update_url" class="quantity-form">
                            <input type="hidden" name="_token" :value="csrf">
                            <input type="hidden" name="_method" value="PUT">
                            <label>
                                Quantity
                                <input type="number" name="quantity" min="0" :max="line.product.stock" :value="line.quantity">
                            </label>
                            <button class="button secondary" type="submit">Update</button>
                        </form>
                        <div v-else>
                            <span class="muted">Quantity</span>
                            <strong>{{ line.quantity }}</strong>
                        </div>

                        <strong>PHP {{ line.subtotal }}</strong>

                        <form v-if="!isCheckout" method="POST" :action="line.product.remove_url">
                            <input type="hidden" name="_token" :value="csrf">
                            <input type="hidden" name="_method" value="DELETE">
                            <button class="button danger" type="submit">Remove</button>
                        </form>
                    </div>
                </article>
            </div>

            <aside class="checkout-summary">
                <h2>Order summary</h2>
                <div class="summary-row">
                    <span>Total</span>
                    <strong>PHP {{ total }}</strong>
                </div>

                <form v-if="isCheckout" method="POST" :action="checkoutSubmitUrl" class="form-grid">
                    <input type="hidden" name="_token" :value="csrf">

                    <label>
                        Payment method
                        <select v-model="gateway" name="gateway" required>
                            <option v-for="option in paymentOptions" :key="option.value" :value="option.value">
                                {{ option.label }}
                            </option>
                        </select>
                    </label>

                    <button class="button" type="submit">Pay with {{ paymentOptions.find(option => option.value === gateway)?.label }}</button>
                    <a class="button secondary" :href="cartUrl">Back to cart</a>
                </form>

                <a v-else class="button" :href="checkoutUrl">Checkout</a>
            </aside>
        </div>
    </section>
</template>
