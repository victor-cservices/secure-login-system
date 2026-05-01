<script setup>
import { reactive } from 'vue';

const props = defineProps({
    csrf: {
        type: String,
        required: true,
    },
    roles: {
        type: Array,
        required: true,
    },
    users: {
        type: Array,
        required: true,
    },
    routes: {
        type: Array,
        required: true,
    },
    storeUrl: {
        type: String,
        required: true,
    },
});

const form = reactive({
    name: '',
});
</script>

<template>
    <div class="page-head">
        <div>
            <h1>Role Access</h1>
            <p class="muted">Create user types, assign users, and choose which routes each role can access.</p>
        </div>
    </div>

    <section class="panel access-grid">
        <div>
            <h2>Create role</h2>
            <form class="form-grid" method="POST" :action="storeUrl">
                <input type="hidden" name="_token" :value="csrf">

                <label>
                    Role name
                    <input v-model="form.name" type="text" name="name" placeholder="Example: Auditor" required maxlength="255">
                </label>

                <div class="actions">
                    <button class="button" type="submit">Create role</button>
                </div>
            </form>
        </div>

        <div>
            <h2>Assign users</h2>
            <div class="stack-list">
                <form v-for="user in users" :key="user.id" class="assignment-row" method="POST" :action="user.update_url">
                    <input type="hidden" name="_token" :value="csrf">
                    <input type="hidden" name="_method" value="PUT">

                    <div>
                        <strong>{{ user.name }}</strong>
                        <div class="muted">{{ user.email }}</div>
                    </div>

                    <select name="role" :value="user.role">
                        <option v-for="role in roles" :key="role.slug" :value="role.slug">
                            {{ role.name }}
                        </option>
                    </select>

                    <button class="button secondary" type="submit">Save</button>
                </form>
            </div>
        </div>
    </section>

    <section class="role-list">
        <article v-for="role in roles" :key="role.id" class="panel">
            <div class="role-head">
                <div>
                    <h2>{{ role.name }}</h2>
                    <p class="muted">
                        {{ role.slug }} role · {{ role.users_count }} user{{ role.users_count === 1 ? '' : 's' }}
                    </p>
                </div>
                <span v-if="role.is_locked" class="badge">Full access</span>
            </div>

            <form class="route-permission-form" method="POST" :action="role.update_url">
                <input type="hidden" name="_token" :value="csrf">
                <input type="hidden" name="_method" value="PUT">

                <div class="route-checks">
                    <label v-for="route in routes" :key="route.name" class="route-check">
                        <input
                            type="checkbox"
                            name="routes[]"
                            :value="route.name"
                            :checked="role.permissions.includes(route.name)"
                            :disabled="role.is_locked"
                        >
                        <span>
                            <strong>{{ route.label }}</strong>
                            <small>{{ route.name }}</small>
                        </span>
                    </label>
                </div>

                <div class="actions">
                    <button class="button" type="submit" :disabled="role.is_locked">Save permissions</button>
                    <span v-if="role.is_locked" class="muted">Admin access cannot be restricted.</span>
                </div>
            </form>
        </article>
    </section>
</template>
