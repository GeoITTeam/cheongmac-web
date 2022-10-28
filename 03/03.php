<?php
include_once('../head.php');
include_once('./modal_medical.php');
?>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/medical.css"/>

<div class="medicalField">
    <!-- bloodVessel: 혈관질환이란? -->
    <?php include_once('./bloodVessel/bloodVessel.php')?>

    <!-- vascularDisease: 정밀검사장비 -->
    <?php include_once('./bloodVessel/vascularDisease.php')?>

    <!-- dialysis: 투석이란? -->
    <?php include_once('./bloodVessel/dialysis.php')?>

    <!-- varicoseVein: 동맥경화란? -->
    <?php include_once('./bloodVessel/atherosclerosis.php')?>

    <!-- qNa : 자주하는 질문 -->
    <?php include_once('./bloodVessel/qNa.php')?>
</div>

<script type="text/javascript" src="<?=JS_URL?>/medical.js"></script>

<?php
include_once('../footer.php');
?>
