<?php
// 기본 코드
include_once('../head.php');
include_once('../page_chk.php');
include_once('../modal_alert.php');
include_once('../module_start.php');

// 추가코드
include_once('module_medical.php');
include_once('modal_medical.php');
include_once('module_diagnosis.php');
include_once('modal_diagnosis.php');

// Q&A넣기
    $totalNum = 4;

    $q_1 =
        '
                        수술 후 회복까지 얼마나 걸리나요?
                        ';
    $q_2 =
        '
                        치료 후 재발할 수도 있나요?
                        ';
    $q_3 =
        '
                        다른 병원에서 적출술을 권하던데 가능할까요?
                        ';
    $q_4 =
        '
                        다른 질병이 있는데 가능한가요?
                        ';

    $a_1 =
        '
                          하지정맥류 증상이 경미하고 초기단계때에는 증상을 완화하고 진행속도를 늦춰주는 보존적 치료만으로 충분할 수 있습니다.
                          <br>
                          생활습관의 교정을 바탕으로 필요시 의료용 압박스타킹이나 비니페라 계통의 정맥작용 약물을 복용해주는게 도움이 됩니다.
                          <br>
                          하지만 이런 치료 만으로 증상을 조절할 수 없거나 진행을 늦추지 못하는 경우, 합병증이 동반된 경우에서는 반드시 적극적인 시술 및 수술을 통한 근본치료가 필요합니다.
                        ';
    $a_2 =
        '
                        하지정맥류는 질병 명 때문에 단순 다리에 국한된 질환이라 오인될 수 있지만, 혈액의 흐름에 따라 몸 전체와 연결되어 있는 전신순환의 혈관 질환입니다.
                        <br>
                        여러 원인에 의해 다리에서 혈액이 역류해 정체가 되면, 다리의 부종, 무거움, 피로감, 저림, 야간 경련, 통증, 가려움 등의 증상이 생깁니다.
                        <br>
                        단순 눈에 보이는 미용상의 문제로 잘못 인식하여 방치를 하게 되면 정맥 순환시스템이 무너지면서, 피부습진 등이 발생하고 나아가 만성 정맥부전증이 생기고 이로 인한 피부 괴사, 궤양, 혈전발생으로 인한 혈관염, 심부정맥 혈전증 등의 심각한 합병증을 유발 할 수 있습니다.
                        <br>
                        의심이 되면 조기에 진단하고 적절한 치료를 통한 예방하는 것만이 다른 합병증을 막을 수 있는 유일한 방법입니다.
                        ';
    $a_3 =
        '
                        ‘하지정맥은 재발을 잘한다…’라고 환자 및 보호자들이 오해를 많이 하고 있는 부분이 있습니다.
                        <br>
                        이러한 가장 큰 이유는 많은 클리닉 들에서 근본혈관을 치료하지 않고, 도드라지고, 육안적으로 보이는 혈관만을 일부 치료하거나 근본혈관의 치료가 충분하지 않았기 때문이라 생각됩니다.
                        <br>
                        그렇기 때문에 증상은 그대로 남아있고, 시간이 지나면서 혈관이 다시 도드라져 재발한 것처럼 보이는 것입니다.
                        ';
    $a_4 =
        '
                        눈에 보이지 않더라도 초음파 검사 시 혈액 역류가 있는 경우, 잠복성 하지정맥류라고 명칭하기도 합니다.
                        <br>
                        눈에 보이고 도드라져 있는 혈관(흔히 손등이나 발등에서 많이 관찰됩니다)이라도 초음파 검사상 역류가 없는 경우가 있고, 눈에 보이지 않더라도 초음파 검사상 혈액의 역류가 관찰되는 경우가 있습니다.
                        <br>
                         ‘눈에 보이는 것이 다가 아닙니다.’ 이를 꼭 명심해야 합니다.
                        <br>
                         하지정맥의 진단은 육안적으로, 증상만으로 진단을 받으면 안되고, 반드시 전문가의 진료 와 정확한 초음파 검사를 통한 진단을 받아야 합니다.  
                        ';
