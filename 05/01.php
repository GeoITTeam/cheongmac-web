<?php
include_once('../head.php');
include_once('../page_chk.php');
?>
<link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
/>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/story.css"/>
<div class="root_wrap">
    <div id="root_contents">
        <?php
        include_once('../page_top.php');
        ?>
        <?php
        include_once('modal_story.php');
        include_once('modal_story_root.php');
        include_once('module_story.php');
        ?>
        <section>
            <div class="root_05">
                <div class="left_tree"></div>
                <div class="right_tree"></div>
                <div class="root_05_t">
                    </h2>
                    <h2 class="title_s bold">
                        ▼ 아래 책을 눌러보세요.
                    </h2>
                </div>
                <div class="card_table">
                    <div class="cards">
                        <?php
                            // 청맥이야기루트책생성 코드
                            for($i=1;$i<5;$i++){
                                $menuLabel=array("NEW","HOT","GOOD","GREAT");
                                $menuTitle=array("공지사항","연구/학회","청맥 뉴스","착한 청맥");
                                $menuInfo=array(
                                    "\"청맥의 변화\"",
                                    "\"환자를 위한 연구\"",
                                    "\"청맥의 값진 일\"",
                                    "\"행복을 나누는 방법\"");
                                $menuForumId = array("notice","news","media","contribution");
                                ?>
                                <div class="card<?=$i?>" onclick="story_root_modal_open('story_book_view','<?=$menuForumId[$i - 1]?>');">
                                    <div class="img"></div>
                                    <div class="txt">
                                        <div class="txt_wrap">
                                            <div class="txt_label">
                                                <p class="label_p">
                                                    <?=$menuLabel[$i - 1]?>
                                                </p>
                                            </div>
                                            <div class="txt_title bold"><?=$menuTitle[$i - 1]?></div>
                                        </div>
                                        <div class="txt_info"><?=$menuInfo[$i - 1]?></div>
                                    </div>
                                </div>
                        <?php
                            }
                        ?>
                    </div>
                    <div class="table"></div>
                </div>
            </div>
        </section>
    </div>
</div>
<script>
    $(document).ready(function (){

        let maskWidth  = window.document.body.clientWidth;

        $('.card1').on('click',function(){
            $('#bb-bookblock > div').css('display','none');
            $('#bb-bookblock > div:nth-child(1)').css('display','block');
            if(maskWidth < 1140){
                $('#bb-bookblock > div:nth-child(1) > div:nth-child(1)').css('display','none');
                $('.close').css('top','71px');
                $('.close').css('right','0');
                $('.close').css('left','100px');
            }else{
                $('.close').css('top','210px');
                $('.close').css('right','0');
                $('.close').css('left','1010px');
            }
            $('.modal_inner').css('background','transparent');
            $('.close').css('background','#C03E29');
            $('.modal_inner').css('border','none');
            $('.modal_inner').css('padding','0');
            $('.close').css('padding','0px 12px');
            $('.close').css('color','white');
            $('.close').css('position','relative');
        });

        $('.card2').on('click',function(){
            $('#bb-bookblock > div').css('display','none');
            $('#bb-bookblock > div:nth-child(2)').css('display','block');
            if(maskWidth < 1140){
                $('#bb-bookblock > div:nth-child(2) > div:nth-child(1)').css('display','none');
                $('.close').css('top','71px');
                $('.close').css('right','0');
                $('.close').css('left','100px');
            }else{
                $('.close').css('top','210px');
                $('.close').css('right','0');
                $('.close').css('left','1010px');
            }
            $('.modal_inner').css('background','transparent');
            $('.close').css('background','#494990');
            $('.modal_inner').css('border','none');
            $('.modal_inner').css('padding','0');
            $('.close').css('padding','0px 12px');
            $('.close').css('color','white');
            $('.close').css('position','relative');
        });

        $('.card3').on('click',function(){
            $('#bb-bookblock > div').css('display','none');
            $('#bb-bookblock > div:nth-child(3)').css('display','block');
            if(maskWidth < 1140){
                $('#bb-bookblock > div:nth-child(3) > div:nth-child(1)').css('display','none');
                $('.close').css('top','71px');
                $('.close').css('right','0');
                $('.close').css('left','100px');
            }else{
                $('.close').css('top','210px');
                $('.close').css('right','0');
                $('.close').css('left','1010px');
            }
            $('.modal_inner').css('background','transparent');
            $('.close').css('background','#1C2636');
            $('.modal_inner').css('border','none');
            $('.modal_inner').css('padding','0');
            $('.close').css('padding','0px 12px');
            $('.close').css('color','white');
            $('.close').css('position','relative');
        });

        $('.card4').on('click',function(){
            $('#bb-bookblock > div').css('display','none');
            $('#bb-bookblock > div:nth-child(4)').css('display','block');
            if(maskWidth < 1140){
                $('#bb-bookblock > div:nth-child(4) > div:nth-child(1)').css('display','none');
                $('.close').css('top','71px');
                $('.close').css('right','0');
                $('.close').css('left','100px');
            }else{
                $('.close').css('top','210px');
                $('.close').css('right','0');
                $('.close').css('left','1010px');
            }
            $('.modal_inner').css('background','transparent');
            $('.close').css('background','#7cc1c0');
            $('.modal_inner').css('border','none');
            $('.modal_inner').css('padding','0');
            $('.close').css('padding','0px 12px');
            $('.close').css('color','white');
            $('.close').css('position','relative');
        });

        $(window).on('resize', function() {
            maskWidth = window.document.body.clientWidth;

            if(maskWidth < 1140){
                $('#bb-bookblock > div > div:nth-child(1)').css('display','none');
                $('#bb-bookblock > div > div:nth-child(2)').css('display','block');
                $('.close').css('top','71px');
                $('.close').css('right','0');
                $('.close').css('left','100px');
            }else{
                $('#bb-bookblock > div > div:nth-child(1)').css('display','block');
                $('#bb-bookblock > div > div:nth-child(2)').css('display','block');
                $('.close').css('top','210px');
                $('.close').css('right','0');
                $('.close').css('left','1010px');
            }
        });

        $('a').on('click', function() {
            $('.close').attr('style','');
            $('.modal_inner').attr('style','');
        });

    });
</script>
<?php
include_once('../footer.php');
?>
