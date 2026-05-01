<script setup>
defineProps({
    users: {
        type: Array,
        required: true,
    },
    links: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <div class="page-head">
        <div>
            <h1>Users</h1>
            <p class="muted">Admin-only account overview with role assignments.</p>
        </div>
    </div>

    <section class="panel">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Tasks</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="user in users" :key="user.id">
                    <td>{{ user.name }}</td>
                    <td>{{ user.email }}</td>
                    <td><span class="badge">{{ user.role }}</span></td>
                    <td>{{ user.tasks_count }}</td>
                    <td>{{ user.created_at }}</td>
                </tr>
            </tbody>
        </table>

        <nav class="pagination" aria-label="Pagination">
            <template v-for="(link, index) in links" :key="index">
                <a v-if="link.url" :href="link.url" :class="{ active: link.active }" v-html="link.label"></a>
                <span v-else v-html="link.label"></span>
            </template>
        </nav>
    </section>
</template>
