<script setup>
    defineProps({
        // message: {
        //     type: String,
        //     default: 'Welcome to the Inertia.js application!'
        // }
        name : String,
        message : String
    })
</script>

<template>
    <div>
        <h2>Hello {{name}}, From WelcomePage component</h2>
        <p>{{message}}</p>
    </div>
</template>

<style scoped>

</style>
