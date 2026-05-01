<script setup>
defineProps({
    tasks: {
        type: Array,
        required: true,
    },
    links: {
        type: Array,
        required: true,
    },
    isAdmin: {
        type: Boolean,
        required: true,
    },
    createUrl: {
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
            <h1>Tasks</h1>
            <p class="muted">
                {{ isAdmin ? "Admin view includes every user's records." : 'User view includes only your own records.' }}
            </p>
        </div>
        <a class="button" :href="createUrl">New task</a>
    </div>

    <section class="panel">
        <div v-if="tasks.length === 0" class="empty">No tasks found.</div>

        <template v-else>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Owner</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="task in tasks" :key="task.id">
                        <td>
                            <strong>{{ task.title }}</strong>
                            <div v-if="task.description" class="muted">{{ task.description }}</div>
                        </td>
                        <td>{{ task.owner }}</td>
                        <td>
                            <span class="badge">{{ task.is_completed ? 'Completed' : 'Open' }}</span>
                        </td>
                        <td>{{ task.updated_at }}</td>
                        <td>
                            <div class="actions flush">
                                <a class="button secondary" :href="task.edit_url">Edit</a>
                                <form method="POST" :action="task.delete_url">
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
