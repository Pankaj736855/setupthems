<div class="modal fade" id="newsletterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered zoom-modal modal-lg">
        <div class="modal-content rounded-0">
        <div class="modal-body p-0 row align-items-center">
            <div class="col-md-6 p-0 d-none d-md-block">
                <figure>
                    <img src="{{ asset('basedir/image/pop-up-image1.webp'); }}" alt="Contact us">
                </figure>
            </div>
            <div class="col-md-6">
                <div class="d-flex justify-content-end">
                    <span class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="z-index: 3;">
                    <img src="{{ asset('basedir/web'); }}/images/discover_cross-img.png" id="closeBtn" alt="Goldium">
                    </span>
                </div>
                <form class="animated fadeInRight" id="contact_form" method="POST" data-wow-delay="0.5s">
                @csrf
                <div class="sisf-m-modal">
                    <img src="{{ asset('basedir/uploads/companysettings/'.$company->display_img) }}" style="width: 100px;" alt="{{ $company->display_img_alt; }}">
                    <h4 class="text-uppercase mb-3">How can we help you?</h4>
                    <p class="mb-3">At Joaillerie, we offer certified natural diamond jewelry with elegance and exceptional quality.</p>
                    <div class="form-section border-0 p-0 mb-2">
                    <input type="text" class="form-control rounded-0" name="name" id="name" placeholder="Name">
                    </div>
                    <div class="form-section border-0 p-0 mb-2">
                    <input type="email" class="form-control rounded-0 mb-0" name ="email" id="email" placeholder="Email address">
                    </div>
                    <div class="form-section border-0 p-0">
                    <input type="tel" class="form-control rounded-0" name ="phone" id="phone" placeholder="Phone number">
                    </div>
                    <div class="form-section border-0 p-0">
                    <textarea class="form-control rounded-0" name="message" id="message" placeholder="Type message"></textarea>
                    </div>
                    <div class="mb-3">
                    <button class="btn-default w-100">Submit</button>
                    </div>
                </div>
                </form>
            </div>
        </div>
        </div>
    </div>
</div>