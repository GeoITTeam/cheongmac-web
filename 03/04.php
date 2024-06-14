<?php
include_once('../head.php');
include_once('./modal_medical.php');
include_once('../page_chk.php');
?>

<?php include_once('../page_top.php') ?>

<link rel="stylesheet" as="style" crossorigin href="https://cdn.jsdelivr.net/gh/ungveloper/web-fonts/Suite/font-face.css" />
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/medical.css"/>

<div class="medicalField arteriopathy">
    <!-- overview: 동맥혈관질환 -->
    <?php include_once('./arteriopathy/overview.php') ?>

    <!-- cause: 동맥혈관질환의 원인 -->
    <?php include_once('./arteriopathy/cause.php') ?>

    <!-- paod: 말초동맥폐쇄질환이란? -->
    <?php include_once('./arteriopathy/paod.php') ?>

    <!-- symptom: 말초동맥폐쇄증 증상 -->
    <?php include_once('./arteriopathy/symptom.php') ?>

    <!-- diagnosis: 말초동맥폐쇄증 진단 -->
    <?php include_once('./arteriopathy/diagnosis.php') ?>

    <!-- therapy: 말초동맥폐쇄증 치료 -->
    <?php include_once('./arteriopathy/therapy.php') ?>

    <!-- treatment: 청맥의 원스톱 치료 -->
    <?php include_once('./arteriopathy/treatment.php') ?>

    <!-- aortic: 복부대동맥류란? -->
    <?php include_once('./arteriopathy/aortic.php') ?>

    <!-- diagnosis2: 복부대동맥류 진단 -->
    <?php include_once('./arteriopathy/diagnosis2.php') ?>

    <!-- therapy2: 복부대동맥류 치료 -->
    <?php include_once('./arteriopathy/therapy2.php') ?>

    <!-- faq: 자주하는 질문 TOP5 -->
    <?php include_once('./arteriopathy/faq.php') ?>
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
include_once('./_modal/arteriopathy.php');
include_once('../footer.php');
?>
