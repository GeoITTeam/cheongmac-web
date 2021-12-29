<link href="<?=ST_MAIN_URL?>/ic_main_favicon.ico" rel="icon">
<link rel="stylesheet" type="text/css" href="https://cdn.rawgit.com/moonspam/NanumSquare/master/nanumsquare.css">
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/xeicon.min.css">
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/diagnosis.css">
<script type="text/javascript" src="<?=JS_URL?>/jquery-1.11.3.min.js"></script>
<script type="text/javascript" src="<?=JS_URL?>/TweenMax.min.js"></script>

<section id="diagnosis">
    <div class="pc_layout">
        <header><a href="https://xn--zb0b219e.com"><img src="<?=ST_COMMON_URL?>/ic_header_logo_w.svg"></a></header>
        <div class="content">
            <div class="title"><img src="https://cheongmac.blob.core.windows.net/temp/event_pc_title.png"/></div>
            <div class="trees event_obj"><img src="https://cheongmac.blob.core.windows.net/temp/event_pc_trees.png"></div>
            <div class="moon event_obj"><img src="https://cheongmac.blob.core.windows.net/temp/event_pc_moon.png"></div>
            <div class="rudolfs event_obj"></div>
            <div class="event" onclick="event_view()">
                <img class="santa" src="https://cheongmac.blob.core.windows.net/temp/event_pc_santa.png">
                <img class="info" src="">
            </div>
            <div class="bottom event_obj"></div>
        </div>
    </div>
    <div class="m_layout">
        <div class="title"><img src="https://cheongmac.blob.core.windows.net/temp/event_m_title.png"></div>
        <div class="trees event_obj"><img src="https://cheongmac.blob.core.windows.net/temp/event_m_trees.png"></div>
        <div class="moon event_obj"><img src="https://cheongmac.blob.core.windows.net/temp/event_m_moon.png"></div>
        <div class="rudolfs event_obj"></div>
        <div class="event" onclick="event_view()">
            <img class="santa" src="https://cheongmac.blob.core.windows.net/temp/event_m_santa.png">
            <img class="info" src="">
        </div>
        <div class="bottom event_obj"></div>
        <img class="detail_view event_obj" onclick="event_view()" src="https://cheongmac.blob.core.windows.net/temp/event_m_detail_view.png">
    </div>

</section>

<script>
    let count = 0;
    let timer = 300;

    $(document).ready(function(){
        $(".event_obj").addClass("onload");

        if ( $(window).width() > '768' ) {
            setInterval(function() {
                if (count > 3 ) {
                    count = 1;
                } else {
                    count++;
                }
                $(".pc_layout .event .info").attr("src", "https://cheongmac.blob.core.windows.net/temp/event_pc_question_mark_" + count + ".png");
            }, timer);
        } else {
            setInterval(function() {
                if (count > 3 ) {
                    count = 1;
                } else {
                    count++;
                }
                $(".m_layout .event .info").attr("src", "https://cheongmac.blob.core.windows.net/temp/event_m_question_mark_" + count + ".png");
            }, timer);
        }
    });

    function event_view() {
        location.href = 'https://blog.naver.com/yeshazi/222601589702'
    }
</script>