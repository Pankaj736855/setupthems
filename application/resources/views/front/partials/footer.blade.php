 <!-- Footer Start -->
    <footer class="main-footer bg-section dark-section">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 col-lg-12">
                    <!-- About Footer Start -->
                    <div class="footer-about">
                        <!-- About Footer Content Start -->
                        <div class="about-footer-content">
                            <h3>Subscribe to Receive Helpful Pet Care Insights</h3>
                        </div>
                        <!-- About Footer Content End -->

                        <!-- Newsletter Form Start -->
                        <div class="footer-newsletter-form">
                            <form id="newslettersForm" action="#" method="POST">
                                <div class="form-group">
                                    <input type="email" name="mail" class="form-control" id="mail" placeholder="Enter Your E-mail Address *" required="">
                                    <button type="submit" class="newsletter-btn"><img src="images/arrow-white.svg" alt=""></button>
                                </div>
                            </form>
                        </div>
                        <!-- Newsletter Form End -->
                    </div>
                    <!-- About Footer End -->
                </div>

                <div class="col-xl-7 col-lg-12">
                    <!-- Footer Links Box Start -->
                    <div class="footer-links-box">
                        <!-- Footer Links Start -->
                        <div class="footer-links">
                            <h3>Quick Links</h3>
                            <ul>
                                <li><a href="{{ url('/'); }}">Home</a></li>
                                <li><a href="{{ url('/about-us'); }}">About Us</a></li>
                                <li><a href="{{ url('/products'); }}">Products</a></li>
                                <li><a href="{{ url('/blog'); }}">Blogs</a></li>
                                <li><a href="{{ url('/contact-us'); }}">Contact Us</a></li>
                            </ul>
                        </div>
                        <!-- Footer Links End -->
    
                        <!-- Footer Links Start -->
                        <div class="footer-links">
                            <h3>Categories</h3>
                            <ul>
                                @if(isset($navCategories) && $navCategories->count())
                                    @foreach($navCategories as $category)
                                        <li>
                                            <a href="{{ url('category/'.$category->slug) }}">
                                                {{ $category->title }}
                                            </a>
                                        </li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>
                        <!-- Footer Links End -->

                        <!-- Footer Links Start -->
                        <div class="footer-links footer-contact-links">
                            <h3>Contact Information</h3>
                           <p>                            
                            @php
                                $arr_ph = !empty($company->mobiles)
                                    ? explode(',', $company->mobiles)
                                    : [];
                            @endphp

                            @foreach($arr_ph as $ph)
                                @php
                                    $ph = trim($ph);
                                    $nnb = str_replace('-', '', $ph);
                                @endphp

                                @if(!empty($ph))
                                    <p class="mb-2">
                                       <i class="fa fa-phone me-2"></i>
                                        <a href="tel:{{ $nnb }}" style="color: #fff;">{{ $ph }}</a>
                                    </p>
                                @endif
                            @endforeach
                           </p>
                            <!-- Footer Social Links Start -->
                            <div class="footer-social-links">
                                <h3>Follow Us On Social:</h3>
                                <ul>
                                    @if(isset($sociallinks)&&!empty($sociallinks->facebook))
                                    <li><a href="{{ $sociallinks->facebook; }}" aria-label="Read more about Joaillerie on facebook." target="_blank"><i class="fa-brands fa-facebook"></i></a></li>
                                    @endif
                                    @if(isset($sociallinks)&&!empty($sociallinks->instagram))
                                    <li><a href="{{ $sociallinks->instagram; }}" aria-label="Read more about Joaillerie on instagram." target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                                    @endif
                                    @if(isset($sociallinks)&&!empty($sociallinks->linkedin))
                                    <li><a href="{{ $sociallinks->linkedin; }}" aria-label="Read more about Joaillerie on linkedin." target="_blank"><i class="fa-brands fa-linkedin"></i></a></li>
                                    @endif
                                    @if(isset($sociallinks)&&!empty($sociallinks->twitter))
                                    <li><a href="{{ $sociallinks->twitter; }}" aria-label="Read more about Joaillerie on twitter." target="_blank" ><i class="fa-brands fa-x-twitter"></i></a></li>
                                    @endif
                                    @if(isset($sociallinks)&&!empty($sociallinks->youtube))
                                    <li><a href="{{ $sociallinks->youtube; }}" aria-label="Read more about Joaillerie on youtube." target="_blank" class=""><i class="fa-brands fa-youtube"></i></a></li>
                                    @endif
                                    @if(isset($sociallinks)&&!empty($sociallinks->pinterest))
                                    <li><a href="{{ $sociallinks->pinterest; }}" aria-label="Read more about Joaillerie on pinterest." target="_blank" ><i class="fa-brands fa-pinterest"></i></a></li>
                                    @endif
                                    @if(isset($sociallinks)&&!empty($sociallinks->whatsapp))
                                    <li><a href="{{ $sociallinks->whatsapp; }}" aria-label="Read more about Joaillerie on whatsapp." target="_blank" class="me-0"><i class="fa-brands fa-whatsapp"></i></a></li>
                                    @endif
                                </ul>
                            </div>
                            <!-- Footer Social Links End -->
                        </div>
                        <!-- Footer Links End -->
                    </div>
                    <!-- Footer Links Box End -->
                </div>
            </div>
        
            <div class="col-lg-12">
                <!-- Footer Body Start -->
                <div class="footer-body">
                    <!-- Footer Logo Start -->
                    <div class="footer-logo">
                       <a href="{{ url('/'); }}" style="color: #fff;">
                        <img src="{{ asset('basedir/uploads/companysettings/'.$company->bc_img) }}" alt="{{ $company->bc_img_alt; }}">
                     </a>
                    </div>
                    <!-- Footer Logo End -->

                    <!-- Footer Contact List Start -->
                    <div class="footer-contact-list">
                        <!-- Footer Contact Item Start -->
                        <div class="footer-contact-item">
                            <h3>Say Hello!</h3>
                            @php 
                        if(isset($company->emails)&&!empty($company->emails)){
                           $arremails=explode(',',$company->emails);
                        }
                     @endphp
                     @foreach($arremails as $em)
                            <p><a href="{{ $em; }}"></a></p>
                             @endforeach
                        </div>
                        <!-- Footer Contact Item End -->

                        <!-- Footer Contact Item Start -->
                        <div class="footer-contact-item">
                            <h3>Working Hours</h3>
                            <p>Mon - Sat : 9am to 7pm, Sunday : Holiday</p>
                        </div>
                        <!-- Footer Contact Item End -->

                        <!-- Footer Contact Item Start -->
                        <div class="footer-contact-item">
                            <h3>Phone Number</h3>
                            <p>                            
                            @php
                                $arr_ph = !empty($company->mobiles)
                                    ? explode(',', $company->mobiles)
                                    : [];
                            @endphp

                            @foreach($arr_ph as $ph)
                                @php
                                    $ph = trim($ph);
                                    $nnb = str_replace('-', '', $ph);
                                @endphp

                                @if(!empty($ph))
                                    <p class="mb-2">
                                       <i class="fa fa-phone me-2"></i>
                                        <a href="tel:{{ $nnb }}" style="color: #fff;">{{ $ph }}</a>
                                    </p>
                                @endif
                            @endforeach
                           </p> 
                        </div>
                        <!-- Footer Contact Item End -->
                    </div>
                    <!-- Footer Contact List End -->
                </div>
                <!-- Footer Body End -->
            </div>

            <div class="col-lg-12">
                <div class="footer-copyright-text">
                    <p>
                        Copyright © {{ date('Y') }}
                        {!! $commoncodes->copyright ?? '' !!}
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Footer End -->
    
    <!-- Jquery Library File -->
    <script src="{{ asset('basedir/web'); }}/js/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap js file -->
    <script src="{{ asset('basedir/web'); }}/js/bootstrap.min.js"></script>
    <!-- Validator js file -->
    <script src="{{ asset('basedir/web'); }}/js/validator.min.js"></script>
    <!-- SlickNav js file -->
    <script src="{{ asset('basedir/web'); }}/js/jquery.slicknav.js"></script>
    <!-- Swiper js file -->
    <script src="{{ asset('basedir/web'); }}/js/swiper-bundle.min.js"></script>
    <!-- Counter js file -->
    <script src="{{ asset('basedir/web'); }}/js/jquery.waypoints.min.js"></script>
    <script src="{{ asset('basedir/web'); }}/js/jquery.counterup.min.js"></script>
    <!-- Magnific js file -->
    <script src="{{ asset('basedir/web'); }}/js/jquery.magnific-popup.min.js"></script>
    <!-- SmoothScroll -->
    <script src="{{ asset('basedir/web'); }}/js/SmoothScroll.js"></script>
    <!-- Parallax js -->
    <script src="{{ asset('basedir/web'); }}/js/parallaxie.js"></script>
    <!-- MagicCursor js file -->
    <script src="{{ asset('basedir/web'); }}/js/gsap.min.js"></script>
    <script src="{{ asset('basedir/web'); }}/js/magiccursor.js"></script>
    <!-- Text Effect js file -->
    <script src="{{ asset('basedir/web'); }}/js/SplitText.min.js"></script>
    <script src="{{ asset('basedir/web'); }}/js/ScrollTrigger.min.js"></script>
    <!-- YTPlayer js File -->
    <script src="{{ asset('basedir/web'); }}/js/jquery.mb.YTPlayer.min.js"></script>
    <!-- Wow js file -->
    <script src="{{ asset('basedir/web'); }}/js/wow.min.js"></script>
    <!-- Main Custom js file -->
    <script src="{{ asset('basedir/web'); }}/js/function.js"></script>
	<script src="{{ asset('basedir/web'); }}/js/theme-panel-dynamic.js"></script>





@stack('scripts')
</body>
</html>