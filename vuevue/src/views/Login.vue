<template>
  <div class="login-page">
    <div class="login-card">
      <!-- Logo (UNCHANGED) -->
      <div class="text-center">
        <img src="../assets/Des.png" class="logo" />
      </div>

      <form @submit.prevent="loginUser">
        <div class="mb-3">
          <label for="exampleInputEmail2" class="form-label">
            Email Address
          </label>

          <input
            type="email"
            name="email"
            class="form-control"
            id="exampleInputEmail2"
            placeholder="Enter your email" />
        </div>

        <div class="mb-3">
          <label for="exampleInputPassword2" class="form-label">
            Password
          </label>

          <input
            name="password"
            type="password"
            class="form-control"
            id="exampleInputPassword2"
            placeholder="Enter your password" />
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>
      </form>
    </div>
  </div>
</template>
<script>
import axios from "axios";

export default {
  methods: {
    async loginUser(l) {
      console.log("hello m");

      var email = document.getElementById("exampleInputEmail2").value;
      var password = document.getElementById("exampleInputPassword2").value;

      await axios
        .post("http://127.0.0.1:8000/login", {
          email,
          password,
        })
        .then(function (res) {
          console.log(res);
        })
        .catch(function (error) {
          console.log(error);
        });
    },
  },
};
</script>
<style scoped>
.login-page {
  min-height: 100vh;
  background: #f4f6f9;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 20px;
}

.login-card {
  width: 100%;
  max-width: 420px;
  background: white;
  padding: 35px;
  border-radius: 15px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.logo {
  width: 200px;
  object-fit: contain;
}

h2 {
  font-weight: 700;
  color: #2c3e50;
}

.form-label {
  font-weight: 600;
}

.form-control {
  border-radius: 8px;
  padding: 10px;
}

.btn {
  border-radius: 8px;
  padding: 10px;
  font-weight: 600;
}
</style>
