<script setup>
import { reactive } from 'vue';

const props = defineProps({
    mode: {
        type: String,
        required: true,
    },
    action: {
        type: String,
        required: true,
    },
    csrf: {
        type: String,
        required: true,
    },
    old: {
        type: Object,
        default: () => ({}),
    },
    loginUrl: {
        type: String,
        required: true,
    },
    registerUrl: {
        type: String,
        required: true,
    },
});

const form = reactive({
    name: props.old.name || '',
    email: props.old.email || '',
    password: '',
    password_confirmation: '',
});
</script>

<template>
    <section class="panel auth-panel">
        <h1>{{ mode === 'login' ? 'Login' : 'Register' }}</h1>
        <p class="muted">
            {{ mode === 'login' ? 'Access your task list with a secured Laravel session.' : 'New accounts are created with the User role.' }}
        </p>

        <form class="form-grid" method="POST" :action="action">
            <input type="hidden" name="_token" :value="csrf">

            <label v-if="mode === 'register'">
                Name
                <input v-model="form.name" type="text" name="name" required autofocus>
            </label>

            <label>
                Email
                <input v-model="form.email" type="email" name="email" required :autofocus="mode === 'login'">
            </label>

            <label>
                Password
                <input v-model="form.password" type="password" name="password" required :minlength="mode === 'register' ? 8 : null">
            </label>

            <label v-if="mode === 'register'">
                Confirm password
                <input v-model="form.password_confirmation" type="password" name="password_confirmation" required minlength="8">
            </label>

            <div class="actions">
                <button class="button" type="submit">{{ mode === 'login' ? 'Login' : 'Register' }}</button>
                <a v-if="mode === 'login'" :href="registerUrl">Create an account</a>
                <a v-else :href="loginUrl">Use existing account</a>
            </div>
        </form>
    </section>
</template>
