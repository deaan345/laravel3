<x-header />

 <!-- SECTION EKSTRAKURIKULER -->
<section class="my-4">
  <div class="container">
    <h2 class="text-center mb-4 fw-bold">Ekstrakurikuler</h2>
    
    <div class="row g-4 justify-content-center">
      @foreach($data as $item)
        <div class="col-md-4 col-sm-6">
          <div class="card h-100 shadow-sm">
            <img src="{{ asset($item->foto) }}" class="card-img-top" alt="{{ $item->nama }}"
                 style="height: 250px; object-fit: cover;">
            <div class="card-body d-flex align-items-center justify-content-center">
              <h5 class="card-title text-center mb-0">{{ $item->nama_eskul }}</h5>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
<!-- TUTUP SECTION EKSTRAKURIKULER -->

<!-- ====== Footer SMKN 4 Tasikmalaya ====== -->
<footer class="bg-dark text-light pt-5 pb-3">
  <div class="container">
    <div class="row">

      <!-- Alamat Sekolah -->
      <div class="col-md-3 mb-4">
        <h5 class="fw-bold">Alamat Sekolah</h5>
        <address class="mb-2">
          SMK Negeri 4 Tasikmalaya<br>
          Jl. Depok, Sukamenak,<br>
          Purbaratu, Kota Tasikmalaya,<br>
          Jawa Barat 46196<br>
          <abbr title="Telepon">Tel:</abbr> (0265) 123456
        </address>
        <a href="https://www.google.com/maps/search/?api=1&query=SMKN+4+Tasikmalaya"
           target="_blank" rel="noopener"
           class="btn btn-sm btn-outline-light">
          Lihat di Google Maps
        </a>
      </div>

      <!-- Peta Google Maps -->
      <div class="col-md-3 mb-4">
        <h5 class="fw-bold">Lokasi Kami</h5>
        <div class="ratio ratio-4x3">
          <iframe
            src="https://www.google.com/maps?q=SMKN%204%20Tasikmalaya&output=embed"
            style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
      </div>

      <!-- SNS -->
      <div class="col-md-3 mb-4">
        <h5 class="fw-bold">Ikuti Kami</h5>
        <ul class="list-unstyled d-flex gap-3">
          <li><a href="https://facebook.com/" target="_blank" rel="noopener" class="text-light">
            <i class="bi bi-facebook fs-4"></i>
          </a></li>
          <li><a href="https://instagram.com/" target="_blank" rel="noopener" class="text-light">
            <i class="bi bi-instagram fs-4"></i>
          </a></li>
          <li><a href="https://twitter.com/" target="_blank" rel="noopener" class="text-light">
            <i class="bi bi-twitter fs-4"></i>
          </a></li>
          <li><a href="https://youtube.com/" target="_blank" rel="noopener" class="text-light">
            <i class="bi bi-youtube fs-4"></i>
          </a></li>
        </ul>
      </div>

      <!-- Tautan Eksternal -->
      <div class="col-md-3 mb-4">
        <h5 class="fw-bold">Tautan Eksternal</h5>
        <ul class="list-unstyled">
          <li><a href="https://smkn4-tsm.sch.id" target="_blank" rel="noopener" class="text-light text-decoration-none">Website Resmi</a></li>
          <li><a href="https://www.kemdikbud.go.id" target="_blank" rel="noopener" class="text-light text-decoration-none">Kemdikbud</a></li>
          <li><a href="https://disdik.jabarprov.go.id" target="_blank" rel="noopener" class="text-light text-decoration-none">Disdik Jawa Barat</a></li>
        </ul>
      </div>

    </div>

    <hr class="border-light">

    <div class="text-center">
      <small>&copy; 2025 SMKN 4 Tasikmalaya. All rights reserved.</small>
    </div>
  </div>
</footer>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
