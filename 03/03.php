<?php
include_once('../head.php');
include_once('./modal_medical.php');
include_once('../page_chk.php');
?>

<?php include_once('../page_top.php') ?>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/medical.css"/>

<div class="medicalField">
    <!-- vascularHospital: 혈관 병원 -->
    <?php include_once('./bloodVessel/vascularHospital.php')?>

    <!-- vascularOneTopExamination: 청맥의 원탑 검사 -->
    <?php include_once('./bloodVessel/vascularOneTopExamination.php')?>

    <!-- surgicalClinicalExperience: 외과 전문의 치료 경험 -->
    <?php include_once('./bloodVessel/surgicalClinicalExperience.php')?>

    <!-- vascularOneDayTreatment: 청맥의 원데이 치료? -->
    <?php include_once('./bloodVessel/vascularOneDayTreatment.php')?>

    <!-- qNa : 자주하는 질문 -->
    <?php include_once('./bloodVessel/qNa.php')?>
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
