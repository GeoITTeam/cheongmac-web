<?php
include_once('_head.php');

$IMG_URL = 'https://cheongmac.blob.core.windows.net/gallery';
?>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/gallery.css"/>

<div class="gallery pc">
    <div class="outer">
        <div class="cover artist">
            <span class="bg"></span>
            <img class="title" src="<?=$IMG_URL?>/title_artists_pc.png">
            <div class="scroll_down">
                <p>Scroll</p>
                <span class="scroll_move"></span>
            </div>
        </div>
        <div class="content detail artist">
            <div class="section introduce">
                <div class="info">
                    <h3 class="orange">ARTIST</h3>
                    <h1 class="font_adobe"><span id="_name"></span>
                        <span id="_nameEnglish"></span>
                        </h1>
                    <h3 class="gray font_noto distance" id="_info"></h3>
                    <h3 class="orange">ABOUT</h3>
                    <h2 class="orange" id="_about"></h2>
                </div>
                <div class="more">
                    <div class="more_btn"><span class="arrow"></span></div>
                    <p>작품 보러가기</p>
                </div>
            </div>
            <div class="section art">
                <div class="preview">
                    <div class="representative division_line">
                        <img src="" id="_work_img">
                    </div>
                    <div class="author division_line">
                        <img src="" id="_artist_img">
                        <p id="_description"></p>
                    </div>
                </div>
                <div class="option_box">
                    <div class="slide_count pc_artists"><span id="_artist_activeNum"></span><span class="between">of</span><span id="_artist_length"></span></div>
                    <div class="slide_move"><span class="prev" onclick="slide_change('prev')"><img src="<?=$IMG_URL?>/btn_prev.svg"></span><span class="all"><img src="<?=$IMG_URL?>/btn_all.svg"></span><span class="next" onclick="slide_change('next')"><img src="<?=$IMG_URL?>/btn_next.svg"></span></div>
                </div>
            </div>
            <div class="view_all">
                <div class="section info">
                    <div class="title">
                        <h1>Artists</h1>
                        <h2>청맥갤러리와
                            함께하는 작가들을 소개합니다.</h2>
                    </div>
                    <div class="return">
                        <div class="return_btn"><span class="arrow"></span></div>
                        <p>이전페이지로</p>
                    </div>
                </div>
                <div class="section list"></div>
            </div>
        </div>
    </div>
</div>
<div class="gallery m">
    <div class="outer">
        <div class="content detail type">
            <h2>Artists</h2>
            <h1><span id="_name"></span> <span id="_nameEnglish"></span></h1>
        </div>
        <div class="content detail m_artist_intro">
            <div class="section artist_list"></div>
            <div class="section main_thumbanil">
                <img class="thumbnail" id="_work_img">
                <p class="location"><img src="https://cheongmac.blob.core.windows.net/gallery/btn_location.png"><span id="_location"></span></p>
                <img class="fullscreen" src="https://cheongmac.blob.core.windows.net/gallery/btn_fullscreen.svg">
            </div>
        </div>
        <div class="content detail m_introduce">
            <div class="section artist_info">
                <img class="artist_img" id="_work_img">
                <p class="name"><span id="_name"></span>작가</p>
                <p class="info" id="_info"></p>
            </div>
            <p class="section work_desc" id="_description">2</p>
            <div class="section other_work">
                <p class="title">Selected Works</p>
                <div class="swiper m_other_work_slide">
                    <div class="swiper-wrapper"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="/js/gallery.js"></script>
