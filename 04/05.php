<?php
include_once('../head.php');
include_once('../page_chk.php');
?>
    <link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/equip_facility.css"/>
    <div class="wrap">
        <div id="contents">
            <?php
            include_once('../page_top.php');
            ?>
            <?php
            include_once('slide_equipment.php');
            ?>
        </div>
    </div>
    <script>
        $(document).ready(function(){
            $("button[data-slide-index='8']").trigger('click');
        });
    </script>
<?php
include_once('../footer.php');
?>