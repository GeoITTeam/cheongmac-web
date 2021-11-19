<?php
include_once('../head.php');
include_once('../page_chk.php');
include_once('../modal_alert.php');
?>
<style>
    div.gb_title strong{
        margin-right:0;
    }
</style>
<div class="wrap">
    <div id="contents_05_06">
        <?php
        include_once('../page_top.php');
        ?>
        <?php
        include_once('list_care.php');
        ?>
    </div>
</div>
<script>
    $('document').ready(function(){

        // 1. 사이즈별 간격 조절
        let maskWidth  = window.document.body.clientWidth;
        if(maskWidth > 1140){
            $("#header").addClass("transparent");
            $("#header").addClass("type2");

            // 2. 스크롤시 헤더 모드 변경
            let windowOffset = $(this).scrollTop();
            $(window).on('scroll', function(){
                if(windowOffset != 0 && $(this).scrollTop() > 0){
                    $("#header").removeClass("transparent");
                    $("#header").removeClass("type2");
                }else{
                    $("#header").addClass("transparent");
                    $("#header").addClass("type2");
                }
                windowOffset = $(this).scrollTop();
            });

        }else{
            $("#header").removeClass("transparent");
            $("#header").removeClass("type2");
        }

        $('#header').on('mouseover',function(){
            $("#header").removeClass("type2");
        });

        $('#header').mouseleave(function(){
            $("#header").addClass("type2");
        });

    });
</script>
<?php
include_once('../footer.php');
?>

