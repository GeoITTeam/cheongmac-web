<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/header.css"/>

<header id="header">
    <div class="header_wrap">
        <div class="header_inner">
            <h1 id="logo">
                <a href="<?=URL_청맥?>/index.php">
                    <img src="<?=ST_COMMON_URL?>/ic_header_logo.svg" class="logo">
                    <img src="<?=ST_COMMON_URL?>/ic_header_logo_w.svg" class="logo_w">
                </a>
            </h1>
            <nav class="menu_container">
                <ul id="menu" class="menu">
                    <li id="menu-item-1">
                        <a href="<?=URL_MENU_01?>/01.php"><span><?=$MENU_NAME_1_1?></span></a>
                        <ul class="sub-menu">
                            <li><a href="<?=URL_MENU_01?>/02.php"><span><?=$MENU_NAME_1_2?></span></a></li>
                            <li><a href="<?=URL_MENU_01?>/03.php"><span><?=$MENU_NAME_1_3?></span></a></li>
                            <li><a href="<?=URL_MENU_01?>/04.php"><span><?=$MENU_NAME_1_4?></span></a></li>
                        </ul>
                    </li>
                    <li id="menu-item-2">
                        <a href="<?=URL_MENU_02?>/01.php"><span><?=$MENU_NAME_2_1?></span></a>

                        <ul class="sub-menu">
                            <li><a href="<?=URL_MENU_02?>/01.php"><span><?=$MENU_NAME_2_2?></span></a></li>
                            <li><a href="<?=URL_MENU_02?>/02.php"><span><?=$MENU_NAME_2_3?></span></a></li>
                        </ul>
                    </li>
                    <li id="menu-item-3">
                        <a href="<?=URL_MENU_03?>/01.php"><span><?=$MENU_NAME_3_1?></span></a>

                        <ul class="sub-menu">
                            <li><a href="<?=URL_MENU_03?>/02.php"><span><?=$MENU_NAME_3_2?></span></a></li>
                            <li><a href="<?=URL_MENU_03?>/03.php"><span><?=$MENU_NAME_3_3?></span></a></li>
                            <li><a href="<?=URL_MENU_03?>/04.php"><span><?=$MENU_NAME_3_4?></span></a></li>
                            <li><a href="<?=URL_MENU_03?>/05.php"><span><?=$MENU_NAME_3_5?></span></a></li>
