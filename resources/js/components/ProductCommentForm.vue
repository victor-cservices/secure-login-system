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
    comment: {
        type: Object,
        required: true,
    },
    products: {
        type: Array,
        required: true,
    },
    cancelUrl: {
        type: String,
        required: true,
    },
});

const form = reactive({
    product_id: props.comment.product_id || '',
    body: props.comment.body || '',
});
</script>

<template>
    <form class="form-grid" method="POST" :action="action">
        <input type="hidden" name="_token" :value="csrf">
        <input v-if="method !== 'POST'" type="hidden" name="_method" :value="method">

        <label>
            Product
            <select v-model="form.product_id" name="product_id" required>
                <option value="" disabled>Select product</option>
                <option v-for="product in products" :key="product.id" :value="product.id">
                    {{ product.name }} - {{ product.sku }}
                </option>
            </select>
        </label>

        <label>
            Comment
            <textarea v-model="form.body" name="body" required maxlength="2000"></textarea>
        </label>

        <div class="actions">
            <button class="button" type="submit">{{ submit }}</button>
            <a class="button secondary" :href="cancelUrl">Cancel</a>
        </div>
    </form>
</template>
