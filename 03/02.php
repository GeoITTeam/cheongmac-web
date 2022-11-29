<?php
    include_once('../head.php');
    include_once('./modal_medical.php');
    include_once('../page_chk.php');
?>

<?php include_once('../page_top.php') ?>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/bloodVesselMotion.css"/>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/medical.css"/>

<div class="medicalField">
    <!-- varicoseVein: 하지정맥류란? -->
    <?php include_once('./varicoseVein/varicoseVein.php')?>

    <!-- mainCause: 하지정맥류의 원인 -->
    <?php include_once('./varicoseVein/mainCause.php')?>

    <!-- Diagnosis: 하지정맥류 진단 -->
    <?php include_once('./varicoseVein/diagnosis.php')?>

    <!-- medicalTreatment: 하지정맥류 치료법 -->
    <?php include_once('./varicoseVein/medicalTreatment.php')?>

    <!-- medicalTreatment: 수술적 방법 비교 -->
    <?php include_once('./varicoseVein/surgeryComparison.php')?>

    <!-- differentiatedTreatment: 청맥병원의 차별화된 치료법 (복합 드림 치료) -->
    <?php include_once('./varicoseVein/differentiatedTreatment.php')?>

    <!-- differenceOfCheongmac: 청맥병원의 다른 점 -->
    <?php include_once('./varicoseVein/differenceOfCheongmac.php')?>

    <!-- slogan: 슬로건 -->
    <?php include_once('./varicoseVein/slogan.php')?>

    <!-- selfDiagnosis: 하지정맥류 자가 진단 -->
    <?php include_once('./varicoseVein/selfDiagnosis.php')?>

    <!-- qNa: 자주하는 질문 -->
    <?php include_once('./varicoseVein/qNa.php')?>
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