<!--                            <li><a href="--><?//=URL_MENU_03?><!--/06.php"><span>--><?//=$MENU_NAME_3_6?><!--</span></a></li>-->
                        </ul>
                    </li>
                    <li id="menu-item-4">
                        <a href="<?=URL_MENU_04?>/01.php"><span><?=$MENU_NAME_4_1?></span></a>
                        <ul class="sub-menu">
                            <li><a href="<?=URL_MENU_04?>/02.php"><span><?=$MENU_NAME_4_2?></span></a></li>
                            <li><a href="<?=URL_MENU_04?>/03.php"><span><?=$MENU_NAME_4_3?></span></a></li>
                            <li><a href="<?=URL_MENU_04?>/04.php"><span><?=$MENU_NAME_4_4?></span></a></li>
                            <li><a href="<?=URL_MENU_04?>/05.php"><span><?=$MENU_NAME_4_5?></span></a></li>
                            <li style="letter-spacing: 1.6px"><a href="<?=URL_MENU_04?>/06.php"><span><?=$MENU_NAME_4_6?></span></a></li>
                        </ul>
                    </li>
                    <li class="menu-item-5" id="menu-item-5">
                        <a href="<?=URL_MENU_05?>/01.php"><span><?=$MENU_NAME_5_1?></span></a>
                        <ul class="sub-menu point_navi">
                            <li><a href="<?=URL_MENU_05?>/02.php"><span><?=$MENU_NAME_5_2?></span></a></li>
                            <li><a href="<?=URL_MENU_05?>/03.php"><span><?=$MENU_NAME_5_3?></span></a></li>
                            <li><a href="<?=URL_MENU_05?>/04.php"><span><?=$MENU_NAME_5_4?></span></a></li>
                            <li><a href="<?=URL_MENU_05?>/05.php"><span><?=$MENU_NAME_5_5?></span></a></li>
                        </ul>
                    </li>
                    <li id="menu-item-6">
                        <a href="<?=URL_MENU_06?>/01.php"><span><?=$MENU_NAME_6_1?></span></a>
                        <ul class="sub-menu">
                            <li><a href="<?=URL_MENU_06?>/02.php"><span><?=$MENU_NAME_6_2?></span></a></li>
                            <li><a href="<?=URL_MENU_06?>/03.php"><span><?=$MENU_NAME_6_3?></span></a></li>
                            <li><a href="<?=URL_MENU_06?>/04.php"><span><?=$MENU_NAME_6_4?></span></a></li>
                            <li><a href="<?=URL_MENU_06?>/05.php"><span><?=$MENU_NAME_6_5?></span></a></li>
                            <li><a href="<?=URL_MENU_06?>/06.php?category=01"><span><?=$MENU_NAME_6_6?></span></a></li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <div class="user_area">
                <ul>
                    <a href="<?=URL_MENU_05?>/06.php" class="review"><li><img src="https://cheongmac.blob.core.windows.net/common/ic_header_review.png" alt="review"/>치료후기</li></a>
                    <a href="<?=URL_GALLERY?>" class="gallery"><li><img src="https://cheongmac.blob.core.windows.net/common/ic_header_gallery.png" alt="gallery"/>청맥더하기</li></a>
                    <?php
                    if(isset($_SESSION['ss_id'])) {
                        ?>
                        <a href="<?=URL_MENU_10?>/06.php" class="mypage"><li><img src="https://cheongmac.blob.core.windows.net/common/ic_header_mypage.png" alt="mypage"/>마이페이지</li></a>
                        <?php
                    } else {
                        ?>
                        <a href="<?=URL_MENU_10?>/02.php" class="login"><li><img src="https://cheongmac.blob.core.windows.net/common/ic_header_login.png" alt="login"/>로그인</li></a>
                        <?php
                    }
                    ?>
                </ul>
            </div>
        </div>
        <div id="small_menu_btn"><i class="xi-bars"></i></div>
        <div id="small_sns_btn" onclick="modal_open('new_modal_sns')"><span class="sns_icon"></span></div>
        <div id="small_menu_overlay"></div>
        <div id="small_menu_container" class="small_menu_container">
            <div class="small_menu_container_inner">
                <div class="user_area">
                    <h1 class="ci"><img src="<?=ST_COMMON_URL?>/ic_header_logo.svg" style="width: 150px; margin-left: -15px"></h1>
                </div>
                <nav id="small_menu_nav" class="small_menu_nav">
                    <div class="menu_type">
                        <?php
                        if(isset($_SESSION['ss_id'])) {
                            ?>
                            <a href="<?=URL_MENU_10?>/03.php"><div>로그아웃</div></a>
                            <?php
                        } else {
                            ?>
                            <a href="<?=URL_MENU_10?>/02.php"><div>로그인</div></a>
                            <?php
                        }
                        ?>
                        <span class="type_divistion"> | </span>
                        <?php
                        if(isset($_SESSION['ss_id'])) {
                            ?>
                            <a href="<?=URL_MENU_10?>/06.php"><div>마이페이지</div></a>
                            <?php
                        } else {
                            ?>
                            <a href="<?=URL_MENU_10?>/01_01.php"><div>회원가입</div></a>
                            <?php
                        }
                        ?>
                    </div>
                    <ul id="small_menu">
                    </ul>
                </nav>
                <nav id="small_depth_menu_nav" class="small_depth_menu_nav">
                    <ul id="small_depth_menu">
                    </ul>
                </nav>
            </div>
            <button id="small_menu_close"><i class="xi-close"></i>닫기</button>
        </div>
    </div>
