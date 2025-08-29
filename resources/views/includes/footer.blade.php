<footer id="footer" class="footer position-relative light-background mt-5 pt-5">

    <div class="container">
        <div class="row gy-5">

            <!-- Brand & Description -->
            <div class="col-lg-4">
                <div class="footer-brand">
                    <a href="index.html" class="logo d-flex align-items-center mb-3">
                        <img src="{{ asset('assets/img/Logo.png') }}" alt="Logo" class="h-16 lg:h-20 w-auto">
                        <span class="sitename">RPTRA Info</span>
                    </a>
                    <p class="tagline">Temukan, Nikmati, dan Manfaatkan Ruang Publik Ramah Anak.</p>

                    <div class="social-links mt-4">
                        <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        <a href="#" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" aria-label="Dribbble"><i class="bi bi-dribbble"></i></a>
                    </div>
                </div>
            </div>

            <!-- Links (Featured Artikel per Kota) -->
            <div class="col-lg-8">
                <div class="row">
                    @foreach ($featuredsFooter as $city => $articles)
                        <div class="col-md-6 col-lg-4 footer-section">
                            <h5 class="fw-bold">{{ $city }}</h5>
                            <ul class="list-unstyled">
                                @foreach ($articles as $article)
                                    <li>
                                        <a href="{{ route('article.show', $article->slug) }}">
                                            {{ $article->title }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    <!-- Bottom -->
    <div class="footer-bottom mt-4 pt-3">
        <div class="container text-center">
            <p class="mb-0">© <strong>RPTRA Info</strong>. All rights reserved.</p>
        </div>
    </div>

</footer>
