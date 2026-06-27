<template>
  <div class="container py-5">
    <!-- TITLE -->
    <div class="text-center mb-4">
      <h1 class="title mb-3">Explore Beautiful Destinations</h1>

      <!-- SEARCH (UI ONLY - NO BACKEND CHANGE) -->
      <div class="search-box mx-auto">
        <input
          type="text"
          class="form-control search-input"
          placeholder="Search destinations..." />
      </div>
    </div>

    <!-- GRID -->
    <div class="row g-4">
      <!-- Koshi Barrage -->
      <div class="col-md-6">
        <div class="card shadow destination-card">
          <div class="image-wrapper">
            <img src="../assets/koshibarrage.jpg" class="card-img-top" />
          </div>

          <div class="card-body">
            <h4>Koshi Barrage</h4>
            <p>
              Built in 1959, Koshi Barrage is one of the most important water
              projects in South Asia, showcasing engineering excellence.
            </p>

            <div class="d-flex gap-2">
              <a
                href="https://www.google.com/maps?q=Koshi+Barrage"
                target="_blank"
                class="btn btn-outline-primary btn-sm">
                View on Google Maps
              </a>

              <button
                class="btn btn-dark btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#exampleModal">
                See Details
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Vijayapur -->
      <div class="col-md-6">
        <div class="card shadow destination-card">
          <div class="image-wrapper">
            <img src="../assets/Viayapur.jpg" class="card-img-top" />
          </div>

          <div class="card-body">
            <h4>Vijayapur Hill</h4>
            <p>
              A peaceful hill in Dharan offering scenic views, hiking trails,
              and a calm escape from city life.
            </p>

            <div class="d-flex gap-2">
              <a
                href="https://www.google.com/maps?q=Vijayapur+Hill+Dharan"
                target="_blank"
                class="btn btn-outline-primary btn-sm">
                View on Google Maps
              </a>

              <button
                class="btn btn-dark btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#exampleModal">
                See Details
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Budhasubba -->
      <div class="col-md-6">
        <div class="card shadow destination-card">
          <div class="image-wrapper">
            <img src="../assets/Budhasubba.jpg" class="card-img-top" />
          </div>

          <div class="card-body">
            <h4>Budhasubba Temple</h4>
            <p>A sacred temple in Dharan visited by Hindus and Kiratis.</p>

            <div class="d-flex gap-2">
              <a
                href="https://www.google.com/maps?q=Budhasubba+Temple"
                target="_blank"
                class="btn btn-outline-primary btn-sm">
                View on Google Maps
              </a>

              <button
                class="btn btn-dark btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#exampleModal">
                See Details
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Chausathi -->
      <div class="col-md-6">
        <div class="card shadow destination-card">
          <div class="image-wrapper">
            <img src="../assets/Chausathi.jpg" class="card-img-top" />
          </div>

          <div class="card-body">
            <h4>Chausathi Bigha</h4>
            <p>A peaceful picnic spot known for greenery and natural beauty.</p>

            <div class="d-flex gap-2">
              <a
                href="https://www.google.com/maps?q=Chausathi+Bigha+Dharan"
                target="_blank"
                class="btn btn-outline-primary btn-sm">
                View on Google Maps
              </a>

              <button
                class="btn btn-dark btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#exampleModal">
                See Details
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Clock Tower -->
      <div class="col-md-6">
        <div class="card shadow destination-card">
          <div class="image-wrapper">
            <img src="../assets/Dharan.jpg" class="card-img-top" />
          </div>

          <div class="card-body">
            <h4>Dharan Clock Tower</h4>
            <p>A historic landmark located in Bhanu Chowk, Dharan.</p>

            <div class="d-flex gap-2">
              <a
                href="https://www.google.com/maps?q=Dharan+Clock+Tower"
                target="_blank"
                class="btn btn-outline-primary btn-sm">
                View on Google Maps
              </a>

              <button
                class="btn btn-dark btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#exampleModal">
                See Details
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- CRUD BUTTON -->
    <div class="text-center mt-5">
      <button
        class="btn btn-primary px-4"
        data-bs-toggle="modal"
        data-bs-target="#exampleModal">
        Add New Destination
      </button>
    </div>

    <!-- MODAL (UNCHANGED BACKEND LOGIC) -->
    <div class="modal fade" id="exampleModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Destinations</h5>
            <button class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>

          <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">
              Close
            </button>
            <button class="btn btn-primary">Save</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";
export default {
  methods: {
    async addDestinations(a) {
      console.log("dest added");
    },
  },
};
</script>

<style scoped>
.title {
  font-size: 2.3rem;
  font-weight: 800;
  color: #1f2d3d;
}

/* SEARCH */
.search-box {
  max-width: 400px;
}

.search-input {
  border-radius: 30px;
  padding: 10px 15px;
}

/* CARD */
.destination-card {
  border-radius: 18px;
  overflow: hidden;
  transition: 0.3s ease;
  border: none;
}

.destination-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
}

/* IMAGE HOVER */
.image-wrapper {
  overflow: hidden;
}

.card-img-top {
  height: 220px;
  object-fit: cover;
  transition: 0.4s ease;
}

.destination-card:hover .card-img-top {
  transform: scale(1.1);
}

/* TEXT */
p {
  color: #555;
  line-height: 1.6;
}
</style>
