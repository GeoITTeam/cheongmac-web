<?php
include_once('../head.php');
include_once('./modal_medical.php');
include_once('../page_chk.php');
?>

<?php include_once('../page_top.php') ?>

<link rel="stylesheet" as="style" crossorigin href="https://cdn.jsdelivr.net/gh/ungveloper/web-fonts/Suite/font-face.css" />
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/medical.css"/>

<div class="medicalField">
    <!-- 01: - -->
    <?php include_once('./pelvic/01.php') ?>

    <!-- 02: - -->
    <?php include_once('./pelvic/02.php') ?>

    <!-- 03: - -->
    <?php include_once('./pelvic/03.php') ?>

    <!-- 04: - -->
    <?php include_once('./pelvic/04.php') ?>

    <!-- 05: - -->
    <?php include_once('./pelvic/05.php') ?>

    <!-- 06: - -->
    <?php include_once('./pelvic/06.php') ?>

    <!-- 07: - -->
    <?php include_once('./pelvic/07.php') ?>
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
<?php
include_once('../footer.php');
?>
