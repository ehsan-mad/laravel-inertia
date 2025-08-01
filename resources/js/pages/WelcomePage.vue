<script setup>

import WelcomeMessage from '@/components/test-component/WelcomeMessage.vue';
import UserInfo from '@/components/test-component/UserInfo.vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <div>
        <h1 class="text-2xl font-bold mb-4">Welcome to the Laravel Inertia {{page.props.name}} </h1>
    </div>
    <WelcomeMessage :name="page.props.name" :message="page.props.message" />
    <UserInfo :users="page.props.users"/>
</template>

<style scoped>

</style>
