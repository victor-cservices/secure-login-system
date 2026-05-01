<script setup>
import { reactive } from 'vue';

const props = defineProps({
    action: {
        type: String,
        required: true,
    },
    method: {
        type: String,
        required: true,
    },
    submit: {
        type: String,
        required: true,
    },
    csrf: {
        type: String,
        required: true,
    },
    product: {
        type: Object,
        required: true,
    },
    cancelUrl: {
        type: String,
        required: true,
    },
});

const form = reactive({
    sku: props.product.sku || '',
    name: props.product.name || '',
    description: props.product.description || '',
    price: props.product.price || '0.00',
    stock: props.product.stock ?? 0,
    is_active: Boolean(props.product.is_active),
});
</script>

<template>
    <form class="form-grid" method="POST" :action="action" enctype="multipart/form-data">
        <input type="hidden" name="_token" :value="csrf">
        <input v-if="method !== 'POST'" type="hidden" name="_method" :value="method">

        <label>
            SKU
            <input v-model="form.sku" type="text" name="sku" required maxlength="80">
        </label>

        <label>
            Name
            <input v-model="form.name" type="text" name="name" required maxlength="255">
        </label>

        <label>
            Description
            <textarea v-model="form.description" name="description" maxlength="4000"></textarea>
        </label>

        <label>
            Product image
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
        </label>

        <div v-if="product.image_url" class="image-preview-row">
            <img class="product-thumb large" :src="product.image_url" :alt="`${product.name || 'Product'} image`">
            <span class="muted">Upload a new image to replace this one.</span>
        </div>

        <div class="form-columns">
            <label>
                Price
                <input v-model="form.price" type="number" name="price" required min="0" max="99999999.99" step="0.01">
            </label>

            <label>
                Stock
                <input v-model="form.stock" type="number" name="stock" required min="0" max="4294967295" step="1">
            </label>
        </div>

        <label class="checkbox-row">
            <input v-model="form.is_active" type="checkbox" name="is_active" value="1">
            Active
        </label>

        <div class="actions">
            <button class="button" type="submit">{{ submit }}</button>
            <a class="button secondary" :href="cancelUrl">Cancel</a>
        </div>
    </form>
</template>
