<footer class="site-footer footer-white">

    @yield('footer-cta')

    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-12 footer-col-4">
                    <div class="widget widget_about d-flex flex-wrap justify-content-center text-center px-4">
                        <div class="logo-footer logo-white"><img src="{{ asset('assets/common/images/logo-dark.png') }}" alt="Magcity"></div>
                        <p>Precision, Technology and experties come together to deliver the highest standard of automotive care.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 footer-col-4">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-6 footer-col-4">
                            <div class="widget widget_services">
                                <h4 class="m-b15 text-uppercase">services</h4>
                                <ul>
                                    <li><a href="{{ url('/services#vehicle-service') }}">Vehicle Service</a></li>
                                    <li><a href="{{ url('/services#atf-changing') }}">ATF Changing</a></li>
                                    <li><a href="{{ url('/services#tune-up') }}">Vehicle Tune Up</a></li>
                                    <li><a href="{{ url('/services#brake-repairs') }}">Brake Repairs</a></li>
                                    <li><a href="{{ url('/services#suspension-repairs') }}">Suspension Repairs</a></li>
                                    <li><a href="{{ url('/services#engine-overhauls') }}">Engine Overhauls & Repairs</a></li>
                                    <li><a href="{{ url('/services#ac-repairs') }}">A/C Repairs</a></li>
                                    <li><a href="{{ url('/services#electrical-repairs') }}">Electrical Repairs</a></li>
                                    <li><a href="{{ url('/services#collision-repairs') }}">Collision Repairs</a></li>
                                    <li><a href="{{ url('/services#vehicle-painting') }}">Vehicle Painting</a></li>
                                    <li><a href="{{ url('/services#wheel-alignment') }}">Wheel Alignment</a></li>
                                    <li><a href="{{ url('/services#vehicle-detailing') }}">Vehicle Detailing</a></li>
                                    <li><a href="{{ url('/services#accessories') }}">Vehicle Accessories</a></li>
                                </ul>
                            </div>
                        </div>
                        {{--<div class="col-lg-3 col-md-6 col-sm-6 footer-col-4">
                            <div class="widget widget_services">
                                <h4 class="m-b15 text-uppercase">Our Standard</h4>
                                <ul>
                                    <li><a href="javascript:void(0);">Our Process</a></li>
                                    <li><a href="javascript:void(0);">Quality Control</a></li>
                                    <li><a href="javascript:void(0);">Technology</a></li>
                                    <li><a href="javascript:void(0);">Warranty Programme</a></li>
                                </ul>
                            </div>
                        </div>--}}
                        <div class="col-lg-4 col-md-6 col-sm-6 footer-col-4">
                            <div class="widget widget_services">
                                <h4 class="m-b15 text-uppercase">Company</h4>
                                <ul>
                                    <li><a href="javascript:void(0);">About Us</a></li>
                                    <li><a href="{{ url('/branches') }}">Branches</a></li>
                                    <li><a href="{{ url('/racing-team') }}">Racing Team</a></li>
                                    <li><a href="{{ url('/blog') }}">Blog</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 footer-col-4">
                            <div class="widget widget_services">
                                <h4 class="m-b15 text-uppercase">Support</h4>
                                <ul>
                                    <li><a href="https://magcitywarranty.com/" target="_blank">Warranty</a></li>
                                    {{--<li><a href="{{ url('/faq') }}">FAQs</a></li>--}}
                                    <li><a href="{{ url('/contact-us') }}">Contact Us</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 footer-col-4">
                    <div class="widget widget_services">
                        <h4 class="m-b15 text-uppercase">Stay Updated</h4>
                        <div class="input-group equal-col">
                            <input name="dzEmail" placeholder="Email address" required="required" class="form-control" type="text">
                        </div>
                    </div>
                    <div class="widget widget_about footer-social-icons">
                        <ul class="dlab-social-icon dez-border">
                            <li><a class="fab fa-facebook-f" href="https://www.facebook.com/magcitycolombo/" target="blank"></a></li>
                            <li><a class="fab fa-youtube" href="https://www.youtube.com/@MAGCITY-SL" target="blank" ></a></li>
                            <li><a class="fab fa-instagram" href="https://www.instagram.com/magcitysl" target="blank" ></a></li>
                            <li><a class="fab fa-tiktok" href="https://www.tiktok.com/@magcitysl" target="blank"></a></li>
                        </ul>
                        <div class="text-left mt-4">
                            <div class="row">
                                <div class="col-12">
                                    <p class="text-uppercase fw-bold mb-2">opening hours:</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <p>Monday - Friday</p>
                                </div>
                                <div class="col-6">
                                    <p class="fw-medium">8.00AM - 6.00PM</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <p>Saturday</p>
                                </div>
                                <div class="col-6">
                                    <p class="fw-medium">8.00AM - 2.00PM</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <p>Sunday</p>
                                </div>
                                <div class="col-6">
                                    <p class="text-danger fw-medium">Closed</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- footer bottom part -->
    <div class="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-4 text-left">
                    <span>© Copyright <span class="current-year"> 2026</span></span>
                </div>
                <div class="col-lg-4 col-md-4 text-center">

                </div>
                <div class="col-lg-4 col-md-4 text-right">
                    <span> Designed and Developed By <a href="https://www.mediapassion.lk" target="_blank"><img id="flip-mp-copyright-image" src="{{ asset('assets/common/images/mp-red.png') }}" alt="Media Passion"> Media Passion</a> </span>
                </div>
            </div>
        </div>
    </div>
</footer>
