<template>
    <div id="app">
      <Header />
      <router-view/> <!-- Router view to render components based on routes -->
      <Footer />
    </div>
  </template>
  
  <script setup>
  import Header from './views/Header.vue';
  import Footer from './views/Footer.vue';
  </script>
  
  <style scoped>
  /* Your styles here */
  </style>
  