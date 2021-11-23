<?php
include_once('../head.php');
?>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/sub.css"/>
<style>
    ::-webkit-scrollbar {
        display: none !important;
    }
</style>
<section class="on">
    <div class="guide_wrap">
        <div class="img_shadow"></div>
        <div class="guide_container">
            <p class="title fade_in_up">
                청맥병원이 처음이신가요?
            </p>
            <p class="desc fade_in_up">
                청맥병원은 전문성을 바탕으로 한 혈관의 새로운 지표를 제시합니다.
            </p>
            <ul class="menu_list fade_in_up">
                <a href="<?=URL_MENU_06?>/02.php">
                    <li>
                        <span></span>
                        <br>
                        <span>
                            <?=$MENU_NAME_6_2?>
                        </span>
                    </li>
                </a>
                <a href="<?=URL_MENU_06?>/03.php">
                    <li>
                        <span></span>
                        <br>
                        <span>
                            <?=$MENU_NAME_6_3?>
                        </span>
                    </li>
                </a>
                <a href="<?=URL_MENU_06?>/04.php">
                    <li>
                        <span></span>
                        <br>
                        <span>
                            <?=$MENU_NAME_6_4?>
                        </span>
                    </li>
                </a>
                <a href="<?=URL_MENU_06?>/05.php" class="mb_0">
                    <li>
                        <span></span>
                        <br>
                        <span>
                            <?=$MENU_NAME_6_5?>
                        </span>
                    </li>
                </a>
                <a href="<?=URL_MENU_06?>/06.php?category=01" class="mb_0">
                    <li>
                        <span></span>
                        <br>
                        <span>
                            <?=$MENU_NAME_6_6?>
                        </span>
                    </li>
                </a>
            </ul>
        </div>
    </div>
</section>
<script>
    $(function () {
        $('#header').addClass('transparent');
    });
</script>
<?php
include_once('../footer.php');
?>

