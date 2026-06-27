<template>
  <div class="register-page">
    <div class="register-card">
      <!-- LOGO (UNCHANGED) -->
      <div class="text-center">
        <img src="../assets/Des.png" class="logo" />
      </div>
      <form @submit.prevent="registerUser">
        <div class="mb-3">
          <label for="exampleInputName" class="form-label"> Full Name </label>
          <input
            type="text"
            name="name"
            class="form-control"
            id="exampleInputName"
            placeholder="Enter your name" />
        </div>

        <div class="mb-3">
          <label for="exampleInputEmail1" class="form-label">
            Email Address
          </label>

          <input
            type="email"
            name="email"
            class="form-control"
            id="exampleInputEmail1"
            placeholder="Enter your email" />

          <small class="text-muted">
            Please provide reliable information.
          </small>
        </div>

        <div class="mb-3">
          <label for="exampleInputPassword1" class="form-label">
            Password
          </label>

          <input
            name="password"
            type="password"
            class="form-control"
            id="exampleInputPassword1"
            placeholder="Enter password" />
        </div>

        <div class="mb-4">
          <label for="examplepasswordconfirmation" class="form-label">
            Confirm Password
          </label>

          <input
            name="password_confirmation"
            type="password"
            class="form-control"
            id="examplepasswordconfirmation"
            placeholder="Retype password" />
        </div>

        <button type="submit" class="btn btn-primary w-100">Register</button>
      </form>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  methods: {
    async registerUser(e) {
      console.log("hello");

      var name = document.getElementById("exampleInputName").value;
      var email = document.getElementById("exampleInputEmail1").value;
      var password = document.getElementById("exampleInputPassword1").value;
      var password_confirmation = document.getElementById(
        "examplepasswordconfirmation",
      ).value;

      await axios
        .post("http://127.0.0.1:8000/register", {
          name,
          email,
          password,
          password_confirmation,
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
.register-page {
  min-height: 100vh;
  background: #f4f6f9;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 20px;
}

.register-card {
  width: 100%;
  max-width: 500px;
  background: white;
  padding: 35px;
  border-radius: 15px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

h1 {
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