</header>
<script>
    function naviCheck (){

        let dataURL = '<?=BACKEND_PAGE2?>/stories/check/new/last';

        // 백앤드 처리
        axios
           .get(dataURL, {
               headers: {
                   accept: 'application/json',
               }
           })
           .then((res) => {
                let dataActive = res.data;
                let dataHtml = '';

                if(dataActive.hasNew) {

                    $('.menu-item-5').addClass('navi');
                    $('#small_menu_btn').addClass('navi');

                    switch (dataActive.type) {
                        case "notice":
                            dataActive = 0;
                            break;
                        case "news":
                            dataActive = 1;
                            break;
                        case "media":
                            dataActive = 2;
                            break;
                        case "contribution":
                            dataActive = 3;
                            break;
                        default:
                            dataActive = 4;
                    }

                    for (let i = 0; i < 4; i++) {
                        switch (i) {
                            //공지 사항
                            case 0:
                                if (i == dataActive) {
                                    dataHtml += "<li class=\"point one\" onclick=\"checkNaviClick();\"><a href=\"<?=URL_MENU_05?>/02.php\"><span><?=$MENU_NAME_5_2?></span></a></li>";
                                } else {
                                    dataHtml += "<li><a href=\"<?=URL_MENU_05?>/02.php\"><span><?=$MENU_NAME_5_2?></span></a></li>";
                                }
                                break;
                            //연구 및 학회
                            case 1:
                                if (i == dataActive) {
                                    dataHtml += "<li class=\"point two\" onclick=\"checkNaviClick();\"><a href=\"<?=URL_MENU_05?>/03.php\"><span><?=$MENU_NAME_5_3?></span></a></li>";
                                } else {
                                    dataHtml += "<li><a href=\"<?=URL_MENU_05?>/03.php\"><span><?=$MENU_NAME_5_3?></span></a></li>";
                                }
                                break;
                            //청맥 뉴스
                            case 2:
                                if (i == dataActive) {
                                    dataHtml += "<li class=\"point three\" onclick=\"checkNaviClick();\"><a href=\"<?=URL_MENU_05?>/04.php\"><span><?=$MENU_NAME_5_4?></span></a></li>";
                                } else {
                                    dataHtml += "<li><a href=\"<?=URL_MENU_05?>/04.php\"><span><?=$MENU_NAME_5_4?></span></a></li>";
                                }
                                break;
                            //착한 청맥
                            case 3:
                                if (i == dataActive) {
                                    dataHtml += "<li class=\"point four\" onclick=\"checkNaviClick();\"><a href=\"<?=URL_MENU_05?>/05.php\"><span><?=$MENU_NAME_5_5?></span></a></li>";
                                } else {
                                    dataHtml += "<li><a href=\"<?=URL_MENU_05?>/05.php\"><span><?=$MENU_NAME_5_5?></span></a></li>";
                                }
                                break;
                        }
                    }

                    $('.point_navi').html(dataHtml);

                }else{
                    $('#header li').removeClass('navi');
                    $('#small_menu_btn').removeClass('navi');
                }
          })
          .catch((err) => {
              console.log(err);
          });

    }
