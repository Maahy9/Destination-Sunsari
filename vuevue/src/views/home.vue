<template>
  <div>
    <!-- Hero Section -->
    <section class="hero-section text-white">
      <div class="container text-center">
        <h1 class="display-3 fw-bold">Explore Nepal</h1>
        <p class="lead">
          Discover the beauty, culture, history and traditions of Nepal.
        </p>

        <a href="#about" class="btn btn-light btn-lg mt-3"> Learn More </a>
      </div>
    </section>

    <!-- About Section -->
    <section id="about" class="container py-5">
      <div class="row align-items-center">
        <!-- Text -->
        <div class="col-lg-6">
          <h2 class="fw-bold mb-4">Welcome to Nepal</h2>

          <p>
            Nepal is a nation rich in history, culture, and natural beauty. From
            the ancient streets of Bhaktapur to the peaceful waters of
            Ranipokhari, every corner tells a story.
          </p>

          <p>
            Although geographically small, Nepal offers incredible diversity.
            The country is divided into seven provinces, each with its own
            languages, traditions, festivals, and unique identity.
          </p>

          <p>
            Visitors can experience historical landmarks, spiritual temples,
            mountain landscapes, and vibrant local communities that have
            preserved their heritage for generations.
          </p>

          <p>
            One such destination is Dharan, a rapidly growing city known for its
            natural beauty, scenic hiking routes, and cultural landmarks.
          </p>
        </div>

        <!-- Carousel -->
        <div class="col-lg-6">
          <div
            id="carouselExampleInterval"
            class="carousel slide shadow rounded overflow-hidden"
            data-bs-ride="carousel">
            <div class="carousel-inner">
              <div
                v-for="(slide, index) in slides"
                :key="index"
                :class="['carousel-item', { active: index === 0 }]"
                data-bs-interval="4000">
                <img
                  :src="slide.image"
                  class="d-block w-100 carousel-image"
                  :alt="slide.title" />
              </div>
            </div>

            <button
              class="carousel-control-prev"
              type="button"
              data-bs-target="#carouselExampleInterval"
              data-bs-slide="prev">
              <span class="carousel-control-prev-icon"></span>
            </button>

            <button
              class="carousel-control-next"
              type="button"
              data-bs-target="#carouselExampleInterval"
              data-bs-slide="next">
              <span class="carousel-control-next-icon"></span>
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- Highlights Section -->
    <section class="bg-light py-5">
      <div class="container">
        <h2 class="text-center fw-bold mb-5">Why Visit Nepal?</h2>

        <div class="row g-4">
          <div class="col-md-4">
            <div class="card h-100 shadow border-0">
              <div class="card-body text-center">
                <h3>🏛 Heritage</h3>
                <p>
                  Explore centuries-old temples, palaces, and UNESCO World
                  Heritage Sites.
                </p>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="card h-100 shadow border-0">
              <div class="card-body text-center">
                <h3>🌿 Nature</h3>
                <p>
                  Enjoy mountains, forests, rivers, lakes, and breathtaking
                  landscapes.
                </p>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="card h-100 shadow border-0">
              <div class="card-body text-center">
                <h3>🎉 Culture</h3>
                <p>
                  Experience diverse traditions, festivals, languages, and local
                  communities.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Featured Destinations -->
    <section class="container py-5">
      <h2 class="text-center fw-bold mb-5">Featured Destinations</h2>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="card destination-card h-100">
            <div class="card-body">
              <h4>Dharan</h4>
              <p>
                A beautiful city known for hiking trails, cultural diversity,
                and breathtaking viewpoints.
              </p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card destination-card h-100">
            <div class="card-body">
              <h4>Bhaktapur</h4>
              <p>
                A historic city filled with ancient architecture and rich Newari
                culture.
              </p>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card destination-card h-100">
            <div class="card-body">
              <h4>Barahakshetra</h4>
              <p>
                One of Nepal's most sacred pilgrimage sites, located near the
                Koshi River.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Statistics -->
    <section class="stats-section text-white py-5">
      <div class="container">
        <div class="row text-center">
          <div class="col-md-3">
            <h1>7</h1>
            <p>Provinces</p>
          </div>

          <div class="col-md-3">
            <h1>77</h1>
            <p>Districts</p>
          </div>

          <div class="col-md-3">
            <h1>10+</h1>
            <p>UNESCO Sites</p>
          </div>

          <div class="col-md-3">
            <h1>100+</h1>
            <p>Festivals</p>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
const slides = [
  {
    title: "Barju Taal",
    image: new URL("../assets/Barju Taal.jpg", import.meta.url).href,
  },
  {
    title: "Budhasubba",
    image: new URL("../assets/Budhasubba.jpg", import.meta.url).href,
  },
  {
    title: "Nepal",
    image: new URL("../assets/tourist1.png", import.meta.url).href,
  },
];
</script>

<style scoped>
.hero-section {
  min-height: 70vh;
  display: flex;
  align-items: center;
  background:
    linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)),
    url("../assets/tourist1.png");
  background-size: cover;
  background-position: center;
}

.carousel-image {
  height: 450px;
  object-fit: cover;
}
.carousel-inner img {
  width: 100%;
  height: auto;
}
.card {
  transition: all 0.3s ease;
}

.card:hover {
  transform: translateY(-8px);
}

.destination-card {
  border: none;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.stats-section {
  background: #0d6efd;
}

h1,
h2,
h3,
h4 {
  font-weight: 700;
}

p {
  line-height: 1.8;
}
</style>

<script></script>
