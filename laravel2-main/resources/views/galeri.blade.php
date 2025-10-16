<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/bs.min.css">
  <title>Website Resmi SMKN 4 Tasikmalaya</title>
</head>
<body>
<x-header/>

 <!-- SECTION GALERI -->
<div class="container my-4">
  <h2 class="text-center mb-5 fw-bold">Galeri</h2>

  <div class="d-flex flex-wrap justify-content-center gap-3">
    @foreach($data as $item)
      <div style="width: 18%;">
        <div class="card h-100">
          <img 
            src="{{ asset($item->foto) }}" 
            class="card-img-top rounded-3" 
            alt="foto" 
            style="object-fit: cover; height: 300px; width: 100%;">
        </div>
      </div>
    @endforeach
  </div>
</div>
<!-- TUTUP SECTION GALERI -->


   <!-- ====== Footer SMKN 4 Tasikmalaya ====== -->
<footer class="bg-dark text-light pt-5 pb-3 my-5">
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

      <!-- SNS (Social Media) -->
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

      <!-- Link Eksternal -->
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

    <!-- Copyright -->
    <div class="text-center">
      <small>&copy; 2025 SMKN 4 Tasikmalaya. All rights reserved.</small>
    </div>
  </div>
</footer>

<!-- Bootstrap Icons untuk ikon SNS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

</body>
</html>
 