</script>
<script>
    $(document).ready(function (){
        /* **************************************** *
         * GLOBAL
         * **************************************** */
        // save gnb submenu dropdown background size
        let gnb_sub_menu_height = 0;

        /* **************************************** *
         * INIT
         * **************************************** */
        let checkNavi = getCookie('checkNavi');
        if(checkNavi == ''){
            checkNavi = false;
        }
        if(!checkNavi){
            naviCheck();
        }

        menu_layout_setting();
        menu_height_setting();
        screen_nav_hover();
        small_screen_nav_open();
        small_screen_nav_toggle();
        minimize_header();

        /* -- ON LOAD -- */
        $(window).load(function () {
            menu_height_setting();
        });

        /* -- ON RESIZE -- */
        function init_resize() {
            menu_height_setting();
        }

        $(window).on('resize', init_resize);

        /* **************************************** *
         * FUNCTIONS
         * **************************************** */
        // FIX HEADER ANIMATION
        function minimize_header() {

            let $window = $(window);
            let $header = $('#header');
            let didScroll     = null;
            let currentScroll = 0;
            let lastScroll    = 0;
            let moveScroll    = 10;

            $window.on('scroll', function() {
                didScroll = true;
            });

            if(!$header.hasClass('jt_none_scrolled')){
                setInterval(function() {

                    if (didScroll) {
                        hasScrolled();
                        didScroll = false;
                    }

                }, 50);
            }

            let isHeaderVisible = true;
            const pelvicStickyNavs = document.querySelector("#pelvicStickyNavs");

            function hasScrolled(){
                currentScroll = $(this).scrollTop();

                if(Math.abs(lastScroll - currentScroll) <= moveScroll) return;

                if(currentScroll > lastScroll && $window.scrollTop() >= 1000){ // ScrollDown
                    if (isHeaderVisible && pelvicStickyNavs) {
                        // 헤더 숨김 처리됨
                        switch (true) {
                            case !!pelvicStickyNavs:
                                TweenMax.to(pelvicStickyNavs, 0.4, { y: 0, ease: Power3.easeOut });
                                break;
                            default:
                            // no-op
                        }
                        isHeaderVisible = false;
                    }

                    /*if(currentScroll > $(window).height()){*/
                    TweenMax.to($header, 0.4, { y: -$header.outerHeight() - 1, ease: Power3.easeOut });
                } else { // ScrollUp
                    if (!isHeaderVisible && pelvicStickyNavs) {
                        // 헤더 다시 보임
                        switch (true) {
                            case !!pelvicStickyNavs:
                                TweenMax.to(pelvicStickyNavs, 0.4, { y: $header.outerHeight(), ease: Power3.easeOut });
                                break;
                            default:
                            // no-op
                        }
                        isHeaderVisible = true;
                    }
                    TweenMax.to($header, 0.4, { y: 0, ease: Power3.easeOut });
                }

                lastScroll = currentScroll;
            }
        }

        // SMALL SCREEN NAV
        function small_screen_nav_open(){

            let $body = $('body'),
                $menu_btn = $('#small_menu_btn'),
                $menu_overlay = $('#small_menu_overlay'),
                $menu_container = $('#small_menu_container'),
                $lang_menu_container = $('.lang_container'),
                $search_container = $('.search_container'),
                $active_menu = null,
                isOpen = true;

            // menu on/off
            $menu_btn.on('click',function(){

                $('#small_menu > #menu-item-1').removeClass('active');

                if(isOpen){

                    $body.addClass('open_menu');

                    // active menu check
                    if($body.hasClass('single-notice')) {
                        $active_menu = $('#small_menu > li.menu-item-promote');
                    } else if ($body.hasClass('single-career') || $body.hasClass('single-inquiry')) {
                        $active_menu = $('#small_menu > li.menu-item-career');
                    } else {
                        $('#small_menu > li').each(function(){
                            if($(this).hasClass('current-page-ancestor')){
                                $active_menu = $(this);
                            }
                        });
                    }

                    if($active_menu != null) {
                        $active_menu.addClass('open');
                        $('#small_depth_menu_nav').addClass('open');
                        TweenLite.set($('#small_depth_menu_nav'), {y: '0%'});
                        TweenLite.to($('#small_depth_menu').find('.parent-' + $active_menu.attr('id')), .3, {autoAlpha: 1});
                    }

                    // open
                    TweenLite.to($menu_overlay, .3, {autoAlpha: 1,onStart: function() {$menu_overlay.css('display', 'block');}});
                    TweenLite.fromTo($menu_container, .3, {y: '100%'}, {
                        y: '0%',
                        onStart: function() {
                            $menu_container.css('display', 'block');
                            TweenLite.to([$lang_menu_container, $search_container], .3, {autoAlpha: 1, delay: .2});

                        },
                        onComplete: function() {
                            isOpen = false;
                            $('#small_menu > #menu-item-1').trigger('click');
                            $('#small_menu > #menu-item-1').addClass('active');
                            checkNavi = getCookie('checkNavi');
                            if(checkNavi == ''){
                                checkNavi = false;
                            }

                            if(!checkNavi){
                                naviCheck();
                            }
                        }
                    });

                } else {
                    menu_close_action();
                }

            });

            // close menu
            $('#small_menu_close, #small_menu_overlay').on('click',function(){
                menu_close_action();
            });

            // close menu
            function menu_close_action(){

                TweenLite.to($menu_overlay, .5, {autoAlpha: 0,onComplete: function() {$menu_overlay.css('display', 'none');}});
                TweenLite.to($menu_container, .5, {
                    y: '100%',
                    onStart: function() {
                        TweenLite.set([$lang_menu_container, $search_container], { autoAlpha: 0 });
                        // 모바일시 기존 스텟 초기화 방지 저장
                        let splitUrl = window.location.href.split('/');
                        let state = splitUrl[splitUrl.length - 1];
                        let maskWidth = window.document.body.clientWidth;

                        switch(state){
                            case "":
                            case "#slide1":
                            case "#slide3":
                            case "#slide":
                            case "2":
                            case "01.php":
                            case "01.php#":
                                // 공통
                                // 웅재님 코드
                                $('#header').addClass('transparent');

                              break;
                            default:
                                // 공통
                                // 웅재님 코드
                                $('#header').removeClass('transparent');
                        }

                    },
                    onComplete: function() {
                        $menu_container.css('display', 'none');

                        $('#small_menu > li').removeClass('open');
                        $('#small_depth_menu_nav').removeClass('open');
                        TweenLite.set($('#small_depth_menu_nav'), {x: '0%'});
                        TweenLite.set($('#small_depth_menu > li'), {autoAlpha: 0});

                        $body.removeClass('open_menu');
                        isOpen = true;
                    }
                });

            }

        }

        // 2depth menu
        function small_screen_nav_toggle(){

            // menu top level link
            $('#small_menu').on('click', 'li', function(e){

                e.preventDefault();

                $('#small_menu > #menu-item-1').removeClass('active');

                let $this = $(this);
                let depth_class = '.parent-' + $this.attr('id');
                let $depth_menu = $('#small_depth_menu').find(depth_class);

                if( $depth_menu.length > 0) {
                    // 1depth
                    $('#small_menu > li').removeClass('open');
                    $this.addClass('open');

                    // 2depth
                    if(!$('#small_depth_menu_nav').hasClass('open')) {
                        $('#small_depth_menu_nav').addClass('open');

                        TweenLite.fromTo($('#small_depth_menu_nav'), .3, {
                            x: '0%'
                        }, {
                            x: '-100%',
                            onStart: function() {
                                TweenLite.set($('#small_depth_menu > li'), {autoAlpha: 0});
                                TweenLite.to($depth_menu, .3, {autoAlpha: 1});
                            }
                        });
                    } else {
                        TweenLite.set($('#small_depth_menu > li'), {autoAlpha: 0});
                        TweenLite.to($depth_menu, .3, {autoAlpha: 1});
                    }

                    checkNavi = getCookie('checkNavi');
                    if(checkNavi == ''){
                        checkNavi = false;
                    }

                    if(!checkNavi){
                        naviCheck();
                    }

                } else {
                    window.location.href = $(this).find('a').attr('href');
                }

            });

        }

        // GNB MENU HOVER
        function screen_nav_hover() {

            $('#menu').hover(function(){
                TweenMax.killTweensOf($('.menu_container_bg'));

                TweenMax.to($('.menu_container_bg'), .3, {height: gnb_sub_menu_height, onStart: function(){
                        TweenMax.set($('.menu_container_bg'), {autoAlpha: 1});
                        $('#menu ul.sub-menu').stop().slideDown(300);
                    }});
            }, function() {
                TweenMax.killTweensOf($('.menu_container_bg'));

                TweenMax.to($('.menu_container_bg'), .3, {height: 0, onStart: function(){
                        $('#menu ul.sub-menu').stop().slideUp(280);
                    }, onComplete: function(){
                        TweenMax.set($('.menu_container_bg'), {autoAlpha: 0});
                    }});
            });

            //포커스 메뉴
            $('#menu').on('focusin', function(){
                TweenMax.killTweensOf($('.menu_container_bg'));

                TweenMax.to($('.menu_container_bg'), .3, {height: gnb_sub_menu_height, onStart: function(){
                        TweenMax.set($('.menu_container_bg'), {autoAlpha: 1});
                        $('#menu ul.sub-menu').stop().slideDown(300);
                    }});
            }).on('focusout', function(){
                TweenMax.killTweensOf($('.menu_container_bg'));

                TweenMax.to($('.menu_container_bg'), .3, {height: 0, onStart: function(){
                        $('#menu ul.sub-menu').stop().slideUp(280);
                    }, onComplete: function(){
                        TweenMax.set($('.menu_container_bg'), {autoAlpha: 0});
                    }});
            })

            if(is_mobile()){
                $('#menu > li > a').each(function(){
                    let $this = $(this)
                    if($(this).siblings('ul').hasClass('sub-menu')){
                        $this.click(function (e) {
                            e.preventDefault();
                        });
                    }
                });
            }

        }

        // GNB layout setting
        function menu_layout_setting(){

            // add background markup (full menu)
            $('.menu_container').prepend('<span class="menu_container_bg"></span>');

            // add small menu markup
            $('#menu > li').each(function(){

                let $this = $(this),
                    $sub_menu = $this.find('> ul.sub-menu'),
                    parent_id = 'parent-' + $this.attr('id');

                // 1depth
                $('#small_menu').append($this.clone().find('> ul.sub-menu').remove().end());

                // 2depth
                if(!!$sub_menu.length){
                    let $sub_menu_li = '<li class="'+ parent_id +'"></li>';
                    let $sub_menu_clone = $sub_menu.clone();

                    $('#small_depth_menu').append($sub_menu_li);
                    $('.' + parent_id).append($sub_menu_clone);
                }

            });

        }

        function menu_height_setting() {

            let $sub_menu = $('#menu > li > ul.sub-menu');

            // clear
            gnb_sub_menu_height = 0;
            $sub_menu.height('auto');

            // sub menu height matching
            $sub_menu.each(function () {
                if ($(this).height() > gnb_sub_menu_height) {
                    gnb_sub_menu_height = $(this).height();
                }
            });
            $sub_menu.height(gnb_sub_menu_height)
        }

        /* ********************************************* *
         * HELPERS
         * ********************************************* */
        // SIMPLE MOBILE CHECK
        function is_mobile(){

            if ((/Android|iPhone|iPad|iPod|BlackBerry|Windows Phone/i).test(navigator.userAgent || navigator.vendor || window.opera) ||
                (/mac/i).test(navigator.userAgent || navigator.vendor || window.opera) && window.navigator.standalone != undefined)  {

                return true

            } else { return false }

        }

        function is_mobile_ios(){
            return !!navigator.platform && /iPad|iPhone|iPod/.test(navigator.platform);
        }

        function is_browser_chrome(){
            return /Chrome/.test(navigator.userAgent);
        }

        function is_browser_safari(){
            return /Safari/.test(navigator.userAgent) && /Apple Computer/.test(navigator.vendor);
        }

        function is_browser_firefox(){
            return /Firefox/.test(navigator.userAgent);
        }

        function is_browser_ie(){
            return ((navigator.appName == 'Microsoft Internet Explorer') || ((navigator.appName == 'Netscape') && (new RegExp("Trident/.*rv:([0-9]{1,}[\.0-9]{0,})").exec(navigator.userAgent) !== null)));
        }

        function is_browser_ie9(){
            return ($.browser.msie  && parseInt($.browser.version, 10) <= 9) ? true : false;
        }

        function is_mac_os(){
            return navigator.platform.indexOf('Mac') > -1;
        }

        function is_screen(max_width){
            if(!!window.matchMedia){
                return window.matchMedia('(max-width:'+ max_width +'px)').matches;
            }
        }

        let maskWidth  = window.document.body.clientWidth;

        $(window).on('resize', function() {
            maskWidth = window.document.body.clientWidth;

            $('#small_menu_overlay').css('display','none');
            $('#small_menu_container').css('display','none');
        });

    });

    // 1회성 기능 추가
    function checkNaviClick() {
        setCookie('checkNavi', true, 7);
    }

</script>
