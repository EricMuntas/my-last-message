<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { FileQuestionMark, LucideCircleQuestionMark } from 'lucide-vue-next';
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
    <AppLayout title="...">
        <!-- <div class="flex w-screen screen-size justify-center items-center"> -->
        <input v-model="wordToSearch" type="text" placeholder="..." @keyup.enter="goTo" class="main-input">
        <button @click="goTo" class="search-btn">
            ?
        </button>
        <!-- </div> -->
    </AppLayout>
</template>
