<script setup>
import Message from '@/Components/Message.vue';
import WriteMessage from '@/Components/WriteMessage.vue';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({

    page: String,
    messages: Object,

})

const page = ref(props.page);
</script>
<template>
    <Link href="/">go back</Link>
    <h1>{{ page }}</h1>

    <WriteMessage :page="page">
    </WriteMessage>
    <p>------------</p>

    <div v-for="message in messages">
        <Message :message="message"></Message>
    </div>

</template>