<script setup>
import Message from '@/Components/Message.vue';
import WriteMessage from '@/Components/WriteMessage.vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({

    page: String,
    messages: Object,

})

const page = ref(props.page);
</script>
<template>
    <AppLayout :title="page">
        <div class="flex flex-col w-full h-full">

            <Link href="/">go back</Link>
            <h1>{{ page }}</h1>

            <WriteMessage :page="page">
            </WriteMessage>
            <p>------------</p>

            <div v-for="message in messages">
                <Message :message="message"></Message>

            </div>
        </div>
    </AppLayout>
</template>