?>
<!-- s: 링크 -->
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/medical.css"/>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/diagnosis.css"/>
<!-- e: 링크 -->
<!-- s: 랩 코드 -->
<div class="wrap" id="medical">
    <div id="contents">
        <?php
        // 페이지탑 처리
        include_once('../page_top.php');
        ?>
        <!-- S -- 페이지 앵커 -->
        <div class="outer_tab">
            <div class="tab02">
                <ul>
                    <li><button type="button" class="current" data-tab="tab_cont01"><span>자가진단</button></li>
                    <li><button type="button" class="" data-tab="tab_cont02" ><span>자궁근종이란?</span></button></li>
                    <li><button type="button" class="" data-tab="tab_cont04"><span>치료방법</span></button></li>
                    <li><button type="button" class="" data-tab="tab_cont06"><span>Q&A</span></button></li>
                </ul>
            </div>
        </div>
        <!-- e -- 페이지 앵커 -->
        <!-- S -- 페이지 컨텐츠 -->
        <div id="root_03_07" class="inner_contents">
            <!-- 자가진단 -->
            <section id="tab_cont01" class="tab_content on">
                <div class="tab_title">
                    <div class="tit_eng">Myoma uteri Type</div>
                    <div class="tit_kor">자궁근종 자가진단</div>
                </div>
                <div class="tab_ment">
                    <div class="ment_box">
                        아래 테스트를 눌러 손쉽게 증상을 확인해보세요!
                    </div>
                </div>
                <div class="tab_bg">
                    <div class="bg_mobile" onclick="diagnosis_modal_open('uterus')">
                        <div class="mob_img"></div>
                        <div class="blob"></div>
                    </div>
                    <div class="bg_cont">
                        <div class="cont_txt">* 좌측 자궁진단 테스트를 눌러보세요!</div>
                        <div class="cont_img"></div>
                    </div>
                </div>
                <div class="tab_asta">
                    <span class="w600">* 위 휴대폰을 누르면</span> 진단 테스트를 하실 수 있습니다.
                </div>
            </section>
            <!-- 자가진단 -->
            <!-- 자궁근종이란? -->
            <section id="tab_cont02" class="tab_content">
                <div class="tab_title">
                    <div class="tit_eng">Myoma uteri</div>
                    <div class="tit_kor">자궁근종이란?</div>
                </div>
                <div class="tab_ment">
                    <div class="ment_box">
                        자궁 <span class="detail_mag">평활근<span class="detail_dot"></span></span>이 비정상적으로 증식해 발생하는 양성종양으로,
                        여성에게 발생하는 종양 중 가장 흔한 질환<br>
                        <br>
                        35세 이상 여성의 약 20%가 가지고 있으며 흔히 체부에 발생하지만<br>
                        드물게는 경관, 자궁인대, 자궁경부에도 발생
                    </div>
                </div>
                <div class="tab_picture">
                    <div class="pic_img"></div>
                    <div class="pic_img"></div>
                    <div class="pic_img"></div>
                </div>
            </section>
            <section id="tab_cont03" class="tab_content">
                <div class="tab_title">
                    <div class="tit_eng">Risk factor</div>
                    <div class="tit_kor">위험 증가요인</div>
                </div>
                <div class="tab_ment">
                    <div class="ment_box">
                        자궁근종의 발생 위험률을 증가시키는 대표 요인들
                    </div>
                </div>
                <div class="tab_box">
                    <div class="box_magnifier">
                        <div class="mag_word active">40세 이상</div>
                        <div class="mag_word">가족력</div>
                        <div class="mag_word">난임</div>
                        <div class="mag_word">비만</div>
                    </div>
                    <div class="box_ment">
                        * 상단 키워드를 <b>눌러보시면</b> 설명을 보실 수 있습니다.
                    </div>
                </div>
            </section>
            <!-- 자궁근종이란? -->
            <!-- 치료방법 -->
            <section id="tab_cont04" class="tab_content">
                <div class="tab_title">
                    <div class="tit_eng">Surgery Method</div>
                    <div class="tit_kor">자궁근종 색전술</div>
                </div>
                <div class="tab_ment">
                    <div class="ment_box">
                        작은 구멍만으로 진행하여 자궁의 손상없이<br>
                        근종만 확실히 제거하는 자궁보존치료
                    </div>
                </div>
                <div class="tab_box">
                    <div class="box_modal" onclick="medical_modal_open('popup_03_07_1');"></div>
                </div>
                <div class="tab_card">
                    <div class="card w50"></div>
                    <div class="card w50"></div>
                </div>
            </section>
            <section id="tab_cont05" class="tab_content">
                <div class="tab_title">
                    <div class="tit_eng">Surgery Method</div>
                    <div class="tit_kor">자궁 적출술vs색전술</div>
                </div>
                <div class="tab_ment">
                    <div class="ment_box">
                        자궁 수술 방식의 차이를 다양한 관점에서 비교해보고<br>
                        나에게 맞는 방법으로 받는 치료
                    </div>
                </div>
                <div class="tab_picture">
                    <div class="pic_bg"></div>
                </div>
            </section>
            <!-- 치료방법 -->
            <!-- 자주하는 질문-->
            <section id="tab_cont06" class="tab_content">
                <div class="tab_title">
                    <div class="tit_eng">Q&A</div>
                    <div class="tit_kor">Q&A</div>
                </div>
                <div class="tab_ment">
                    <div class="ment_box">
                        자궁근종과 관련해 궁금하고 걱정되는 고민들
                    </div>
                </div>
                <div class="tab_box">
                    <?php
                    if ($q_1 != '') {
                        echo '<div class="box_faqs">';
                        echo '<dl class="faqs_list">';

                        for ($i=1; $i<=$totalNum; $i++) {
                            if (${'q_'.$i} != '' && ${'a_'.$i} != '') {
                                ?>
                                <dt>
                                    <div class="list_head">Q.
                                        <span>
                                                <?=${'q_'.$i}?>
                                            </span>
                                    </div>
                                    <div class="list_body">A.
                                        <p>
                                            <?=${'a_'.$i}?>
                                        </p>
                                    </div>
                                </dt>
                                <?php
                            }
                        }
                    }
                    if ($q_1 != '') {
                        echo '</dl>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </section>
            <!-- 자주하는 질문-->
        </div>
        <!-- E -- 페이지 컨텐츠 -->

    </div>
</div>
<!-- e: 랩 코드 -->
<?php
// 풋터 코드
    include_once('../footer.php');
?>