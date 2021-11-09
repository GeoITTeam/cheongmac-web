<?php
include_once('../head.php');
include_once('../page_chk.php');
?>
    <link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/equip_facility.css"/>
    <div class="wrap">
        <div id="contents" class="type2">
            <?php
            include_once('../page_top.php');
            ?>
            <?php
            include_once('slide_facility.php');
            ?>
        </div>
    </div>
    <script>
        $(document).ready(function(){
            $("button[data-slide-index='0']").trigger('click');
        });
    </script>
<?php
include_once('../footer.php');
?>