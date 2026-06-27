<template>
  <div class="parentdiv bg-transparent">
    <div class="d-flex align-items-center opacity-0%">
      <img src="../assets/Des.png" class="me-3" alt="Image" />
      <div class="container-padding">
        <nav
          class="navbar-expand-lg bg-body-tertiary flex-grow-1 shadow-5-strong"
        >
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <router-link to="/" class="nav-link">Home</router-link>
            </li>
            <li class="nav-item">
              <router-link to="/destination" class="nav-link"
                >Destinations</router-link
              >
            </li>
            <li class="nav-item">
              <router-link to="/about" class="nav-link">About Us</router-link>
            </li>
            <li class="nav-item">
              <router-link to="/register" class="nav-link"
                >Register</router-link
              >
            </li>
            <li class="nav-item">
              <router-link to="/login" class="nav-link">Login</router-link>
            </li>
          </ul>
        </nav>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "Header",
};
</script>

<style scoped>
* {
  background-color: #5f7287;
  background-position: static;
}

.container {
  background-color: #78889a;
}
nav .navbar {
  padding: 14px 16px;

  background-color: #f8f9fa; /* Change background color */
  padding: 15px; /* Add padding for better appearance */
  /* Add border radius for rounded corners */
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Add box shadow for depth */
}
nav ul li {
  transition: 0.9s all;
}
.navbar-nav .nav-link {
  color: #333; /* Change link color */
  font-size: larger;
  font-weight: bold; /* Make link text bold */
  padding: 3px; /* Add padding to links */
  text-indent: 35px;
}

.navbar-nav .nav-link:hover {
  color: blue; /* Change link color on hover */
}

.form-control {
  border-color: #ced4da; /* Change input border color */
}

.btn-outline-success {
  color: #333; /* Change button text color */
  border-color: #333; /* Change button border color */
}

.btn-outline-success:hover {
  color: #fff; /* Change button text color on hover */
  background-color: #333; /* Change button background color on hover */
  border-color: #333; /* Change button border color on hover */
}
.container-padding {
  padding-bottom: 5px;
}
</style>
