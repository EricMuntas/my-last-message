<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';


const props = defineProps({
    test: String,

})

const text = ref(props.test);

const wordToSearch = ref('');

const goTo = () => {

    if (wordToSearch.value == '' || wordToSearch.value == null) {
        return;
    }

    window.location.href = '/' + wordToSearch.value;

}
const logout = () => {
    router.post(route('logout'));
};
</script>


<template>
    <Link href="/login">Login</Link>
    <Link href="/register">Register</Link>
    <form @submit.prevent="logout">
        <button type="submit">Logout</button>
    </form>
    <div class="flex w-screen h-screen justify-center items-center">
        <input v-model="wordToSearch" type="text" placeholder="Test" @keyup.enter="goTo">
        <button @click="goTo">Search</button>
    </div>

</template>