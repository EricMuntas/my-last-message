<script setup>
const props = defineProps({
    message: Object,
});

const formattedDate = (dateStr) => {
    const date = new Date(dateStr);
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    return `${day}/${month}/${year} ${hours}:${minutes}`;
};
</script>

<template>
    <div class="flex flex-col m-2">
        <p>{{ message.user?.name ?? 'Anon' }}</p>
        <p class="text-gray-500 text-xs">{{ formattedDate(message.created_at) }}</p>
        <p>
            {{ message.message }}
        </p>

    </div>
</template>