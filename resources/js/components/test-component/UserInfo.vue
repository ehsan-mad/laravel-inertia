<script setup>
    defineProps({
        users:Array
    })
</script>

<template>
    <div>
        <ul>
            <li v-for="user in users" :key="user.id">
                ID = {{user.id}} and Email = {{user.email}}
            </li>
        </ul>
    </div>
</template>

<style scoped>

</style>
