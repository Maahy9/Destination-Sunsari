<template>
    <div>
      <button @click="logout">Logout</button>
    </div>
  </template>
  
  <script>
  import axios from 'axios';
  
  export default {
    methods: {
      async logout() {
        try {
          const response = await axios.post('/api/logout');
          console.log(response.data.message);
          // Redirect or perform other actions on successful logout
        } catch (error) {
          console.error('Logout failed:', error.response.data.message);
        }
      }
    }
  };
  </script>
  