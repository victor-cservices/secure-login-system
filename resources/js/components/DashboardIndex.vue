<script setup>
defineProps({
    productCount: {
        type: Number,
        required: true,
    },
    taskCount: {
        type: Number,
        required: true,
    },
    productsUrl: {
        type: String,
        required: true,
    },
    tasksUrl: {
        type: String,
        required: true,
    },
    products: {
        type: Array,
        required: true,
    },
    tasks: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <div class="page-head">
        <div>
            <h1>Dashboard</h1>
            <p class="muted">Overview of product catalog records and visible tasks.</p>
        </div>
    </div>

    <section class="summary-grid">
        <a class="summary-tile" :href="productsUrl">
            <span class="summary-label">Products</span>
            <strong>{{ productCount }}</strong>
            <span class="muted">Catalog records</span>
        </a>

        <a class="summary-tile" :href="tasksUrl">
            <span class="summary-label">Tasks</span>
            <strong>{{ taskCount }}</strong>
            <span class="muted">Visible records</span>
        </a>
    </section>

    <section class="dashboard-grid">
        <article class="panel">
            <div class="section-head">
                <div>
                    <h2>Latest Products</h2>
                    <p class="muted">Recent ecommerce catalog entries.</p>
                </div>
                <a :href="productsUrl">View all</a>
            </div>

            <div v-if="products.length === 0" class="empty">No products found.</div>

            <div v-else class="compact-list">
                <div v-for="product in products" :key="product.id" class="compact-row">
                    <div class="compact-main">
                        <img v-if="product.image_url" class="product-thumb" :src="product.image_url" :alt="`${product.name} image`">
                        <div>
                            <strong>{{ product.name }}</strong>
                            <div class="muted">{{ product.sku }} · PHP {{ product.price }}</div>
                        </div>
                    </div>
                    <div class="compact-meta">
                        <span class="badge">{{ product.is_active ? 'Active' : 'Inactive' }}</span>
                        <span class="muted">{{ product.stock }} stock</span>
                    </div>
                </div>
            </div>
        </article>

        <article class="panel">
            <div class="section-head">
                <div>
                    <h2>Latest Tasks</h2>
                    <p class="muted">Admin sees all tasks; users see only owned tasks.</p>
                </div>
                <a :href="tasksUrl">View all</a>
            </div>

            <div v-if="tasks.length === 0" class="empty">No tasks found.</div>

            <div v-else class="compact-list">
                <div v-for="task in tasks" :key="task.id" class="compact-row">
                    <div>
                        <strong>{{ task.title }}</strong>
                        <div class="muted">{{ task.owner }}</div>
                    </div>
                    <span class="badge">{{ task.is_completed ? 'Completed' : 'Open' }}</span>
                </div>
            </div>
        </article>
    </section>
</template>
