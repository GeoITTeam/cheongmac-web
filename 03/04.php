<?php
include_once('../head.php');
include_once('./modal_medical.php');
include_once('../page_chk.php');
?>

<?php include_once('../page_top.php') ?>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/medical.css"/>

<div class="medicalField">
    <!--temp-->
    <!-- metabolicAbout: 정의 -->
<!--    --><?php //include_once('./metabolic/about.php')?>

    <!-- metabolicDiagnosis: 진단 -->
<!--    --><?php //include_once('./metabolic/diagnosis.php')?>

    <!-- metabolicCause: 원인 -->
<!--    --><?php //include_once('./metabolic/cause.php')?>

    <!-- metabolicCure: 치료 -->
<!--    --><?php //include_once('./metabolic/cure.php')?>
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


    // 2023.08.07 temp
    window.location.href = "/";
</script>
<?php
include_once('../footer.php');
?>
