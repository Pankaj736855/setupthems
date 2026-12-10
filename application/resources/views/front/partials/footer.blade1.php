

<!-- Footer Start -->
   <footer class="main-footer">
      <div id="sisf-page-footer-top-area-inner"
         class="footer-top-area-inner footer-top--area-inner sisf-content-full-width d-none">
         <div class="container">
            <div class="row">
               <div class="col-md-6 ms-auto me-auto">
                  <h5 class="text-center mb-4">Subscribe now to FOR updates and exclusive offers!</h5>
                  <div class="subscription-container text-center mt-4">
                     <form class="d-flex justify-content-center align-items-center">
                        <input type="email" class="form-control" placeholder="Your email" aria-label="Your email">
                        <button type="submit" class="btn btn-link ms-2">SUBSCRIBE</button>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="sisf-page-footer-middle-area" style="background-image: url('{{ asset('basedir/image/footer-bg.webp'); }}');">
         <div class="container">
            <div class="row">
               <div class="col-lg-4 col-12">
                  <div class="footer-logo">
                     <a href="{{ url('/'); }}">
                        <img src="{{ asset('basedir/uploads/companysettings/'.$company->bc_img) }}" alt="{{ $company->bc_img_alt; }}">
                     </a>
                  </div>
                  <div class="text">
                     <p>{{ $commoncodes->footer_tag_line; }}</p>
                  </div>
                  <!-- Footer Social Link Start -->
                  <div class="footer-social-links">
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
                  <!-- Footer Social Link End -->
               </div>
               <div class="col-lg-3 col-12">
                  <!-- Links Start -->
                  <div class="footer-links">
                     <h3>Quick Links</h3>
                     <ul>
                        <li><a href="{{ url('/'); }}">Home</a></li>
                        <li><a href="{{ url('/about-us'); }}">About Us</a></li>
                        <li><a href="{{ url('/products'); }}">Products</a></li>
                        <li><a href="{{ url('/blog'); }}">Blogs</a></li>
                        <li><a href="{{ url('/contact'); }}">Contact Us</a></li>
                     </ul>
                  </div>
               </div>
               <div class="col-lg-2 col-12">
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
               </div>
               <div class="col-lg-3 col-12">
                  <div class="footer-contact">
                     <h3>Contact</h3>
                     <div class="footer-contact-details">
                        <div class="footer-info-box">
                           <p>
                              {{ $company->address_1; }}
                           </p>
                        </div>
                     </div>

                     @php 
                     if(isset($company->mobiles)&&!empty($company->mobiles)){
                        $arrmbs=explode(',',$company->mobiles);
                     }
                     @endphp
                     @foreach($arrmbs as $ph)
                     <p class="mt-3 mb-3">Tel: {{ $ph; }} </p>
                     @endforeach
                     @php 
                        if(isset($company->emails)&&!empty($company->emails)){
                           $arremails=explode(',',$company->emails);
                        }
                     @endphp
                     @foreach($arremails as $em)
                     <p class="mb-0">{{ $em; }}</p>
                     @endforeach
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="sisf-page-footer-bottom-area">
         <div class="container">
            <div class="footer-copyright">
               <div class="row align-items-center">
                  <div class="col-lg-12 col-md-12 text-center">
                     <div class="footer-copyright-text">
                        <p>Copyright © {{ date('Y'); }} @php echo $commoncodes->copyright; @endphp</p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </footer>

   <div class="rs-video whatsapp-fixed">
      <div class="animate-border">
         <a alt="Whatsapp" class="video-vemo-icon btn-whatsapp" aria-label="WhatsApp" href="https://api.whatsapp.com/send?phone={{ $company->whatsapp_nb; }}&text=Hello, I need some information about Joaillerie" target="_blank">
               <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
                  <path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232"/>
               </svg>
            <!--<div class="sm-red-dot"></div>-->
            <div id="quick-message" class="quick-message line-up">
               <p>
               Continue to Chat
               </p>
               <div class="seta-direita">
               </div>
            </div>
         </a>
      </div>
   </div>
   
   @php
      if(!empty($company->mobiles)){
         $arr_ph=explode(',',$company->mobiles);
      }else{
         $arr_ph=array();
      }
   @endphp
   @if(isset($arr_ph[0]))
   <div class="rightfixed">
      <a class="btn btn-warning call-phone mb-4 d-flex align-items-center" href="tel:{{ $arr_ph[0]; }}" data-bs-toggle="tooltip" data-bs-placement="top" title="Call Now">
      <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-telephone" viewBox="0 0 16 16">
         <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.6 17.6 0 0 0 4.168 6.608 17.6 17.6 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.68.68 0 0 0-.58-.122l-2.19.547a1.75 1.75 0 0 1-1.657-.459L5.482 8.062a1.75 1.75 0 0 1-.46-1.657l.548-2.19a.68.68 0 0 0-.122-.58zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"/>
      </svg>
      </a>
   </div>
   @endif

   <!-- Footer End -->
   <!-- Jquery Library File -->
   <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
   <!-- Bootstrap js file -->
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
   <!-- SlickNav js file -->
   <script src="{{ asset('basedir/web'); }}/js/jquery.slicknav.js"></script>
   <!-- Swiper js file -->
   <script src="{{ asset('basedir/web'); }}/js/swiper-bundle.min.js"></script>
   <!-- Counter js file -->
   <script src="{{ asset('basedir/web'); }}/js/jquery.waypoints.min.js"></script>
   <script src="{{ asset('basedir/web'); }}/js/jquery.counterup.min.js"></script>
   <!-- SmoothScroll -->
   <script src="{{ asset('basedir/web'); }}/js/SmoothScroll.js"></script>
   <!-- MagicCursor js file -->
   <script src="{{ asset('basedir/web'); }}/js/gsap.min.js"></script>
   <!-- Text Effect js file -->
   <script src="{{ asset('basedir/web'); }}/js/SplitText.js"></script>
   <script src="{{ asset('basedir/web'); }}/js/ScrollTrigger.min.js"></script>
   <!-- Wow js file -->
   <script src="{{ asset('basedir/web'); }}/js/wow.js"></script>
   <!-- Main Custom js file -->
   <script src="{{ asset('basedir/web'); }}/js/function.js"></script>
   <script>
	    setTimeout(function () {
          $('#quick-message').slideUp(300, function(){
            $(this).remove();
          });
        }, 9000);
	</script>
   
   <script>
    $(document).ready(function(){
        setTimeout(function () {
            if(sessionStorage.getItem("pop_inquiry")==null){
                $('#newsletterModal').modal('show');
                sessionStorage.setItem("pop_inquiry", "1");
            }
        }, 5000);
    });
    </script>
    
    <script>
        $(document).ready(function(){
           $('#search_form').submit(function(event){
            event.preventDefault();
              var path = '';
              var search_inp=$('#search_inp').val();
              window.location.href=path+"search?p="+search_inp;
            });
        });
    </script>
    
    <script>

$(document).ready(function(){

    $("#contact_form").submit(function(e){

        e.preventDefault();

        $(".loadmsg").html("");

        $(".subbtn").hide();
        $(".waitbtn").show();

        $.ajax({

            url: "{{ route('contact.submit') }}",
            type: "POST",
            data: $(this).serialize(),

            success: function(response){

                $(".waitbtn").hide();
                $(".subbtn").show();

                if(response.status){
                    $("#contact_form")[0].reset();
                    window.location.href = "/thank-you";

                }else{

                    var errors='';

                    $.each(response.errors,function(key,value){

                        errors += value[0] + "<br>";

                    });

                    $(".loadmsg").html(
                        '<div class="alert alert-danger">'+
                        errors+
                        '</div>'
                    );

                }

            },

            error:function(){

                $(".waitbtn").hide();
                $(".subbtn").show();

                $(".loadmsg").html(
                    '<div class="alert alert-danger">'+
                    'Server Error. Please try again.'+
                    '</div>'
                );

            }

        });

    });

});

</script>

@stack('scripts')
</body>
</html>