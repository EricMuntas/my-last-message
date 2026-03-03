<script setup>
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({

    page: String,

})

const page = ref(props.page);


const formData = useForm({

    page: page.value,
    message: '',

});

function submit() {
    formData.post(route('message.store', page.value));  // ← así se usa useForm
}

</script>
<template>
    <form @submit.prevent="submit" method="POST">
        <textarea v-model="formData.message" name="" id=""></textarea>
        <button type="submit">Send</button>
    </form>
</template>