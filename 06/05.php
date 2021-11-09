<?php
include_once('../head.php');
include_once('../page_chk.php');
?>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/information.css"/>
<div class="wrap">
    <div id="contents_06_05">
        <?php
        include_once('../page_top.php');
        ?>
        <section class="on">
            <div class="w_wrap">
                <div class="clinical_content">
                    <div class="sub0604_wrap fade_in_up">
                        <div class="box_wrap">
                            <h4 class="sub_tit02">의무기록 열람 및 사본 발급 절차</h4>
                            <p>의료법 시행규칙(제21조 제2항 제1조)에 따라 환자의 배우자, 직계 존속/배우자의 직계 존속이 환자에 관한 기록의 열람이나 그 사본의 발급을
                                요청할 경우에는 다음 같은 절차에 의하여 발급하게 됩니다. </p>
                        </div>
                        <div class="a_down">
                            <a href="<?=ST_DOWNLOAD_URL?>/agree.hwp" download>
                                진료기록 열람 및 사본발급 동의서 <img src="<?=ST_COMMON_URL?>/ic_root06_download.svg" width="24px" height="24px"/>
                            </a>
                            <a href="<?=ST_DOWNLOAD_URL?>/attorney.hwp" download>
                                진료기록 열람 및 사본발급 위임장 <img src="<?=ST_COMMON_URL?>/ic_root06_download.svg" width="24px" height="24px"/>
                            </a>
                        </div>
                        <div class="step_wrap">
                            <h4 class="sub_tit03">의무기록 열람 및 사본 발급절차</h4>
                            <ul>
                                <li>
                                    <div class="round">
                                        <div class="round_in">
                                            <em>01</em>
                                            <strong style="font-weight: bold;">진료과
                                                접수</strong>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="round">
                                        <div class="round_in">
                                            <em>02</em>
                                            <strong style="font-weight: bold;">의무기록 열람 및 복사신청서 작성</strong>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="round">
                                        <div class="round_in">
                                            <em>03</em>
                                            <strong style="font-weight: bold;">주치의 면담 및
                                                의사 서명</strong>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="round">
                                        <div class="round_in">
                                            <em>04</em>
                                            <strong style="font-weight: bold;">기록실
                                                사본발급 신청</strong>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="round">
                                        <div class="round_in">
                                            <em>05</em>
                                            <strong style="font-weight: bold;">원무과
                                                복사비 수납</strong>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="round">
                                        <div class="round_in">
                                            <em>06</em>
                                            <strong style="font-weight: bold;">사본
                                                수령</strong>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="sub0604_table">
                            <h4 class="sub_tit03">환자 본인 및 환자의 동의를 받는 경우 구비서류</h4>
                            <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                <thead>
                                <tr>
                                    <th width="20%">구분</th>
                                    <th>내용</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <th>환자본인</th>
                                    <td>본인 신분증</td>
                                </tr>
                                <tr>
                                    <th>배우자, 직계존속/비속 또는 배우자의 직계존속</th>
                                    <td class="wh_pr">1. 신청인 신분증
                                        2. 가족관계증명서 또는 주민등록등본
                                        3. 환자의 동의서(만14세 미만 제외)
                                        4. 환자의 신분증 사본(만17세 미만 제외)
                                    </td>
                                </tr>
                                <tr>
                                    <th>환자 지정 대리인</th>
                                    <td class="wh_pr">1. 신청인 신분증
                                        2. 위임장
                                        3, 환자의 동의서(만14세 미만은 환자의 법정 대리인 작성, 가족관계증명서 첨부)
                                        4. 환자의 신분증 사본(만17세 미만 제외)
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="sub0604_table">
                            <h4 class="sub_tit03">환자의 동의를 받을 수 없는 경우 추가 구비서류</h4>
                            <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                <thead>
                                <tr>
                                    <th width="20%">구분</th>
                                    <th>내용</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <th>환자가 사망한 경우</th>
                                    <td class="wh_pr">1. 신청인 신분증
                                        2. 친족관계를 확인할 수 있는 서류
                                        3. 사망사실을 확인할 수 있는 제적등본, 사망진단서 등
                                    </td>
                                </tr>
                                <tr>
                                    <th>환자가 의식불명 또는 중증의 질환/
                                        부상으로 자필서명을 할 수 없는 경우
                                    </th>
                                    <td class="wh_pr">1. 신청인 신분증
                                        2. 친족관계를 확인할 수 있는 서류
                                        3. 환자가 의식불명 또는 중증의 질환/부상으로 자필서명을 할 수 없음을 확인할 수 있는 진단서
                                    </td>
                                </tr>
                                <tr>
                                    <th>환자가 행방불명인 경우</th>
                                    <td class="wh_pr">1. 신청인 신분증
                                        2. 친족관계를 확인할 수 있는 서류
                                        3. 행방불명 사실을 확인할 수 있는 서류 (주민등록등본, 법원의 실종선고 결정문 등)
                                    </td>
                                </tr>
                                <tr>
                                    <th>환자가 의사무능력자인 경우</th>
                                    <td class="wh_pr">1. 신청인 신분증
                                        2. 친족관계를 확인할 수 있는 서류
                                        3. 법원의 금치산 선고 결정문 사본 또는 의사무능력자임을 증명할 수 있는 정신과 전문의 진단서
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
<?php
include_once('../footer.php');
?>