<script setup>
defineProps({
    products: {
        type: Array,
        required: true,
    },
    links: {
        type: Array,
        required: true,
    },
    createUrl: {
        type: String,
        required: true,
    },
    cartUrl: {
        type: String,
        required: true,
    },
    csrf: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <div class="page-head">
        <div>
            <h1>Products</h1>
            <p class="muted">Manage the ecommerce product catalog, stock, and availability.</p>
        </div>
        <div class="actions flush">
            <a class="button secondary" :href="cartUrl">View cart</a>
            <a class="button" :href="createUrl">New product</a>
        </div>
    </div>

    <section class="panel">
        <div v-if="products.length === 0" class="empty">No products found.</div>

        <template v-else>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Image</th>
                        <th>SKU</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="product in products" :key="product.id">
                        <td>
                            <strong>{{ product.name }}</strong>
                            <div v-if="product.description" class="muted">{{ product.description }}</div>
                        </td>
                        <td>
                            <img v-if="product.image_url" class="product-thumb" :src="product.image_url" :alt="`${product.name} image`">
                            <span v-else class="muted">No image</span>
                        </td>
                        <td>{{ product.sku }}</td>
                        <td>PHP {{ product.price }}</td>
                        <td>{{ product.stock }}</td>
                        <td>
                            <span class="badge">{{ product.is_active ? 'Active' : 'Inactive' }}</span>
                        </td>
                        <td>{{ product.updated_at }}</td>
                        <td>
                            <div class="actions flush">
                                <a class="button secondary" :href="product.edit_url">Edit</a>
                                <form v-if="product.is_active && product.stock > 0" method="POST" :action="product.cart_url">
                                    <input type="hidden" name="_token" :value="csrf">
                                    <input type="hidden" name="quantity" value="1">
                                    <button class="button secondary" type="submit">Add to cart</button>
                                </form>
                                <form method="POST" :action="product.delete_url">
                                    <input type="hidden" name="_token" :value="csrf">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button class="button danger" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

            <nav class="pagination" aria-label="Pagination">
                <template v-for="(link, index) in links" :key="index">
                    <a v-if="link.url" :href="link.url" :class="{ active: link.active }" v-html="link.label"></a>
                    <span v-else v-html="link.label"></span>
                </template>
            </nav>
        </template>
    </section>
</template>
