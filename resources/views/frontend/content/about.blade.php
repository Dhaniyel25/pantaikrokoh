<section id="about" class="section" style="background-color: #f5f5f5; padding: 60px 0; color: #333;">
    <div class="container px-4" style="padding-left: 20px; padding-right: 20px;">
        <div class="row gx-4 justify-content-center">
            <div class="col-lg-10">
                <h2 class="text-center" style="margin-top: -20px;">About</h2>
                <div class="about-text" style="margin-top: 40px; text-align: justify; text-indent: 2em;">
                    @foreach($deskripsis as $deskripsi)
                        {!! nl2br(e($deskripsi->deskripsi ?? 'Deskripsi belum tersedia.')) !!}
                        <br><br>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<style>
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
        .about-text p {
            flex: 1 1 45%;
        }
    }

    @media (max-width: 768px) {
        .about-text p {
            flex: 1 1 100%;
        }
    }
</style>
