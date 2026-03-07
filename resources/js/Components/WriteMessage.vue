<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const auth = computed(() => usePage().props.auth.user);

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
    <div v-if="auth">
        <form @submit.prevent="submit" method="POST">
            <textarea v-model="formData.message" name="" id=""></textarea>
            <button type="submit">Send</button>
        </form>
    </div>
</template>