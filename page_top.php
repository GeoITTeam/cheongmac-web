<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/page.css"/>
<section>
    <div id="page_top" class="title_wrap" style="">
        <div class="section_title_sub sitemap">
            <a class="sitemap_home" href="<?=URL_청맥?>"></a>
            <?php
            if($top_page_name == $now_page_name || $now_page_name == '치료후기'){
                ?>
                <span class="sitemap_line"></span>
                <a class="sitemap_first"><?= $now_page_name ?></a>
                <?php
            }else{
                ?>
                <span class="sitemap_line"></span>
                <a class="sitemap_first"><?= $top_page_name ?></a>
                <span class="sitemap_line"></span>
                <a class="sitemap_second" href="<?=URL_청맥.'/0'.($page).'/0'.($page_num).'.php'?><?php if('/0'.($page).'/0'.($page_num) == "/06/06"){echo '?category=01';}?>"><?= $now_page_name ?></a>
                <?php
            }
            ?>
        </div>
        <div class="section_title_sub top">
            <div class="title_first">
                <?php
                if($now_page_name == '청맥의료진') {
                    echo "청맥은 어떤 의료진과 함께하나요?";
                }else if($now_page_name == '청맥이야기'){
                    echo "오늘의 소식은 무엇인가요?";
                }else if($now_page_name == '치료후기'){
                    echo "<span class='first_main'>어떻게 좋아졌나요?</span>";
                    echo"
                    <span class='first_child'>청맥은 환자의 건강한 삶까지 지켜드립니다.</span>
                    ";
                }else if($now_page_name == '의료진 상담'){
                    echo "
                    <style>
                        .title_first{
                            text-align: left;
                            margin: 50px 20px 0;
                        }
                    </style>
                    ";
                    echo "<span class='first_main'>어떤점이 궁금하신가요?</span>";
                    echo"
                    <span class='first_child'>궁금한 사항을 알려주시면 의료진이 직접 답변드립니다.</span>
                    ";
                }else{
                    echo $top_page_name;
                }
                ?>
            </div>
            <?php
            if($top_page_name != $now_page_name && $now_page_name != '치료후기' ){
                for ($i = 2; $i <= $page_cnt + 1; $i++) {
                    if(${'MENU_NAME'.'_'.$page.'_'.$i} != ${'MENU_NAME_3_3'}){
                        ?>
                        <a class="title_second
                        <?php
                        if($now_page_name == ${'MENU_NAME'.'_'.$page.'_'.$i}){
                            ?>
                         active
                        <?php
                        }
                        ?>
                        " href="<?=URL_청맥.'/0'.($page).'/0'.($i).'.php'?><?php if('/0'.($page).'/0'.($i) == "/06/06"){echo '?category=01';}?>"><?= ${'MENU_NAME'.'_'.$page.'_'.$i} ?></a>
                        <?php
                        if($i != $page_cnt + 1){
                            ?>
                            <span class="title_line"> / </span>
                            <?php
                        }
                        ?>
                        <?php
                    }
                }
            }
            ?>
        </div>
    </div>
</section>
