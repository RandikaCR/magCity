@php
    $rand = rand(1,9999);
@endphp
<input type="hidden" id="appUrl" value="{{ url('') }}">
<script src="{{ asset('assets/frontend/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/frontend/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script><!-- BOOTSTRAP.MIN JS -->
<script src="{{ asset('assets/frontend/plugins/bootstrap-select/bootstrap-select.min.js') }}"></script><!-- FORM JS -->
<script src="{{ asset('assets/frontend/plugins/bootstrap-touchspin/jquery.bootstrap-touchspin.js') }}"></script><!-- FORM JS -->
<script src="{{ asset('assets/frontend/plugins/magnific-popup/magnific-popup.js') }}"></script><!-- MAGNIFIC POPUP JS -->
<script src="{{ asset('assets/frontend/plugins/counter/waypoints-min.js') }}"></script><!-- WAYPOINTS JS -->
<script src="{{ asset('assets/frontend/plugins/counter/counterup.min.js') }}"></script><!-- COUNTERUP JS -->
<script src="{{ asset('assets/frontend/plugins/imagesloaded/imagesloaded.js') }}"></script><!-- IMAGESLOADED -->
<script src="{{ asset('assets/frontend/plugins/masonry/masonry-3.1.4.js') }}"></script><!-- MASONRY -->
<script src="{{ asset('assets/frontend/plugins/masonry/masonry.filter.js') }}"></script><!-- MASONRY -->
<script src="{{ asset('assets/frontend/plugins/owl-carousel/owl.carousel.js') }}"></script><!-- OWL SLIDER -->
<script src="{{ asset('assets/frontend/js/custom.min.js?reset=' . $rand) }}"></script><!-- CUSTOM FUCTIONS  -->
<script src="{{ asset('assets/frontend/js/dz.carousel.min.js?reset=' . $rand) }}"></script><!-- SORTCODE FUCTIONS  -->
<script src="{{ asset('assets/frontend/plugins/lightgallery/js/lightgallery-all.js') }}"></script><!-- LIGHT GALLERY -->
<script src="{{ asset('assets/frontend/js/dz.ajax.js') }}"></script><!-- CONTACT JS -->
<script src="{{ asset('assets/frontend/plugins/switcher/js/switcher.js') }}"></script><!-- SWITCHER -->
<!-- REVOLUTION JS FILES -->
<script src="{{ asset('assets/frontend/plugins/revolution/js/jquery.themepunch.tools.min.js') }}"></script>
<script src="{{ asset('assets/frontend/plugins/revolution/js/jquery.themepunch.revolution.min.js') }}"></script>

<script src="{{ asset('assets/frontend/plugins/revolution/js/extensions/revolution.extension.actions.min.js') }}"></script>
<script src="{{ asset('assets/frontend/plugins/revolution/js/extensions/revolution.extension.carousel.min.js') }}"></script>
<script src="{{ asset('assets/frontend/plugins/revolution/js/extensions/revolution.extension.kenburn.min.js') }}"></script>
<script src="{{ asset('assets/frontend/plugins/revolution/js/extensions/revolution.extension.layeranimation.min.js') }}"></script>
<script src="{{ asset('assets/frontend/plugins/revolution/js/extensions/revolution.extension.migration.min.js') }}"></script>
<script src="{{ asset('assets/frontend/plugins/revolution/js/extensions/revolution.extension.navigation.min.js') }}"></script>
<script src="{{ asset('assets/frontend/plugins/revolution/js/extensions/revolution.extension.parallax.min.js') }}"></script>
<script src="{{ asset('assets/frontend/plugins/revolution/js/extensions/revolution.extension.slideanims.min.js') }}"></script>
<script src="{{ asset('assets/frontend/plugins/revolution/js/extensions/revolution.extension.video.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/rev.slider.js') }}"></script>

<script src="{{ asset('assets/common/js/app.js') }}"></script>
<script src="{{ asset('assets/common/js/common.js') }}"></script>

<script src="{{ asset('assets/backend/libs/sweetalert2/sweetalert2.min.js') }}"></script>

<script>
    function appCommonAssetsRoute($url = ''){
        var $siteUrl = "{{ url('assets/common') }}/";
        return $siteUrl + $url;
    }
</script>

@yield('js')

<script>

    function csrf_token(){
        $token = "{{ csrf_token() }}";
        return $token;
    }

    function mpIcons(){
        var images = [
            "{{ asset('assets/common/images/mp-red.png') }}",
            "{{ asset('assets/common/images/mp-black.png') }}"
        ];
        var index = 0;


        setInterval(function() {
            index = (index + 1) % images.length;
            $('#flip-mp-copyright-image').fadeOut(400, function() {
                $(this).attr('src', images[index]).fadeIn(400);
            });
        }, 1000);
    }
</script>



<script>
    jQuery(document).ready(function() {
        'use strict';
        dz_rev_slider_1();
    });

    function numberCounter(){
        $('.count').each(function () {
            $count = $(this).data('count');
            $duration = $(this).data('timer');
            $(this).prop('Counter',0).animate({
                Counter: $count
            }, {
                duration: $duration,
                easing: 'swing',
                step: function (now) {
                    $num = Math.ceil(now).toLocaleString('en-US')
                    $(this).text($num.padStart(2, '0'));
                }
            });
        });
    }

    $(window).on('scroll', function() {
        var targetDiv = $('#counters-section');

        if (targetDiv.length) {
            //var divPosition = targetDiv.offset().top;
            var divPosition = 300;
            var scrollPosition = $(window).scrollTop();

            if (scrollPosition >= divPosition) {
                numberCounter();
            }
        }
    });
</script>

<script>
    $(document).ready(function (){
        mpIcons();

        setInterval(function() {
            var $firstItem = $('.news-ticker li:first');
            $firstItem.animate({ height: 0, opacity: 0 }, 600, function() {
                $(this).remove().css({ height: '30px', opacity: 1 }).appendTo('.news-ticker');
            });
        }, 5000);
    });

</script>

@yield('script')

