<template>
  <div class="about-page">
    <div class="container py-5">
      <!-- STORY SECTION -->
      <div class="row align-items-center mb-5">
        <div class="col-md-6 text-center">
          <img
            src="../assets/image.png"
            class="img-fluid rounded shadow mx-auto d-block"
            style="max-width: 400px; object-fit: cover" />
        </div>

        <div class="col-md-6">
          <h2 class="fw-bold mb-3">Our Purpose</h2>
          <p class="text-muted">
            Sunsari Explorer was built to bring attention to the hidden gems of
            Eastern Nepal. From cultural landmarks to natural escapes, we aim to
            make exploration simple, meaningful, and accessible for everyone.
          </p>
          <p class="text-muted">
            Instead of scattered travel information, we organize destinations
            into a clean, structured platform so users can discover places with
            clarity and confidence.
          </p>
        </div>
      </div>

      <!-- JOURNEY / TIMELINE -->
      <div class="mb-5">
        <h2 class="text-center fw-bold mb-4">What You Can Do Here</h2>

        <div class="timeline">
          <div class="timeline-item">
            <h5>📍 Discover Locations</h5>
            <p>
              Find important cultural and natural destinations across Sunsari.
            </p>
          </div>

          <div class="timeline-item">
            <h5>🗺️ View Real Maps</h5>
            <p>
              Get direct access to Google Maps locations for easy navigation.
            </p>
          </div>

          <div class="timeline-item">
            <h5>📖 Learn History</h5>
            <p>
              Understand the meaning and background behind each destination.
            </p>
          </div>

          <div class="timeline-item">
            <h5>🌄 Explore Virtually</h5>
            <p>
              Experience Eastern Nepal visually before visiting in real life.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {};
</script>

<style scoped>
/* HERO */
.hero {
  height: 300px;
  background:
    linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
    url("../assets/about-hero.jpg");
  background-size: cover;
  background-position: center;
}

/* TIMELINE STYLE */
.timeline {
  max-width: 800px;
  margin: auto;
}

.timeline-item {
  background: #fff;
  border-left: 4px solid #0d6efd;
  padding: 15px 20px;
  margin-bottom: 15px;
  border-radius: 8px;
  box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
}

/* IMPACT SECTION */
.impact {
  background: linear-gradient(135deg, #16273f, #082244);
}
</style>
