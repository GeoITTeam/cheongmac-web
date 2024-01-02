<div class="doctors_modal_wrap">
    <div class="doctors_modal_container">
        <i class="xi-close-thin doctors_modal_clost_btn"></i>
        <div class="doctors_modal_content recommendation"></div>
        <div class="doctors_modal_content career">
            <img class="cheongmacCarrer_pc" src="https://cheongmac.blob.core.windows.net/contents/cheongmacCarrer_pc.svg">
            <img class="cheongmacCarrer_m" src="https://cheongmac.blob.core.windows.net/contents/cheongmacCarrer_m.svg">
        </div>
    </div>
</div>
<div class="quick_wrap">
    <div class="quick_container">
        <div id="write_block_counseling" class="counseling_box" onclick="location.href='<?=URL_MENU_10?>/09.php';">
            <p>
                <span></span>
                상담하기
            </p>
        </div>
        <div class="text_box" onclick="location.href='<?=URL_MENU_10?>/09.php';">
            <span>의</span><span>료</span><span>진&nbsp;</span><span>상</span><span>담</span>
        </div>
        <div class="img_area">
            <img class="doctor_img"/>
        </div>
    </div>
    <ul class="icon_box">
        <a onclick="doctors_modal_open('recommendation');"><li class="doctors"></li></a> <!-- 나에게맞는의료진 -->
        <a onclick="modal_open('new_modal_information');"><li class="about"></li></a> <!-- 병원안내 -->
        <a onclick="modal_open('new_modal_location');"><li class="location"></li></a> <!-- 오시는길 -->
        <a onclick="modal_open('new_modal_sns');"><li class="sns"></li></a> <!-- 함께하는청맥 -->
        <a id="write_block_review" onclick="location.href='/05/06.php';"><li class="review"></li></a> <!-- 치료후기 -->
    </ul>
</div>
<li class=""><a class="ir" onclick="sns_select(3)"></a></li>
<li class=""><a class="ir" onclick="sns_select(2)"></a></li>
<li class=""><a class="ir" onclick="sns_select(1)"></a></li>
<li class=""><a class="ir" onclick="modal_open('modal_telephone')"></a></li>
<div class="move_top" onclick=""></div>
<script>
    // modal on/off event
    function doctors_modal_open(e) {
        var $doctors_modal_wrap = $('.doctors_modal_wrap'),
            $doctors_modal_content = $('.doctors_modal_content'),
            $recommendation_modal = $('.doctors_modal_content.recommendation'),
            $career_modal = $('.doctors_modal_content.career'),
            $doctors_modal_clost_btn = $('.doctors_modal_clost_btn');

        $doctors_modal_content.hide();
        $doctors_modal_wrap.css('display', 'flex');

        if ( e == 'recommendation' ) {
            $recommendation_modal.show();
            $(".doctors_modal_content.recommendation").html('<iframe width="100%" height="100%" src="https://cheongmacselftest.azurewebsites.net/recommendation"' +
                ' title="YouTube video player" frameborder="0" scrolling="no"' +
                ' allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>');
            $('.doctors_modal_wrap .doctors_modal_container .doctors_modal_clost_btn').css('color', '#ffffff');
        }
        if ( e == 'career' ) {
            $career_modal.show();
            $('.doctors_modal_wrap .doctors_modal_container .doctors_modal_clost_btn').css('color', '#333333');
        }

        // scroll stop
        $('body').css('overflow-y', 'hidden');

        // background click
        $doctors_modal_wrap.on('click', function (e) {
            if ($doctors_modal_wrap.has(e.target).length === 0) {
                doctors_modal_clost_btn();
            }
        });
        // close button click
        $doctors_modal_clost_btn.on('click', function () {
            doctors_modal_clost_btn();
        });

        // modal close
        function doctors_modal_clost_btn() {
            $doctors_modal_wrap.hide();
            $(".doctors_modal_content.recommendation iframe").remove();

            // scroll on
            $('body').css('overflow-y', 'visible');
        }
    }
</script>
<script>
    $(document).ready(function(){
        const doctorLength = 4; // 1-박 | 2-전 | 3-장 | 4-변 - 2024.01.02 기준
        const randomIndex = Math.floor(Math.random() * doctorLength) + 1;

        $('.doctor_img').attr('src','<?=ST_BTN_URL?>/quick_img_' + randomIndex + '.png');

        let splitUrl = window.location.href.split('/');
        let state = splitUrl[splitUrl.length - 1];
        let scrollMove = $(window).scrollTop();
        let maskWidth = window.document.body.clientWidth;

        if(maskWidth > 1140){
            switch (state) {
                case "#":
                case "#slide1":
                case "#slide2":
                case "#slide3":
                case "#slide4":
                    $('.move_top').hide();
                    break;
                case "#slide5":
                    $('.move_top').show();
                    break;
                default:
                    if(scrollMove <=300){
                        $('.move_top').hide();
                    }else{
                        $('.move_top').show();
                    }
            }
        }

        $(window).on('mousewheel keyup keydown', function (e) {
            maskWidth = window.document.body.clientWidth;
            if(maskWidth > 1140) {
                splitUrl = window.location.href.split('/');
                state = splitUrl[splitUrl.length - 1];
                scrollMove = $(window).scrollTop();

                switch (state) {
                    case "#":
                    case "#slide1":
                    case "#slide2":
                    case "#slide3":
                    case "#slide4":
                        $('.move_top').hide();
                        break;
                    case "#slide5":
                        $('.move_top').show();
                        break;
                    default:
                        if (scrollMove <= 300) {
                            $('.move_top').hide();
                        } else {
                            $('.move_top').show();
                        }
                }
            }
        });

        $('#contents #anchors ul li').on('click', function (e) {
            maskWidth = window.document.body.clientWidth;
            if(maskWidth > 1140) {
                splitUrl = window.location.href.split('/');
                state = $(this).attr('data-menuanchor');
                scrollMove = $(window).scrollTop();
                switch (state) {
                    case "#":
                    case "slide1":
                    case "#slide1":
                    case "slide2":
                    case "#slide2":
                    case "slide3":
                    case "#slide3":
                    case "slide4":
                    case "#slide4":
                        $('.move_top').hide();
                        break;
                    case "slide5":
                    case "#slide5":
                        $('.move_top').show();
                        break;
                    default:
                        if (scrollMove <= 300) {
                            $('.move_top').hide();
                        } else {
                            $('.move_top').show();
                        }
                }
            }
        });

        $('.move_top').on('click',function(){
            splitUrl = window.location.href.split('/');
            state = splitUrl[splitUrl.length - 1];

            switch (state) {
                case "#slide5":
                    $("#contents #anchors ul li:nth-child(1) a > span").trigger('click');
                    break;
                default:
                    $("html, body").animate({ scrollTop: 0 }, "slow");
            }
        });

        $(".quick_container").hover(function () {
            var timer = setTimeout(function () {
                $(".counseling_box").show();
            }, 10)
        }, function () {
            $(".counseling_box").hide();
        });

    });
</script>
