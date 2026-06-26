<footer class="dala-footer">
    <div class="container py-4">
        <div class="row gy-4">

            <div class="col-md-4">
                <h6 class="dala-footer-title">DALA Beauty</h6>
                <p class="dala-footer-text mb-0">
                    Magazin online de produse make-up. Calitate, rapiditate și încredere.
                </p>

                <ul class="list-unstyled dala-footer-links mt-3">
                    <li><a href="{{ url('/') }}">Acasă</a></li>
                    <li><a href="{{ url('/brands') }}">Branduri</a></li>
                    <li><a href="{{ url('/cart') }}">Coș</a></li>
                </ul>
            </div>

            <div class="col-md-4">
                <h6 class="dala-footer-title">Linkuri utile</h6>
                <ul class="list-unstyled dala-footer-links mb-0">
                    <li><a href="{{ route('pages.terms') }}">Termeni și condiții</a></li>
                    <li><a href="{{ route('pages.privacy') }}">Politica de confidențialitate</a></li>
                    <li><a href="{{ route('pages.cookies') }}">Cookies</a></li>
                    <li><a href="{{ route('pages.rights') }}">Drepturile utilizatorului</a></li>

                </ul>
            </div>

            <div class="col-md-4">
                <h6 class="dala-footer-title">Contact</h6>
                <p class="dala-footer-text mb-1">
                    Email: contact@dala.ro
                </p>
                <p class="dala-footer-text mb-1">
                    Telefon: 0753310200
                </p>
                <p class="dala-footer-text mb-2">
                    Adresă: Cluj-Napoca, România
                </p>
            </div>



            <div class="dala-footer-social mt-2">
                <a href="https://www.instagram.com/botis_laura/" 
                target="_blank" 
                rel="noopener"
                aria-label="Instagram DALA Beauty">
                    <i class="bi bi-instagram"></i>
                </a>

                <a href="https://www.facebook.com/dana.botis.94/" 
                target="_blank" 
                rel="noopener"
                aria-label="Facebook DALA Beauty">
                    <i class="bi bi-facebook"></i>
                </a>
            </div>
            <div class="dala-footer-payments mt-3">
                <span class="dala-footer-payment-label">Metode de plată acceptate</span>

                <div class="d-flex gap-3 mt-2">
                    <i class="bi bi-credit-card dala-payment-icon" title="Card bancar"></i>
                    <i class="bi bi-cash-coin dala-payment-icon" title="Plată cash"></i>
                </div>
            </div>
            <div class="footer-legal d-flex flex-wrap gap-3 justify-content-center mt-4">

                <a href="https://anpc.ro/ce-este-sal/" target="_blank" rel="noopener">
                    <img src="{{ asset('images/anpc-sal.jpg') }}"
                        alt="ANPC - Solutionarea alternativa a litigiilor"
                        class="footer-badge">
                </a>

                <a href="https://ec.europa.eu/consumers/odr" target="_blank" rel="noopener">
                    <img src="{{ asset('images/anpc-sol.jpg') }}"
                        alt="ANPC - Solutionarea online a litigiilor"
                        class="footer-badge">
                </a>

            </div>
            <div class="col-12">
                <p class="dala-footer-text text-center mb-0 mt-2">
                    © {{ date('Y') }} DALA Beauty
                </p>
            </div>



        </div>
    </div>
</footer>
