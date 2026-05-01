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
    task: {
        type: Object,
        required: true,
    },
    users: {
        type: Array,
        required: true,
    },
    isAdmin: {
        type: Boolean,
        required: true,
    },
    cancelUrl: {
        type: String,
        required: true,
    },
});

const form = reactive({
    title: props.task.title || '',
    description: props.task.description || '',
    user_id: props.task.user_id || props.users[0]?.id || '',
    is_completed: Boolean(props.task.is_completed),
});
</script>

<template>
    <form class="form-grid" method="POST" :action="action">
        <input type="hidden" name="_token" :value="csrf">
        <input v-if="method !== 'POST'" type="hidden" name="_method" :value="method">

        <label>
            Title
            <input v-model="form.title" type="text" name="title" required maxlength="255">
        </label>

        <label>
            Description
            <textarea v-model="form.description" name="description" maxlength="2000"></textarea>
        </label>

        <label v-if="isAdmin">
            Owner
            <select v-model="form.user_id" name="user_id" required>
                <option v-for="user in users" :key="user.id" :value="user.id">
                    {{ user.name }} - {{ user.email }}
                </option>
            </select>
        </label>

        <label class="checkbox-row">
            <input v-model="form.is_completed" type="checkbox" name="is_completed" value="1">
            Completed
        </label>

        <div class="actions">
            <button class="button" type="submit">{{ submit }}</button>
            <a class="button secondary" :href="cancelUrl">Cancel</a>
        </div>
    </form>
</template>
