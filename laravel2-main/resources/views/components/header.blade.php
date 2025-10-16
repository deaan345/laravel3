<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/bs.min.css">
  <title>Website Resmi SMKN 4 Tasikmalaya</title>
</head>
<body>
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <nav class="navbar navbar-expand-lg bg-body-tertiary my-4 shadow-lg rounded-3 navbar-light bg-light">
  <div class="container-fluid">
    <img src="https://upload.wikimedia.org/wikipedia/id/9/9e/Logo_SMK_Negeri_4_Tasikmalaya.png" alt="" width="50px" height="50px">
    <a class="navbar-brand" href="#">SMKN 4 Tasikmalaya</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link {{ request()->is ("beranda") ? "active" : false}}" aria-current="page" href="/">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->is ("profil") ? "active" : false}}" aria-current="page" href="/profil">Profil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->is ("ekstrakulikuler") ? "active" : false}}" aria-current="page" href="/ekstrakulikuler">Ekstrakulikuler</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->is ("galeri") ? "active" : false}}" aria-current="page" href="/galeri">Galeri</a>
        </li>
         <li class="nav-item">
          <a class="nav-link {{ request()->is ("galeri") ? "active" : false}}" aria-current="page" href="/about">About</a>
        </li>
    </div>
  </div>
</nav>
      </div>
    </div>