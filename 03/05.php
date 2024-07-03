<?php
include_once('../head.php');
include_once('./modal_medical.php');
include_once('../page_chk.php');
?>

<?php include_once('../page_top.php') ?>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/medical.css"/>

<div class="medicalField avf">
    <!-- about: 청맥의 투석혈관 -->
    <?php include_once('./avf/about.php') ?>

    <!-- compare: 투석혈관의 조성 -->
    <?php include_once('./avf/compare.php') ?>

    <!-- revision: 투석혈관 교정술 및 축소술 -->
    <?php include_once('./avf/revision.php') ?>

    <!-- access: 혈관개통술 -->
    <?php include_once('./avf/access.php') ?>

    <!-- difference: 청맥만의 차별점 -->
    <?php include_once('./avf/difference.php') ?>

    <!-- insertion: 펌카테터 삽입 & 제거술 -->
    <?php include_once('./avf/insertion.php') ?>

    <!-- management: 투석혈관 관리 -->
    <?php include_once('./avf/management.php') ?>

    <!-- faq: 자주하는 질문 TOP 4 -->
    <?php include_once('./avf/faq.php') ?>
</div>

<script type='text/javascript' src='<?=JS_URL?>/jquery.waypoints.min.js'></script>
<script type='text/javascript' src='<?=JS_URL?>/ScrollToPlugin.min.js'></script>
<script type='text/javascript' src='<?=JS_URL?>/skrollr.min.js'></script>
<script type='text/javascript' src='<?=JS_URL?>/SplitTextmin.js'></script>
<script type='text/javascript' src='<?=JS_URL?>/sub.js'></script>
<script type="text/javascript" src="<?=JS_URL?>/medical.js"></script>
<script>
    let anime_dura = 0;
    let scrollPosition = 0;
</script>

<script>
    $(window).resize(function () {
        location.reload();
    });
</script>
<?php
include_once('../footer.php');
?>
