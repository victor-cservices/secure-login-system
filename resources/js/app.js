import './bootstrap';
import '../css/app.css';

import { createApp } from 'vue';
import AdminUsers from './components/AdminUsers.vue';
import AuthForm from './components/AuthForm.vue';
import CartCheckout from './components/CartCheckout.vue';
import DashboardIndex from './components/DashboardIndex.vue';
import ProductCommentForm from './components/ProductCommentForm.vue';
import ProductCommentIndex from './components/ProductCommentIndex.vue';
import ProductForm from './components/ProductForm.vue';
import ProductIndex from './components/ProductIndex.vue';
import RoleAccessManager from './components/RoleAccessManager.vue';
import TaskForm from './components/TaskForm.vue';
import TaskIndex from './components/TaskIndex.vue';

const components = {
    AdminUsers,
    AuthForm,
    CartCheckout,
    DashboardIndex,
    ProductCommentForm,
    ProductCommentIndex,
    ProductForm,
    ProductIndex,
    RoleAccessManager,
    TaskForm,
    TaskIndex,
};

document.querySelectorAll('[data-vue-component]').forEach((element) => {
    const componentName = element.dataset.vueComponent;
    const component = components[componentName];

    if (!component) {
        return;
    }

    const props = element.dataset.props ? JSON.parse(element.dataset.props) : {};

    createApp(component, props).mount(element);
});
