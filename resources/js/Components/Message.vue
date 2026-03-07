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
        <div class="flex flex-row gap-2 items-center">
            <span>{{ message.user?.name ?? 'Anon' }}</span>
            <span class="text-gray-500 text-xs">{{ formattedDate(message.created_at)
                }}</span>
        </div>


        <p>
            {{ message.message }}
        </p>

    </div>
    <div class="border-b border-black w-full h-2"></div>
</template>