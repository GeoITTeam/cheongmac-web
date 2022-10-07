<?php
include_once('../head.php');
?>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/medical.css"/>

<div class="medicalField">
    <!-- varicoseVein: 하지정맥류란? -->
    <section class="varicoseVein">
        <div class="content">
            <div class="mainTitle">
                <h2>Varicose vein</h2>
                <h1>하지정맥류란?</h1>
                <p>하지정맥류는 판막 손상으로 인해 심장방향
                    으로 가야 할 혈액이 다리 쪽으로 역류해
                    발생하는 혈관질환 입니다.</p>
            </div>
        </div>
        <div class="description">
            <img src="../images/03/temp_01.png" alt="temp_01">
        </div>
    </section>

    <!-- mainCause: 하지정맥류의 원인 -->
    <section class="mainCause">
        <div class="content">
            <div class="mainTitle">
                <h2>Main Cause</h2>
                <h1>하지정맥류의 원인</h1>
                <p>하지정맥류는 선천적인 영향도 있지만 호르몬,생활습관 등 후천적으로도 나타날 수 있습니다.
                    하지정맥류의 주요 원인은 다음과 같습니다.</p>
            </div>
            <div class="description">
                <div class="item">
                    <img src="../images/03/icon_family.svg" alt="가족력 이미지">
                    <h1>가족력</h1>
                    <p>하지정맥류 환자의70~80%에서
                        유전적 요인이 발견됨</p>
                </div>
                <div class="item">
                    <img src="../images/03/icon_habbit.svg" alt="생활습관 이미지">
                    <h1>생활습관</h1>
                    <p>오래 서 있거나 앉아있는 직업군,
                        다리의 압력을 높이는 습관과 패션</p>
                </div>
                <div class="item">
                    <img src="../images/03/icon_elder.svg" alt="노화 이미지">
                    <h1>노화</h1>
                    <p>나이가 들면 혈관의 탄력성이
                        떨어지고 판막이 약해짐</p>
                </div>
                <div class="item">
                    <img src="../images/03/icon_preagnant.svg" alt="임신 이미지">
                    <h1>임신</h1>
                    <p>임신 중 호르몬의 변화 및 높아진
                        복압이 혈액순환을 방해</p>
                </div>
                <div class="item">
                    <img src="../images/03/icon_obesity.svg" alt="비만 이미지">
                    <h1>비만</h1>
                    <p>다리 혈관이 받게되는 하중이
                        커져 판막이 망가지기 쉬움</p>
                </div>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript" src="<?=JS_URL?>/medical.js"></script>

<?php
include_once('../footer.php');
?>
