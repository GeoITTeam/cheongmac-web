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
                        하지정맥류 수술을 꼭 해야 하나요?
                        ';
    $q_2 =
        '
                       하지정맥류 치료 기간은 어떻게 되나요?
                        ';
    $q_3 =
        '
                        치료 후 재발할 수도 있나요?
                        ';
    $q_4 =
        '
                        하지정맥류 수술은 아프지 않은가요?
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
                        ‘하지정맥류는 재발을 잘한다…’라고 환자 및 보호자들이 오해를 많이 하고 있는 부분이 있습니다.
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
                         하지정맥류 진단은 육안적으로, 증상만으로 진단을 받으면 안되고, 반드시 전문가의 진료 와 정확한 초음파 검사를 통한 진단을 받아야 합니다.  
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
                    <li>
                        <button type="button" class="current" data-tab="tab_cont01">
                            <span>자가진단</span>
                        </button>
                    </li>
                    <li><button type="button" class="" data-tab="tab_cont02" ><span>하지정맥류란?</span></button></li>
                    <li><button type="button" class="" data-tab="tab_cont06"><span>진단 및 치료</span></button></li>
                    <li><button type="button" class="" data-tab="tab_cont10"><span>Q&A</span></button></li>
                </ul>
            </div>
        </div>
        <!-- e -- 페이지 앵커 -->
        <!-- S -- 페이지 컨텐츠 -->
        <div id="root_03_02" class="inner_contents">
            <!-- 자가진단 -->
            <section id="tab_cont01" class="tab_content on">
                <div class="tab_title">
                    <div class="tit_eng">Varicose vein Type</div>
                    <div class="tit_kor">하지정맥류 자가진단</div>
                </div>
                <div class="tab_ment">
                    <div class="ment_box">
                        아래 테스트를 눌러 손쉽게 증상을 확인해보세요!
                    </div>
                </div>
                <div class="tab_bg">
                    <div class="bg_mobile" onclick="diagnosis_modal_open('varicose')">
                        <div class="mob_img"></div>
                        <div class="blob"></div>
                    </div>
                    <div class="bg_cont">
                        <div class="cont_txt">* 좌측 하지정맥류 테스트를 눌러보세요!</div>
                        <div class="cont_img"></div>
                    </div>
                </div>
                <div class="tab_asta">
                    <span class="w600">* 위 휴대폰을 누르면</span> 진단 테스트를 하실 수 있습니다.
                </div>
            </section>
            <!-- 자가진단 -->
            <!-- 하지정맥류란? -->
            <section id="tab_cont02" class="tab_content">
                <div class="tab_title">
                    <div class="tit_eng">Varicose vein</div>
                    <div class="tit_kor">하지정맥류란?</div>
                </div>
                <div class="tab_ment">
                    <div class="ment_box">
                        다리 피부의 정맥이<br>
                        확장되고 꼬불꼬불 비틀리면서 늘어나는 질환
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
                    <div class="tit_eng">Cause & Process</div>
                    <div class="tit_kor">원인 및 진행</div>
                </div>
                <div class="tab_ment">
                    <div class="ment_box">
                        직립보행을 하는 사람에게 필연적인 질환 <br>
                        다양한 원인에 의해 발생하나, 적당한 운동으로 예방 가능
                    </div>
                </div>
                <div class="tab_box">
                    <div class="box_magnifier">
                        <div class="mag_word active">오래앉아있기</div>
                        <div class="mag_word">생활습관</div>
                        <div class="mag_word">가족력</div>
                        <div class="mag_word">비만</div>
                        <div class="mag_word">타이트한 옷</div>
                        <div class="mag_word">30세 이상</div>
                        <div class="mag_word">여성 호르몬, 임신</div>
                    </div>
                    <div class="box_ment">
                        * 상단 키워드를 <b>눌러보시면</b> 설명을 보실 수 있습니다.
                    </div>
                    <div class="box_process">
                        <div class="pro_type one">다리붓기<br>피로감</div>
                        <div class="pro_line one"></div>
                        <div class="pro_type two">자기전<br>무거운다리</div>
                        <div class="pro_line two"></div>
                        <div class="pro_type three">피부 감<br>가려움</div>
                        <div class="pro_line three"></div>
                        <div class="pro_type four">피부색<br>변화</div>
                        <div class="pro_line four"></div>
                        <div class="pro_type five">정맥 궤양</div>
                        <div class="pro_line five"></div>
                        <div class="pro_type six">지방 진피<br>소양증</div>
                        <div class="pro_line six"></div>
                        <div class="pro_type seven">혈전정맥염</div>
                    </div>
                </div>
            </section>
            <section id="tab_cont04" class="tab_content">
                <div class="tab_title">
                    <div class="tit_eng">Varicose vein Type</div>
                    <div class="tit_kor">하지정맥류 종류</div>
                </div>
                <div class="tab_ment">
                    <div class="ment_box">
                        단순 다리만의 질환이 아닌,<br>
                        우리 몸 전체와 연결되는 혈관 질환
                    </div>
                </div>
                <div class="tab_box">
                    <div class="box_card">
                        <div class="card_title">모세혈관확장증</div>
                        <div class="card_img"></div>
                        <div class="card_list">
                            거미줄 모양으로 직경 1~2mm의 가느다란 빨간색 실핏줄이
                            나타남
                        </div>
                    </div>
                    <div class="box_card">
                        <div class="card_title">망상정맥</div>
                        <div class="card_img"></div>
                        <div class="card_list">
                            직경 2~3mm 정도의 푸른색 핏줄로, 정상 정맥과 달리
                            구불구불한 모양을 보임
                        </div>
                        <div class="card_more_list">
                            <br>
                            모세혈관 확장증보다 직경이 1mm가량 넓은 편
                        </div>
                        <div class="card_more_button">더 보기</div>
                    </div>
                    <div class="box_card">
                        <div class="card_title">정맥류</div>
                        <div class="card_img"></div>
                        <div class="card_list">
                            혈관이 직경3mm 이상으로 늘어나 확연히 튀어나와 보이고
                            쑤심,가려움 또는 <span class="detail_mag">압통<span class="detail_dot"></span></span> 유발 가능성이 높음
                        </div>
                        <div class="card_more_list">
                            <br>
                            눈에 보이지 않더라도 초음파 검사시 혈액 역류가 진행 중일
                            경우, 잠복성 하지정맥류 가능성이 높음
                            <br>
                            <br>
                            발병시 증상이 점점 심해지므로 빠른 치료가 시급
                        </div>
                        <div class="card_more_button">더 보기</div>

                    </div>
                </div>
            </section>
            <section id="tab_cont05" class="tab_content">
                <div class="tab_title">
                    <div class="tit_eng">Damaged</div>
                    <div class="tit_kor">판막이 손상되면?</div>
                </div>
                <div class="tab_ment">
                    <div class="ment_box">
                        다리 정맥 곳곳에 분포된 <span class="detail_mag">판막<span class="detail_dot"></span></span>이 망가지면 피가 정상적으로<br>
                        가야 할 방향으로 흐르지 않고 아래로 역류하거나 정체되는 질환
                    </div>
                </div>
                <div class="tab_box">
                    <div class="box_img"></div>
                </div>
            </section>
            <!-- 하지정맥류란? -->
            <!-- 진단 및 치료 -->
            <section id="tab_cont06" class="tab_content">
                <div class="tab_title">
                    <div class="tit_eng">Varicose vein</div>
                    <div class="tit_kor">하지정맥류 진단방법</div>
                </div>
                <div class="tab_ment">
                    <div class="ment_box">
                        초음파 검진을 통해 세밀하고 정확하게 환자의 상태를 파악하여 진단
                    </div>
                </div>
                <div class="tab_box">
                    <div class="box_img"></div>
                </div>
            </section>
            <section id="tab_cont07" class="tab_content">
                <div class="tab_title">
                    <div class="tit_eng">Surgery Method</div>
                    <div class="tit_kor">보존적 치료란?</div>
                </div>
                <div class="tab_ment">
                    <div class="ment_box">
                        하지정맥류 증상이 경미할 때 이를 완화시키고<br>
                        진행 속도를 늦추기 위한 보조 수단
                    </div>
                </div>
                <div class="tab_box">"
                    <div class="box_modal" onclick="medical_modal_open('popup_03_02_1');"></div>
                    <div class="box_modal" onclick="medical_modal_open('popup_03_02_2');"></div>
                </div>
            </section>
            <section id="tab_cont08" class="tab_content">
                <div class="tab_title">
                    <div class="tit_eng">Surgery Method</div>
                    <div class="tit_kor">비수술 치료</div>
                </div>
                <div class="tab_ment">
                    <div class="ment_box">
                        ‘도플러 초음파 검사’와 ‘혈관조영검사’ 이중 영상으로 치료하는<br>
                        청맥병원의 차별화된 하지정맥류 비수술 치료
                    </div>
                </div>
                <div class="tab_box">
                    <div class="box_modal" onclick="medical_modal_open('popup_03_02_3');"></div>
                    <div class="box_modal" onclick="medical_modal_open('popup_03_02_4');"></div>
                </div>
            </section>
            <section id="tab_cont09" class="tab_content">
                <div class="tab_title">
                    <div class="tit_eng">Surgery Method</div>
                    <div class="tit_kor">정맥발거술이란?</div>
                </div>
                <div class="tab_ment">
                    <div class="ment_box">
                         <span class="detail_mag">대복재정맥<span class="detail_dot"></span></span> 전체를 제거하여 정맥의 흐름을 막아내는 <br>
                        하지정맥류 수술 중 가장 전통적인 방법
                    </div>
                </div>
                <div class="tab_box">
                    <div class="box_modal" onclick="medical_modal_open('popup_03_02_5');"></div>
                    <div class="box_modal" onclick="medical_modal_open('popup_03_02_6');"></div>
                </div>
            </section>
            <!-- 진단 및 치료 -->
            <!-- 자주하는 질문 -->
            <section id="tab_cont10" class="tab_content">
                <div class="tab_title">
                    <div class="tit_eng">Q&A</div>
                    <div class="tit_kor">자주하는 질문</div>
                </div>
                <div class="tab_ment">
                    <div class="ment_box">
                        하지정맥류와 관련해 궁금하고 걱정되는 고민들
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
            <!--자주하는 질문-->
        </div>
        <!-- E -- 페이지 컨텐츠 -->

    </div>
</div>
<!-- e: 랩 코드 -->
<?php
// 풋터 코드
    include_once('../footer.php');
?>

