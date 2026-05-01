<script setup>
defineProps({
    comments: {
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
    csrf: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <div class="page-head">
        <div>
            <h1>Product Comments</h1>
            <p class="muted">Policy-based access: users manage their own comments; admins manage all comments.</p>
        </div>
        <a class="button" :href="createUrl">New comment</a>
    </div>

    <section class="panel">
        <div v-if="comments.length === 0" class="empty">No product comments found.</div>

        <template v-else>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Comment</th>
                        <th>Author</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="comment in comments" :key="comment.id">
                        <td>
                            <strong>{{ comment.product }}</strong>
                            <div class="muted">{{ comment.sku }}</div>
                        </td>
                        <td>{{ comment.body }}</td>
                        <td>{{ comment.author }}</td>
                        <td>{{ comment.created_at }}</td>
                        <td>
                            <div class="actions flush">
                                <a v-if="comment.can_update" class="button secondary" :href="comment.edit_url">Edit</a>
                                <form v-if="comment.can_delete" method="POST" :action="comment.delete_url">
                                    <input type="hidden" name="_token" :value="csrf">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button class="button danger" type="submit">Delete</button>
                                </form>
                                <span v-if="!comment.can_update && !comment.can_delete" class="muted">No actions</span>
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
