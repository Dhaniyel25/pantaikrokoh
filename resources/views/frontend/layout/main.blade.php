<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Wisata-Pantai Krokoh</title>
    <link rel="icon" href="{{ asset('assets/storage/icons8-globe-32.ico') }}" type="image/x-icon">
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="{{ asset('assets-fe/css/styles.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .gallery-container {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 0;
        }
        .gallery-item {
            overflow: hidden;
            position: relative;
        }
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .section-title {
            text-align: center;
            margin-bottom: 20px;
        }
        .section {
            padding: 60px 0;
        }

        .about-text {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            text-align: justify;
        }

        .about-text p {
            flex: 1 1 30%;
            margin: 0 10px 10px 0;
            box-sizing: border-box;
        }

        @media (max-width: 992px) {
            .gallery-container {
                grid-template-columns: repeat(auto-fit, minmax(50%, 1fr));
            }

            .about-text p {
                flex: 1 1 45%;
            }
        }

        @media (max-width: 768px) {
            .gallery-container {
                grid-template-columns: repeat(auto-fit, minmax(100%, 1fr));
            }

            .about-text p {
                flex: 1 1 100%;
            }
        }
    </style>
</head>
<body id="page-top">
<!-- Navigation-->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top" id="mainNav">
    <div class="container px-4">
        <a class="navbar-brand" href="#page-top">Pantai Krokoh</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>
<!-- Header-->
<header class="text-white" style="position: relative; background-image: url('/images/photo_2024-08-26_22-44-44 (2).jpg'); background-size: cover; background-position: center; min-height: 100vh;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5);"></div>
    <div class="container px-4 text-center" style="position: relative; z-index: 1;">
        <h1 class="fw-bolder" style="color: #FFFAF0;">Selamat Datang di Pantai Krokoh</h1> <!-- Menggunakan warna putih floral -->
        <p class="lead" style="color: #FFD700;">Salah Satu Tempat Hidden Gem Terbaik Yang Ada di Yogyakarta</p> <!-- Menggunakan warna emas -->
        <a class="btn btn-lg btn-light" href="#about" style="color: #000000;">Oke Gasss!</a> <!-- Menggunakan warna hitam -->
    </div>
</header>


@include('frontend.content.about')
@include('frontend.content.galeri')
@include('frontend.content.contact')

<!-- Footer-->
<footer class="py-5 bg-dark">
    <div class="container px-4">
        <p class="m-0 text-center text-white">&copy; Wisata-Pantai Krokoh 2024</p>
    </div>
</footer>
<!-- Bootstrap core JS-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Core theme JS-->
<script src="{{ asset('assets-fe/js/scripts.js') }}"></script>

</body>
</html>
