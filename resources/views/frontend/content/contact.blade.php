<section id="contact" class="section" style="position: relative; background-image: url('/images/contact.jpg'); background-size: cover; background-position: center;">
    <!-- Overlay -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5);"></div>
    <div class="container px-4" style="position: relative; z-index: 1;">
        <div class="row gx-4 justify-content-center">
            <div class="col-lg-8 text-center text-white">
                <h2>Contact</h2>
                <p class="lead">
                    @foreach ($kontaks as $kontak)
                        Nomor HP: {{ $kontak->no_hp ?? 'Nomor HP belum tersedia.' }}<br>
                        Email: {{ $kontak->surel ?? 'Email belum tersedia.' }}<br><br>
                    @endforeach
                </p>
                <div class="social-icons">
                    <a href="https://www.instagram.com/pantai_krokoh_gunungkidul?igsh=MWpmZTZkbnVmeTNhNQ==" target="_blank" class="mx-2 text-white">
                        <i class="fab fa-instagram fa-2x"></i>
                    </a>
                    <a href="https://wa.me/6281287468462" target="_blank" class="mx-2 text-white">
                        <i class="fab fa-whatsapp fa-2x"></i>
                    </a>
                    <a href="https://www.tiktok.com/@pantai_krokoh_gunugkidul?_t=8pCI8etCuwB&_r=1" target="_blank" class="mx-2 text-white">
                        <i class="fab fa-tiktok fa-2x"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
