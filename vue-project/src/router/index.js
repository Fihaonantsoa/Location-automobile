import { createRouter, createWebHistory } from "vue-router";
import Home from "@/components/Home.vue";
import Main from "@/components/Main.vue";
import Data from "@/components/Data.vue";
import Bilan from "@/components/Bilan.vue";
import Login from "@/components/Login.vue";

const routes = [
    {
        path: '/',
        name: 'Login',
        component: Login
    },
    {
        path: '/home',
        name: 'Home',
        component: Home
    },
        {
        path: '/data',
        name: 'Data',
        component: Data
    },
    {
        path: '/main',
        name: 'Main',
        component: Main
    },
    {
        path: '/bilan',
        name: 'Bilan',
        component: Bilan
    },
]
const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router