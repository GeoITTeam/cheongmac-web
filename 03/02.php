<?php
include_once('../head.php');
include_once('../page_chk.php');
?>
<div class="wrap">
    <div id="contents">
        <?php
        include_once('../page_top.php');
        ?>
        <section class="img_content on">
            <span class="view_pc fade_in_up">
                <img src="<?=ST_CONTENTS_URL?>/page_3_2_1.jpg">
                <img src="<?=ST_CONTENTS_URL?>/page_3_2_2.jpg">
                <img src="<?=ST_CONTENTS_URL?>/page_3_2_3.jpg">
            </span>
            <span class="view_mobile fade_in_up">
                <img src="<?=ST_CONTENTS_URL?>/page_3_2_1_m.jpg">
                <img src="<?=ST_CONTENTS_URL?>/page_3_2_2_m.jpg">
                <img src="<?=ST_CONTENTS_URL?>/page_3_2_3_m.jpg">
            </span>
        </section>
    </div>
</div>
<?php
include_once('../footer.php');
?>