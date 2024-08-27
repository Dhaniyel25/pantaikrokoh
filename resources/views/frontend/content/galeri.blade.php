<!-- Galeri section -->
<section class="section" id="galeri">
    <div class="container px-4">
        <div class="row gx-4 justify-content-center">
            <div class="col-lg-12">
                <h2 class="section-title">Galeri</h2>
                <div class="gallery-container">
                    @foreach ($galeri as $item)
                        <div class="gallery-item">
                            <img src="{{ asset('images/' . $item->gambar) }}" alt="Gambar" onclick="openModal(this)">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal for zoomed image -->
<div id="imageModal" class="modal" onclick="closeModal()">
    <span class="close">&times;</span>
    <img class="modal-content" id="modalImage">
</div>

<style>
    .section {
        position: relative;
        overflow: hidden;
        background-color: #d3d3d3; /* Light gray background color */
    }

    .gallery-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 0; /* Remove gap between images */
        margin-top: 50px; /* Add margin-top to create space between title and gallery */
    }

    .gallery-item {
        overflow: hidden;
        border-radius: 5px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease-in-out;
        cursor: pointer;
    }

    .gallery-item img {
        width: 100%;
        height: 200px; /* Fixed height */
        object-fit: cover; /* Maintain aspect ratio and crop */
    }

    .gallery-item:hover {
        transform: scale(1.05);
    }

    .section-title {
        text-align: center;
        margin-bottom: 0; /* Remove margin-bottom to bring the title closer to the top */
        padding-top: 0; /* Remove top padding */
        margin-top: -40px; /* Use negative margin to bring the title closer to the top */
        font-size: 2.5em;
        color: #333;
    }

    /* Modal styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        padding-top: 60px;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.8);
    }

    .modal-content {
        margin: auto;
        display: block;
        max-width: 80%;
        max-height: 80%;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .close {
        position: absolute;
        top: 30px;
        right: 35px;
        color: #fff;
        font-size: 40px;
        font-weight: bold;
        transition: 0.3s;
        cursor: pointer;
    }

    .close:hover,
    .close:focus {
        color: #bbb;
        text-decoration: none;
        cursor: pointer;
    }

    /* Responsive styles */
    @media (max-width: 576px) {
        .gallery-container {
            grid-template-columns: repeat(4, 1fr); /* 4 images per row */
            gap: 0; /* Remove gap between images */
        }
        .gallery-item {
            margin-bottom: 0; /* Remove bottom margin */
        }
        .gallery-item img {
            width: 100%;
            height: 100px; /* Adjust height to make images square */
            object-fit: cover; /* Ensure images are cropped to fit the square */
            border-radius: 0; /* Remove border radius for seamless look */
        }
    }
</style>

<script>
    function openModal(element) {
        var modal = document.getElementById('imageModal');
        var modalImg = document.getElementById('modalImage');
        modal.style.display = "block";
        modalImg.src = element.src;
    }

    function closeModal() {
        var modal = document.getElementById('imageModal');
        modal.style.display = "none";
    }
</script>