<script>
    // font
    (function(d) {
        var config = {
                kitId: 'vyb7knu',
                scriptTimeout: 3000,
                async: true
            },
            h=d.documentElement,t=setTimeout(function(){h.className=h.className.replace(/\bwf-loading\b/g,"")+" wf-inactive";},config.scriptTimeout),tk=d.createElement("script"),f=false,s=d.getElementsByTagName("script")[0],a;h.className+=" wf-loading";tk.src='https://use.typekit.net/'+config.kitId+'.js';tk.async=true;tk.onload=tk.onreadystatechange=function(){a=this.readyState;if(f||a&&a!="complete"&&a!="loaded")return;f=true;clearTimeout(t);try{Typekit.load(config)}catch(e){}};s.parentNode.insertBefore(tk,s)
    })(document);

    /* **************************************** *
     * 01) ON READY
     * **************************************** */
    $(document).ready(function () {
        var type = getParameterByName('num');
        var artist_num = (type) ? type : 1;

        get_artist_all();
        setTimeout(function () {
            get_artist(artist_num);
        }, 200);
    });

    /* **************************************** *
     * 02) MOUSE WHEEL EVENT (PC)
     * **************************************** */
    $('.cover').bind('wheel', function(){
        $('.cover .scroll_down, .cover .title').addClass('remove');

        setTimeout(function () {
            $('.content.detail').addClass('view');
        }, 200);

        setTimeout(function () {
            $('.cover').addClass('remove');
            $('#header').removeClass('transparent');
            $('.content.detail').addClass('view');
        }, 900);

        setTimeout(function () {
            $('.cover').remove();
        }, 2200);
    });

    /* **************************************** *
     * 03) SWIPER SLIDE
     * **************************************** */
    function make_m_other_work_slide() {
        var m_other_work_slide = new Swiper(".m_other_work_slide", {
            slidesPerView: "auto",
            spaceBetween: 20,
        });
    }

    /* **************************************** *
     * 04) FUNCTIONS
     * **************************************** */
    function get_artist_all() {
        dataURL = 'https://cheongmacbackend.azurewebsites.net/v2/artists/preview';
        axios
            .get(dataURL, {
                headers: {
                    accept: 'application/json',
                }
            })
            .then((res) => {
                let data = res.data;

                var deviceWidth = $(window).width();
                if (deviceWidth <= '1140') {
                    // 모바일
                    data.forEach(function(e){
                        $('.gallery.m .section.artist_list').append(
                            "<div class='item _"+e.id+"' onclick='get_artist("+e.id+")'>"+e.name+"</div>"
                        );
                    });
                } else {
                    // PC
                    $('#header').addClass('transparent');

                    $('.gallery.pc #_artist_length').text(res.data.length);

                    data.forEach(function(e){
                        $('.gallery.pc .view_all .section.list').append(
                            "<div class='item' onclick='artist_direct_select("+e.id+")'>"+e.name+" "+e.nameEnglish+"</div>"
                        );
                    });
                }
            })
            .catch(() => {
                alert('오류가 발생하였습니다.');
                location.replace('https://www.yeshazi.com')
            });
    }

    function get_artist(num) {
        dataURL = 'https://cheongmacbackend.azurewebsites.net/v2/works/artistId/' + num;
        axios
            .get(dataURL, {
                headers: {
                    accept: 'application/json',
                }
            })
            .then((res) => {
                let data = res.data;

                var deviceWidth = $(window).width();
                if (deviceWidth <= '1140') {
                    // 모바일
                    $('.gallery.m .artist_list .item').removeClass('active');
                    $('.gallery.m .artist_list .item._' + num).addClass('active');

                    $('.gallery.m #_name').text(data[0].artist.name);
                    $('.gallery.m #_nameEnglish').text(data[0].artist.nameEnglish);
                    $('.gallery.m #_work_img').attr('src', data[0].artist.imageUrl);
                    $('.gallery.m #_location').text(data[0].location);
                    $('.gallery.m #_info').text(data[0].artist.info);
                    $('.gallery.m #_description').text(data[0].artist.description);

                    $(".m_other_work_slide .swiper-wrapper .swiper-slide").remove();
                    data.forEach(function(e){
                        $(".m_other_work_slide .swiper-wrapper").append(
                            "<div class='swiper-slide'>" +
                            "<div class='item' onclick=\"detail_view('work', "+e.artist.id+")\">" +
                            "<img class='thumbnail' src='"+e.imageUrl+"'>" +
                            "<p class='work_name'>"+e.name+"</p>" +
                            "<p class='name'>"+e.artist.name+" 作</p>" +
                            "</div>" +
                            "</div>");
                    });
                    make_m_other_work_slide();
                } else {
                    // PC
                    $('.gallery.pc #_name').text(data[0].artist.name);
                    $('.gallery.pc #_nameEnglish').text(data[0].artist.nameEnglish);
                    $('.gallery.pc #_info').text(data[0].artist.info);
                    $('.gallery.pc #_about').text(data[0].artist.about);
                    $('.gallery.pc #_work_img').attr('src', data[0].imageUrl);
                    $('.gallery.pc #_artist_img').attr('src', data[0].artist.imageUrl);
                    $('.gallery.pc #_description').text(data[0].artist.abo);

                    $('.gallery.pc #_artist_activeNum').text(data[0].artist.id);
                }
            })
            .catch(() => {
                alert('오류가 발생하였습니다.');
                location.replace('https://www.yeshazi.com')
            });
    }
    
    function slide_change(direction) {
        var active_slide = parseInt($('.gallery.pc #_artist_activeNum').text());
        var slide_length = parseInt($('.gallery.pc #_artist_length').text());

        if ( direction === 'prev' ) {
            if ( active_slide - 1 < 1 ) {
                active_slide = slide_length;
            } else {
                active_slide--;
            }
            $('.gallery.pc #_artist_activeNum').text(active_slide);
        }

        if ( direction === 'next' ) {
            if ( active_slide + 1 > slide_length ) {
                active_slide = 1;
            } else {
                active_slide++;
            }
            $('.gallery.pc #_artist_activeNum').text(active_slide);
        }

        get_artist(active_slide);
    }

    function artist_direct_select(e) {
        $('.gallery.pc .view_all').removeClass('view');
        get_artist(e);
    }

    $('.gallery.pc .slide_move .all').click(function () {
        $('.gallery.pc .view_all').addClass('view');
    });

    $('.gallery.pc .view_all .return').click(function () {
        $('.gallery.pc .view_all').removeClass('view');
    });

    $('.gallery.pc .introduce .more').click(function () {
        var active_slide = parseInt($('.gallery.pc #_artist_activeNum').text());
        detail_view('work', active_slide)
    });
</script>