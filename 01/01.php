<?php
include_once('../head.php');
?>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/sub.css"/>
<style>
    ::-webkit-scrollbar {
        display: none !important;
    }
</style>
<div id="introduce_outer">
    <div id="introduce_inner">
        <div class='cursor'></div>
        <a href="<?=URL_MENU_01?>/02.php"><div class="item introduction" data-menu="introduction"></div></a>
        <a href="<?=URL_MENU_01?>/03.php"><div class="item philosophy" data-menu="philosophy"></div></a>
        <a href="<?=URL_MENU_01?>/04.php"><div class="item history" data-menu="history"></div></a>
    </div>
    <div class="marquee_outer">
        <div class="marquee_inner"><span class="content"></span><span class="content"></span><span class="content"></span><span class="content"></span></div>
        <div class="marquee_inner"><span class="content"></span><span class="content"></span><span class="content"></span><span class="content"></span></div>
        <div class="marquee_inner"><span class="content"></span><span class="content"></span><span class="content"></span><span class="content"></span></div>
    </div>
</div>
<script>
    $(function () {
        // init (청맥인사)
        $('.doctors_modal_content.career').remove();
        $('#introduce_outer').addClass('introduction');

        // menu hover event
        $('#introduce_inner .item').mouseenter(function () {
            let activeTab = $(this).attr('data-menu');
            $('#introduce_outer').removeClass();
            $('#introduce_outer').addClass(activeTab);

            // menu bg remove&append + css
            let bg_item_cnt = 0;
            if ( activeTab == 'philosophy' ) { bg_item_cnt = 4; }
            if ( activeTab == 'introduction' ) { bg_item_cnt = 4; }
            if ( activeTab == 'history' ) { bg_item_cnt = 6; }
            $('#introduce_outer .marquee_inner .content').remove();
            for (let i=1; i<=bg_item_cnt; i++) { $('#introduce_outer .marquee_inner').append('<span class="content"></span>'); }
            let bg_width = 100 / bg_item_cnt - 1 + '%';
            $('#introduce_outer .marquee_inner .content').css('width', bg_width);
        });

        // mousemove event (angle change)
        let constrain = 40;

        function transforms(x, y, el) {
            let box = el.getBoundingClientRect();
            let calcX = -(y - box.y - (box.height / 2)) / constrain;
            let calcY = (x - box.x - (box.width / 2)) / constrain;
            return "perspective(3000px) "
                + "   rotateX("+ calcX +"deg) "
                + "   rotateY("+ calcY +"deg) "
                + "   translateX("+ (calcY * 8) +"px) "
                + "   translateY("+ (calcX * -8) +"px) ";
        }

        function transformElement(el, xyEl) {
            el.style.transform  = transforms.apply(null, xyEl);
        }

        $('#introduce_inner .item').mousemove(function (e) {
            let ex1Layer;
            if( $(this).attr('data-menu') == 'introduction' ) {
                ex1Layer = document.getElementsByClassName("item")[0];
            }
            if( $(this).attr('data-menu') == 'philosophy' ) {
                ex1Layer = document.getElementsByClassName("item")[1];
            }
            if( $(this).attr('data-menu') == 'history' ) {
                ex1Layer = document.getElementsByClassName("item")[2];
            }
            let xy = [e.clientX, e.clientY];
            let position = xy.concat([ex1Layer]);
            window.requestAnimationFrame(function(){
                transformElement(ex1Layer, position);
            });
            $('.cursor').css('display', 'block');
            $('.cursor').css({left: e.pageX, top: e.pageY});
        });

        // mouseleave event (angle return)
        $('#introduce_inner .item').mouseleave(function () {
            let data_menu = $(this).attr('data-menu');
            if ( data_menu == 'introduction' ) {
                $(this).css('transform', 'perspective(900px) rotateY(350deg) scale(0.95)');
            }
            if ( data_menu == 'philosophy' ) {
                $(this).css('transform', 'none');
            }
            if ( data_menu == 'history' ) {
                $(this).css('transform', 'perspective(900px) rotateY(-350deg) scale(0.95)');
            }
            $('.cursor').css('display', 'none');
        });

    });
</script>
<?php
include_once('../footer.php');
?>