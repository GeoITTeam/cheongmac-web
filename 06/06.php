<?php
include_once('../head.php');
include_once('../page_chk.php');

// 카테고리 추가
$para_val = $_GET['category'];
?>

<script>
    // 2023.08.11 추가
    document.addEventListener("DOMContentLoaded", function() {
        var currentURL = window.location.href;

        if (!currentURL.includes("?category=")) {
            window.location.href = currentURL + "?category=01";
        }
    });
</script>


<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/information.css"/>
<div class="wrap">
    <div id="contents">
        <?php
        include_once('../page_top.php');
        ?>
        <div class="gb_title">
            <h2>
                <span class="quotation_marks start">
                    비급여 항목 수가를 확인할
                </span>
                <span class="quotation_marks end">
                    <strong>카테고리</strong>를 클릭해주세요.
                </span>
            </h2>
        </div>
        <section class="on">
            <div class="w_wrap">
                <div class="category fade_in_up">
                    <div id="01" onclick="category_change(this)">행위료</div>
                    <div id="02" onclick="category_change(this)">치료재료대</div>
                    <div id="03" onclick="category_change(this)">약제비</div>
                    <div id="04" onclick="category_change(this)">제증명수수료</div>
                    <div id="05" onclick="category_change(this)">기타</div>
                </div>
                <?php
                if ( $para_val == '01' ) { // 1. 행위료
                    ?>
                    <div class="clinical_content fade_in_up">
                        <ul class="005_list" style="max-width: 1200px; margin: 0 auto;">
                            <li class="fade_in_up">
                                <h5 class="sub_tit02">상급병실료(차액)</h5>
                                <div class="list_table">
                                    <table>
                                        <colgroup>
                                            <col style="width:8%">
                                            <col style="width:8%">
                                            <col style="width:5%">
                                            <col style="width:13%">
                                            <col style="width:3%">
                                            <col style="width:5%">
                                            <col style="width:7%">
                                            <col style="width:7%">
                                            <col style="width:5%">
                                            <col style="width:4%">
                                            <col style="width:12%">
                                            <col style="width:8%">
                                        </colgroup>
                                        <tbody>
                                        <tr>
                                            <th rowspan="2">중분류</th>
                                            <th rowspan="2">소분류</th>
                                            <th colspan="2">항목</th>
                                            <th colspan="6">진료비용 등<br>(단위:원)</th>
                                            <th rowspan="2">특이사항</th>
                                            <th rowspan="2">최종변경일</th>
                                        </tr>
                                        <tr>
                                            <th>코드</th>
                                            <th>명칭</th>
                                            <th>구분</th>
                                            <th>비용</th>
                                            <th>최저비용</th>
                                            <th>최고비용</th>
                                            <th class="long">치료재료대<br>포함여부</th>
                                            <th class="long">약제비<br>포함여부</th>
                                        </tr>
                                        <tr> <!-- 1 -->
                                            <td>상급병실료차액</td>
                                            <td>상급병실료차액</td>
                                            <td>AB902</td>
                                            <td>1인실</td>
                                            <td></td>
                                            <td>200,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td></td>
                                            <td>2026.03.12</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </li>
                            <li class="fade_in_up">
                                <h5 class="sub_tit02">검사료</h5>
                                <div class="list_table">
                                    <table>
                                        <colgroup>
                                            <col style="width:8%">
                                            <col style="width:8%">
                                            <col style="width:5%">
                                            <col style="width:13%">
                                            <col style="width:3%">
                                            <col style="width:5%">
                                            <col style="width:7%">
                                            <col style="width:7%">
                                            <col style="width:5%">
                                            <col style="width:4%">
                                            <col style="width:12%">
                                            <col style="width:8%">
                                        </colgroup>
                                        <tbody>
                                        <tr>
                                            <th rowspan="2">중분류</th>
                                            <th rowspan="2">소분류</th>
                                            <th colspan="2">항목</th>
                                            <th colspan="6">진료비용 등<br>(단위:원)</th>
                                            <th rowspan="2">특이사항</th>
                                            <th rowspan="2">최종변경일</th>
                                        </tr>
                                        <tr>
                                            <th>코드</th>
                                            <th>명칭</th>
                                            <th>구분</th>
                                            <th>비용</th>
                                            <th>최저비용</th>
                                            <th>최고비용</th>
                                            <th class="long">치료재료대<br>포함여부</th>
                                            <th class="long">약제비<br>포함여부</th>
                                        </tr>
                                        <tr> <!-- 1 -->
                                            <td>검사료</td>
                                            <td>순환기기능검사</td>
                                            <td>EZ868</td>
                                            <td>동맥경화도검사(맥파전달속도측정)</td>
                                            <td></td>
                                            <td>70,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td></td>
                                            <td>2026.03.12</td>
                                        </tr>
                                        <tr> <!-- 2 -->
                                            <td>검사료</td>
                                            <td>심뇌혈관질환검사</td>
                                            <td>CZ251</td>
                                            <td>혈액점도검사-콘플레이트회전법</td>
                                            <td></td>
                                            <td>50,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td></td>
                                            <td>2026.05.14</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </li>
                            <li class="fade_in_up">
                                <h5 class="sub_tit02">초음파검사료</h5>
                                <div class="list_table">
                                    <table>
                                        <colgroup>
                                            <col style="width:8%">
                                            <col style="width:8%">
                                            <col style="width:5%">
                                            <col style="width:13%">
                                            <col style="width:3%">
                                            <col style="width:5%">
                                            <col style="width:7%">
                                            <col style="width:7%">
                                            <col style="width:5%">
                                            <col style="width:4%">
                                            <col style="width:12%">
                                            <col style="width:8%">
                                        </colgroup>
                                        <tbody>
                                        <tr>
                                            <th rowspan="2">중분류</th>
                                            <th rowspan="2">소분류</th>
                                            <th colspan="2">항목</th>
                                            <th colspan="6">진료비용 등<br>(단위:원)</th>
                                            <th rowspan="2">특이사항</th>
                                            <th rowspan="2">최종변경일</th>
                                        </tr>
                                        <tr>
                                            <th>코드</th>
                                            <th>명칭</th>
                                            <th>구분</th>
                                            <th>비용</th>
                                            <th>최저비용</th>
                                            <th>최고비용</th>
                                            <th class="long">치료재료대<br>포함여부</th>
                                            <th class="long">약제비<br>포함여부</th>
                                        </tr>
                                        <tr> <!-- 1 -->
                                            <td>초음파 검사료</td>
                                            <td>초음파 검사료</td>
                                            <td>EB489</td>
                                            <td>혈관-사지혈관 도플러초음파-하지정맥류 검사</td>
                                            <td></td>
                                            <td>70,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td>급여 인정기준 외 실시한 경우 비급여</td>
                                            <td>2024.08.21</td>
                                        </tr>
                                        <tr> <!-- 2 -->
                                            <td>초음파 검사료</td>
                                            <td>초음파 검사료</td>
                                            <td>EB487</td>
                                            <td>혈관-사지혈관 도플러초음파-하지-동맥</td>
                                            <td></td>
                                            <td>70,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td>급여 인정기준 외 실시한 경우 비급여</td>
                                            <td>2024.08.21</td>
                                        </tr>
                                        <tr> <!-- 3 -->
                                            <td>초음파 검사료</td>
                                            <td>초음파 검사료</td>
                                            <td>EB484</td>
                                            <td>혈관-사지혈관 도플러초음파-상지-동맥</td>
                                            <td></td>
                                            <td>70,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td>급여 인정기준 외 실시한 경우 비급여</td>
                                            <td>2024.08.21</td>
                                        </tr>
                                        <tr> <!-- 4 -->
                                            <td>초음파 검사료</td>
                                            <td>초음파 검사료</td>
                                            <td>EB485</td>
                                            <td>혈관-사지혈관 도플러초음파-상지-정맥</td>
                                            <td></td>
                                            <td>70,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td>급여 인정기준 외 실시한 경우 비급여</td>
                                            <td>2024.08.21</td>
                                        </tr>
                                        <tr> <!-- 5 -->
                                            <td>초음파 검사료</td>
                                            <td>초음파 검사료</td>
                                            <td>EB488</td>
                                            <td>혈관-사지혈관 도플러초음파-하지-정맥</td>
                                            <td></td>
                                            <td>70,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td>급여 인정기준 외 실시한 경우 비급여</td>
                                            <td>2024.08.21</td>
                                        </tr>
                                        <tr> <!-- 6 -->
                                            <td>초음파 검사료</td>
                                            <td>초음파 검사료</td>
                                            <td>EB454</td>
                                            <td>복부-남성생식기 초음파-음낭</td>
                                            <td></td>
                                            <td>70,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td>급여 인정기준 외 실시한 경우 비급여</td>
                                            <td>2024.05.03</td>
                                        </tr>
                                        <tr> <!-- 7 -->
                                            <td>초음파 검사료</td>
                                            <td>초음파 검사료</td>
                                            <td>EB455</td>
                                            <td>복부-여성생식기</td>
                                            <td></td>
                                            <td>70,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td>급여 인정기준 외 실시한 경우 비급여</td>
                                            <td>2026.03.12</td>
                                        </tr>
                                        <tr> <!-- 8 -->
                                            <td>초음파 검사료</td>
                                            <td>초음파 검사료</td>
                                            <td>EB432</td>
                                            <td>심장-경흉부 심초음파-일반</td>
                                            <td></td>
                                            <td>150,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td>급여 인정기준 외 실시한 경우 비급여</td>
                                            <td>2024.04.11</td>
                                        </tr>
                                        <tr> <!-- 9 -->
                                            <td>초음파 검사료</td>
                                            <td>초음파 검사료</td>
                                            <td>EB414</td>
                                            <td>갑상선‧부갑상선</td>
                                            <td></td>
                                            <td>50,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td>급여 인정기준 외 실시한 경우 비급여</td>
                                            <td>2021.12.20</td>
                                        </tr>
                                        <tr> <!-- 10 -->
                                            <td>초음파 검사료</td>
                                            <td>초음파 검사료</td>
                                            <td>EB421</td>
                                            <td>흉부-유방‧액와부</td>
                                            <td></td>
                                            <td>100,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td>급여 인정기준 외 실시한 경우 비급여</td>
                                            <td>2021.12.20</td>
                                        </tr>
                                        <tr> <!-- 11 -->
                                            <td>초음파 검사료</td>
                                            <td>초음파 검사료</td>
                                            <td>EB441</td>
                                            <td>복부-간‧담낭‧담도‧비장‧췌장</td>
                                            <td></td>
                                            <td>100,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td>급여 인정기준 외 실시한 경우 비급여</td>
                                            <td>2026.03.12</td>
                                        </tr>
                                        <tr> <!-- 12 -->
                                            <td>초음파 검사료</td>
                                            <td>초음파 검사료</td>
                                            <td>EB482</td>
                                            <td>혈관도플러-경동맥</td>
                                            <td></td>
                                            <td>70,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td>급여 인정기준 외 실시한 경우 비급여</td>
                                            <td>2026.03.12</td>
                                        </tr>
                                        <tr> <!-- 13 -->
                                            <td>초음파 검사료</td>
                                            <td>초음파 검사료</td>
                                            <td>EB561</td>
                                            <td>유도초음파(Ⅰ)</td>
                                            <td></td>
                                            <td>50,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td>급여 인정기준 외 실시한 경우 비급여</td>
                                            <td>2026.03.12</td>
                                        </tr>
                                        <tr> <!-- 14 -->
                                            <td>초음파 검사료</td>
                                            <td>초음파 검사료</td>
                                            <td>EB401</td>
                                            <td>단순초음파(Ⅰ)</td>
                                            <td></td>
                                            <td>30,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td>급여 인정기준 외 실시한 경우 비급여</td>
                                            <td>2026.03.12</td>
                                        </tr>
                                        <tr> <!-- 15 -->
                                            <td>초음파 검사료</td>
                                            <td>초음파 검사료</td>
                                            <td>EB402</td>
                                            <td>단순초음파(Ⅱ)</td>
                                            <td></td>
                                            <td>200,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td>급여 인정기준 외 실시한 경우 비급여</td>
                                            <td>2026.04.17</td>
                                        </tr>
                                        <tr> <!-- 16 -->
                                            <td>초음파 검사료</td>
                                            <td>초음파 검사료</td>
                                            <td>EZ994</td>
                                            <td>혈관 내 초음파</td>
                                            <td></td>
                                            <td>300,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td></td>
                                            <td>2025.10.13</td>
                                        </tr>
                                        <tr> <!-- 17 -->
                                            <td>초음파 검사료</td>
                                            <td>초음파 검사료</td>
                                            <td>EZ985</td>
                                            <td>수술 중 초음파</td>
                                            <td></td>
                                            <td></td>
                                            <td>300,000</td>
                                            <td>4,000,000</td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td></td>
                                            <td>2026.03.12</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </li>
                            <li class="fade_in_up">
                                <h5 class="sub_tit02">처치 및 수술료 등</h5>
                                <div class="list_table">
                                    <table>
                                        <colgroup>
                                            <col style="width:8%">
                                            <col style="width:8%">
                                            <col style="width:5%">
                                            <col style="width:13%">
                                            <col style="width:3%">
                                            <col style="width:5%">
                                            <col style="width:7%">
                                            <col style="width:7%">
                                            <col style="width:5%">
                                            <col style="width:4%">
                                            <col style="width:12%">
                                            <col style="width:8%">
                                        </colgroup>
                                        <tbody>
                                        <tr>
                                            <th rowspan="2">중분류</th>
                                            <th rowspan="2">소분류</th>
                                            <th colspan="2">항목</th>
                                            <th colspan="6">진료비용 등<br>(단위:원)</th>
                                            <th rowspan="2">특이사항</th>
                                            <th rowspan="2">최종변경일</th>
                                        </tr>
                                        <tr>
                                            <th>코드</th>
                                            <th>명칭</th>
                                            <th>구분</th>
                                            <th>비용</th>
                                            <th>최저비용</th>
                                            <th>최고비용</th>
                                            <th class="long">치료재료대<br>포함여부</th>
                                            <th class="long">약제비<br>포함여부</th>
                                        </tr>
                                        <tr> <!-- 1 -->
                                            <td>처치 및 수술료 등</td>
                                            <td>순환기</td>
                                            <td>OZ304</td>
                                            <td>레이저정맥폐쇄술[유도료 포함]</td>
                                            <td></td>
                                            <td></td>
                                            <td>2,000,000</td>
                                            <td>7,000,000</td>
                                            <td>O</td>
                                            <td>O</td>
                                            <td></td>
                                            <td>2025.11.01</td>
                                        </tr>
                                        <tr> <!-- 2 -->
                                            <td>처치 및 수술료 등</td>
                                            <td>순환기</td>
                                            <td>OZ308</td>
                                            <td>경피적 기계화학 정맥폐색술</td>
                                            <td></td>
                                            <td></td>
                                            <td>2,000,000</td>
                                            <td>9,000,000</td>
                                            <td>O</td>
                                            <td>O</td>
                                            <td></td>
                                            <td>2023.06.29</td>
                                        </tr>
                                        <tr> <!-- 3 -->
                                            <td>처치 및 수술료 등</td>
                                            <td>순환기</td>
                                            <td>OZ305</td>
                                            <td>초음파 유도하 혈관 경화요법</td>
                                            <td></td>
                                            <td>250,000</td>
                                            <td></td>
                                            <td></td>
                                            <td>O</td>
                                            <td>O</td>
                                            <td></td>
                                            <td>2023.05.08</td>
                                        </tr>
                                        <tr> <!-- 4 -->
                                            <td>처치 및 수술료 등</td>
                                            <td>순환기</td>
                                            <td>OZ303</td>
                                            <td>시아노아크릴레이트를 이용한 복재정맥 폐쇄술</td>
                                            <td></td>
                                            <td></td>
                                            <td>3,000,000</td>
                                            <td>7,200,000</td>
                                            <td>X</td>
                                            <td>X</td>
                                            <td></td>
                                            <td>2026.03.30</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <?php
                }
                ?>
                <?php
                if ( $para_val == '02' ) { // 2. 치료재료대
                    ?>
                    <div class="clinical_content fade_in_up">
                        <ul class="005_list" style="max-width: 1200px; margin: 0 auto;">
                            <li class="fade_in_up">
                                <h5 class="sub_tit02">혈관 내 영상 카테타</h5>
                                <div class="list_table">
                                    <table>
                                        <colgroup>
                                            <col style="width:17%">
                                            <col style="width:*">
                                            <col style="width:23%">
                                            <col style="width:6%">
                                            <col style="width:8%">
                                            <col style="width:9%">
                                            <col style="width:9%">
                                            <col style="width:11%">
                                            <col style="width:8%">
                                        </colgroup>
                                        <tbody>
                                        <tr>
                                            <th rowspan="2">중분류</th>
                                            <th colspan="2">항목</th>
                                            <th colspan="4">진료비용 등<br>(단위:원)</th>
                                            <th rowspan="2">특이사항</th>
                                            <th rowspan="2">최종변경일</th>
                                        </tr>
                                        <tr>
                                            <th>코드</th>
                                            <th>명칭</th>
                                            <th>구분</th>
                                            <th>비용</th>
                                            <th>최저비용</th>
                                            <th>최고비용</th>
                                        </tr>
                                        <tr>
                                            <td>혈관 내 영상 카테타</td>
                                            <td>BJ4504BM</td>
                                            <td>OPTICROSS 18 PERIPHERAL IMAGING CATHETER</td>
                                            <td></td>
                                            <td>1,500,000</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>2026.03.05</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </li>

                            <!--
                            <li class="fade_in_up">
                                <h5 class="sub_tit02">불투명, 투명멸균드레싱 재료</h5>
                                <div class="list_table">
                                    <table>
                                        <colgroup>
                                            <col style="width:17%">
                                            <col style="width:*">
                                            <col style="width:23%">
                                            <col style="width:6%">
                                            <col style="width:8%">
                                            <col style="width:9%">
                                            <col style="width:9%">
                                            <col style="width:11%">
                                            <col style="width:8%">
                                        </colgroup>
                                        <tbody>
                                        <tr>
                                            <th rowspan="2">중분류</th>
                                            <th colspan="2">항목</th>
                                            <th colspan="4">진료비용 등<br>(단위:원)</th>
                                            <th rowspan="2">특이사항</th>
                                            <th rowspan="2">최종변경일</th>
                                        </tr>
                                        <tr>
                                            <th>코드</th>
                                            <th>명칭</th>
                                            <th>구분</th>
                                            <th>비용</th>
                                            <th>최저비용</th>
                                            <th>최고비용</th>
                                        </tr>
                                        <tr>
                                            <td>불투명, 투명멸균드레싱 재료</td>
                                            <td>BM5105HF</td>
                                            <td>에버레이드픽싱롤</td>
                                            <td></td>
                                            <td>5,500</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>2018.04.03</td>
                                        </tr>
                                        <tr>
                                            <td>불투명,투명멸균드레싱 재료</td>
                                            <td>BM5114HF</td>
                                            <td>에이덤롤 반창고(10*10)</td>
                                            <td></td>
                                            <td>880</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>2018.04.03</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </li>
                            -->
                            <li class="fade_in_up">
                                <h5 class="sub_tit02">의약품주입여과기</h5>
                                <div class="list_table">
                                    <table>
                                        <colgroup>
                                            <col style="width:17%">
                                            <col style="width:*">
                                            <col style="width:23%">
                                            <col style="width:6%">
                                            <col style="width:8%">
                                            <col style="width:9%">
                                            <col style="width:9%">
                                            <col style="width:11%">
                                            <col style="width:8%">
                                        </colgroup>
                                        <tbody>
                                        <tr>
                                            <th rowspan="2">중분류</th>
                                            <th colspan="2">항목</th>
                                            <th colspan="4">진료비용 등<br>(단위:원)</th>
                                            <th rowspan="2">특이사항</th>
                                            <th rowspan="2">최종변경일</th>
                                        </tr>
                                        <tr>
                                            <th>코드</th>
                                            <th>명칭</th>
                                            <th>구분</th>
                                            <th>비용</th>
                                            <th>최저비용</th>
                                            <th>최고비용</th>
                                        </tr>
                                        <tr>
                                            <td>의약품주입여과기</td>
                                            <td>M1102243</td>
                                            <td>MICRO FILTER NEEDLE WITH SYRINGE</td>
                                            <td></td>
                                            <td>1,500</td>
                                            <td></td>
                                            <td></td>
                                            <td>급여 인증 기준 외 실시한 경우 비급여</td>
                                            <td>2020.07.01</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </li>
                            <li class="fade_in_up">
                                <h5 class="sub_tit02">피부보호제</h5>
                                <div class="list_table">
                                    <table>
                                        <colgroup>
                                            <col style="width:17%">
                                            <col style="width:*">
                                            <col style="width:23%">
                                            <col style="width:6%">
                                            <col style="width:8%">
                                            <col style="width:9%">
                                            <col style="width:9%">
                                            <col style="width:11%">
                                            <col style="width:8%">
                                        </colgroup>
                                        <tbody>
                                        <tr>
                                            <th rowspan="2">중분류</th>
                                            <th colspan="2">항목</th>
                                            <th colspan="4">진료비용 등<br>(단위:원)</th>
                                            <th rowspan="2">특이사항</th>
                                            <th rowspan="2">최종변경일</th>
                                        </tr>
                                        <tr>
                                            <th>코드</th>
                                            <th>명칭</th>
                                            <th>구분</th>
                                            <th>비용</th>
                                            <th>최저비용</th>
                                            <th>최고비용</th>
                                        </tr>
                                        <tr>
                                            <td>피부보호제</td>
                                            <td>BM5000TH</td>
                                            <td>F-EGF HEALER</td>
                                            <td></td>
                                            <td>200,000</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>2025.09.20</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </li>
                            <li class="fade_in_up">
                                <h5 class="sub_tit02">압박고정용(탄력반창고)</h5>
                                <div class="list_table">
                                    <table>
                                        <colgroup>
                                            <col style="width:17%">
                                            <col style="width:*">
                                            <col style="width:23%">
                                            <col style="width:6%">
                                            <col style="width:8%">
                                            <col style="width:9%">
                                            <col style="width:9%">
                                            <col style="width:11%">
                                            <col style="width:8%">
                                        </colgroup>
                                        <tbody>
                                        <tr>
                                            <th rowspan="2">중분류</th>
                                            <th colspan="2">항목</th>
                                            <th colspan="4">진료비용 등<br>(단위:원)</th>
                                            <th rowspan="2">특이사항</th>
                                            <th rowspan="2">최종변경일</th>
                                        </tr>
                                        <tr>
                                            <th>코드</th>
                                            <th>명칭</th>
                                            <th>구분</th>
                                            <th>비용</th>
                                            <th>최저비용</th>
                                            <th>최고비용</th>
                                        </tr>
                                        <tr>
                                            <td>압박고정용(탄력반창고)</td>
                                            <td>BK7000CM</td>
                                            <td>SANESCO Ⅰ</td>
                                            <td></td>
                                            <td>15,000</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>2019.12.01</td>
                                        </tr>
                                        </tbody>
                                    </table>

                                </div>
                            </li>
                            <li class="fade_in_up">
                                <h5 class="sub_tit02">자착성(탄력)붕대</h5>
                                <div class="list_table">
                                    <table>
                                        <colgroup>
                                            <col style="width:17%">
                                            <col style="width:*">
                                            <col style="width:23%">
                                            <col style="width:6%">
                                            <col style="width:8%">
                                            <col style="width:9%">
                                            <col style="width:9%">
                                            <col style="width:11%">
                                            <col style="width:8%">
                                        </colgroup>
                                        <tbody>
                                        <tr>
                                            <th rowspan="2">중분류</th>
                                            <th colspan="2">항목</th>
                                            <th colspan="4">진료비용 등<br>(단위:원)</th>
                                            <th rowspan="2">특이사항</th>
                                            <th rowspan="2">최종변경일</th>
                                        </tr>
                                        <tr>
                                            <th>코드</th>
                                            <th>명칭</th>
                                            <th>구분</th>
                                            <th>비용</th>
                                            <th>최저비용</th>
                                            <th>최고비용</th>
                                        </tr>
                                        <tr>
                                            <td>자착성(탄력)붕대</td>
                                            <td>BK7100SJ</td>
                                            <td>SAFE CO-BAND</td>
                                            <td></td>
                                            <td>70,000</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>2025.09.01</td>
                                        </tr>
                                        <tr>
                                            <td>자착성(탄력)붕대</td>
                                            <td>BK7137JP</td>
                                            <td>NMB SUPPORT</td>
                                            <td></td>
                                            <td>80,000</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>2025.10.13</td>
                                        </tr>
                                        <tr>
                                            <td>자착성(탄력)붕대</td>
                                            <td>BK7101IK</td>
                                            <td>CEB IDEAL COHESIVE</td>
                                            <td></td>
                                            <td>20,000</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>2026.03.30</td>
                                        </tr>
                                        </tbody>
                                    </table>

                                </div>
                            </li>
                            <li class="fade_in_up">
                                <h5 class="sub_tit02">배액관고정용판</h5>
                                <div class="list_table">
                                    <table>
                                        <colgroup>
                                            <col style="width:17%">
                                            <col style="width:*">
                                            <col style="width:23%">
                                            <col style="width:6%">
                                            <col style="width:8%">
                                            <col style="width:9%">
                                            <col style="width:9%">
                                            <col style="width:11%">
                                            <col style="width:8%">
                                        </colgroup>
                                        <tbody>
                                        <tr>
                                            <th rowspan="2">중분류</th>
                                            <th colspan="2">항목</th>
                                            <th colspan="4">진료비용 등<br>(단위:원)</th>
                                            <th rowspan="2">특이사항</th>
                                            <th rowspan="2">최종변경일</th>
                                        </tr>
                                        <tr>
                                            <th>코드</th>
                                            <th>명칭</th>
                                            <th>구분</th>
                                            <th>비용</th>
                                            <th>최저비용</th>
                                            <th>최고비용</th>
                                        </tr>
                                        <tr>
                                            <td>배액관고정용판</td>
                                            <td>BK7117JP</td>
                                            <td>PENKO SUPPORT</td>
                                            <td></td>
                                            <td>30,000</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>2021.07.01</td>
                                        </tr>
                                        <!--
                                        <tr>
                                            <td>배액관고정용판</td>
                                            <td>BK7104JP</td>
                                            <td>PENKO HAFT HEAT</td>
                                            <td></td>
                                            <td>80,000</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>2021.03.25</td>
                                        </tr>
                                        -->
                                        </tbody>
                                    </table>
                                </div>
                            </li>
                            <li class="fade_in_up">
                                <h5 class="sub_tit02">드레싱고정류</h5>
                                <div class="list_table">
                                    <table>
                                        <colgroup>
                                            <col style="width:17%">
                                            <col style="width:*">
                                            <col style="width:23%">
                                            <col style="width:6%">
                                            <col style="width:8%">
                                            <col style="width:9%">
                                            <col style="width:9%">
                                            <col style="width:11%">
                                            <col style="width:8%">
                                        </colgroup>
                                        <tbody>
                                        <tr>
                                            <th rowspan="2">중분류</th>
                                            <th colspan="2">항목</th>
                                            <th colspan="4">진료비용 등<br>(단위:원)</th>
                                            <th rowspan="2">특이사항</th>
                                            <th rowspan="2">최종변경일</th>
                                        </tr>
                                        <tr>
                                            <th>코드</th>
                                            <th>명칭</th>
                                            <th>구분</th>
                                            <th>비용</th>
                                            <th>최저비용</th>
                                            <th>최고비용</th>
                                        </tr>
                                        <tr>
                                            <td>드레싱고정류</td>
                                            <td>BM5112CD</td>
                                            <td>FLEXIFIX</td>
                                            <td></td>
                                            <td>200</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>2024.05.28</td>
                                        </tr>
                                        <tr>
                                            <td>드레싱고정류</td>
                                            <td>BM5103SS</td>
                                            <td>에스에스원픽스</td>
                                            <td></td>
                                            <td>15,000</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>2025.11.24</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </li>
                            <li class="fade_in_up">
                                <h5 class="sub_tit02">시아노아크릴레이트를 이용한 복재정맥 폐색술용</h5>
                                <div class="list_table">
                                    <table>
                                        <colgroup>
                                            <col style="width:17%">
                                            <col style="width:*">
                                            <col style="width:23%">
                                            <col style="width:6%">
                                            <col style="width:8%">
                                            <col style="width:9%">
                                            <col style="width:9%">
                                            <col style="width:11%">
                                            <col style="width:8%">
                                        </colgroup>
                                        <tbody>
                                        <tr>
                                            <th rowspan="2">중분류</th>
                                            <th colspan="2">항목</th>
                                            <th colspan="4">진료비용 등<br>(단위:원)</th>
                                            <th rowspan="2">특이사항</th>
                                            <th rowspan="2">최종변경일</th>
                                        </tr>
                                        <tr>
                                            <th>코드</th>
                                            <th>명칭</th>
                                            <th>구분</th>
                                            <th>비용</th>
                                            <th>최저비용</th>
                                            <th>최고비용</th>
                                        </tr>
                                        <tr>
                                            <td>시아노아크릴레이트를 이용한 복재정맥 폐색술용</td>
                                            <td>BJ4320AN</td>
                                            <td>NUVENA</td>
                                            <td></td>
                                            <td>800,000</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>2026.03.30</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <?php
                }
                ?>
                <?php
                if ( $para_val == '03' ) { // 3. 약제비
                    ?>
                    <div class="clinical_content fade_in_up">
                        <ul class="005_list" style="max-width: 1200px; margin: 0 auto;">
                            <li class="fade_in_up">
                                <h5 class="sub_tit02">약제</h5>
                                <div class="list_table">
                                    <table>
                                        <colgroup>
                                            <col style="width:15%">
                                            <col style="width:60%">
                                            <col style="width:15%">
                                            <col style="width:20%">
                                            <col style="width:20%">
                                        </colgroup>
                                        <tbody>
                                        <tr>
                                            <th colspan="2">항목</th>
                                            <th rowspan="1">진료비용 등<br>(단위:원)</th>
                                            <th rowspan="2">특이사항</th>
                                            <th rowspan="2">최종변경일</th>
                                        </tr>
                                        <tr>
                                            <th>코드</th>
                                            <th>명칭</th>
                                            <th>비용</th>
                                        </tr>
                                        <tr> <!-- 1 -->
                                            <td>669906881</td>
                                            <td>멀티트레이스주</td>
                                            <td>20,000</td>
                                            <td></td>
                                            <td>2018.04.03</td>
                                        </tr>
                                        <tr> <!-- 2 -->
                                            <td>645100110</td>
                                            <td>뉴트리헥스주</td>
                                            <td>50,000</td>
                                            <td></td>
                                            <td>2018.04.03</td>
                                        </tr>
                                        <tr> <!-- 3 -->
                                            <td>641601460</td>
                                            <td>베아제정</td>
                                            <td>180</td>
                                            <td></td>
                                            <td>2019.01.01</td>
                                        </tr>
                                        <tr> <!-- 4 -->
                                            <td>652001030</td>
                                            <td>둘코락스에스장용정5mg</td>
                                            <td>245</td>
                                            <td></td>
                                            <td>2019.06.01</td>
                                        </tr>
                                        <tr> <!-- 5 -->
                                            <td>670601061</td>
                                            <td>영양주사1</td>
                                            <td>70,000</td>
                                            <td></td>
                                            <td>2023.09.06</td>
                                        </tr>
                                        <tr> <!-- 6 -->
                                            <td>670400511</td>
                                            <td>영양주사2</td>
                                            <td>50,000</td>
                                            <td></td>
                                            <td>2023.09.06</td>
                                        </tr>
                                        <tr> <!-- 7 -->
                                            <td>650902021</td>
                                            <td>카비파라세타몰주</td>
                                            <td>50,000</td>
                                            <td></td>
                                            <td>2023.09.06</td>
                                        </tr>
                                        <tr> <!-- 8 -->
                                            <td>670607021</td>
                                            <td>영양주사3</td>
                                            <td>50,000</td>
                                            <td></td>
                                            <td>2023.09.06</td>
                                        </tr>
                                        <tr> <!-- 9 -->
                                            <td>670607081</td>
                                            <td>영양주사4</td>
                                            <td>70,000</td>
                                            <td></td>
                                            <td>2023.09.06</td>
                                        </tr>
                                        <tr> <!-- 10 -->
                                            <td>645104341</td>
                                            <td>영양주사5</td>
                                            <td>90,000</td>
                                            <td></td>
                                            <td>2024.07.24</td>
                                        </tr>
                                        <tr> <!-- 11 -->
                                            <td>684700010</td>
                                            <td>메르스몬주사</td>
                                            <td>50,000</td>
                                            <td></td>
                                            <td>2023.09.06</td>
                                        </tr>
                                        <tr> <!-- 12 -->
                                            <td>681100291</td>
                                            <td>지씨셀레늄주</td>
                                            <td>30,000</td>
                                            <td></td>
                                            <td>2025.05.29</td>
                                        </tr>
                                        <tr> <!-- 13 -->
                                            <td>645306651</td>
                                            <td>덱스토민프리믹스주</td>
                                            <td>50,000</td>
                                            <td></td>
                                            <td>2025.10.17</td>
                                        </tr>
                                        <tr> <!-- 14 -->
                                            <td>641604661</td>
                                            <td>이지에프새살연고</td>
                                            <td>25,000</td>
                                            <td></td>
                                            <td>2026.01.09</td>
                                        </tr>
                                        <tr> <!-- 15 -->
                                            <td>684900021</td>
                                            <td>파이브로베인주</td>
                                            <td>300,000</td>
                                            <td></td>
                                            <td>2026.03.12</td>
                                        </tr>
                                        <tr> <!-- 16 -->
                                            <td>654802580</td>
                                            <td>헤모펜스헤모스태틱</td>
                                            <td>600,000</td>
                                            <td></td>
                                            <td>2026.04.17</td>
                                        </tr>
                                        <!--
                                        <tr>
                                            <td>674800031</td>
                                            <td>셀레나제100μg프로주사</td>
                                            <td>30,000</td>
                                            <td></td>
                                            <td>2023.12.04</td>
                                        </tr>
                                        -->
                                        </tbody>
                                    </table>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <?php
                }
                ?>
                <?php
                if ( $para_val == '04' ) { // 4. 제증명수수료
                    ?>
                    <div class="clinical_content fade_in_up">
                        <ul class="005_list" style="max-width: 1200px; margin: 0 auto;">
                            <li class="fade_in_up">
                                <h5 class="sub_tit02">제증명 수수료</h5>
                                <div class="list_table">
                                    <table>
                                        <colgroup>
                                            <col style="width:15%">
                                            <col style="width:60%">
                                            <col style="width:15%">
                                            <col style="width:15%">
                                            <col style="width:20%">
                                            <col style="width:20%">
                                        </colgroup>
                                        <tbody>
                                        <tr>
                                            <th colspan="2">진료비용항목</th>
                                            <th colspan="2">항목별 가격정보 등<br>(단위:원)</th>
                                            <th rowspan="2">특이사항</th>
                                            <th rowspan="2">최종변경일</th>
                                        </tr>
                                        <tr>
                                            <th>코드</th>
                                            <th>명칭</th>
                                            <th>구분</th>
                                            <th>비용</th>
                                        </tr>
                                        <tr>
                                            <td>PDZ010001</td>
                                            <td>일반진단서</td>
                                            <td></td>
                                            <td>20,000</td>
                                            <td></td>
                                            <td>2019.07.01</td>
                                        </tr>
                                        <tr>
                                            <td>PDZ010002</td>
                                            <td>근로능력평가용진단서</td>
                                            <td></td>
                                            <td>10,000</td>
                                            <td></td>
                                            <td>2018.04.03</td>
                                        </tr>
                                        <tr>
                                            <td>PDZ080000</td>
                                            <td>병무용 진단서</td>
                                            <td></td>
                                            <td>20,000</td>
                                            <td></td>
                                            <td>2021.06.01</td>
                                        </tr>
                                        <tr>
                                            <td>PDZ090007</td>
                                            <td>진료확인서</td>
                                            <td></td>
                                            <td>3,000</td>
                                            <td></td>
                                            <td>2018.04.03</td>
                                        </tr>
                                        <tr>
                                            <td>PDZ090002</td>
                                            <td>입퇴원확인서</td>
                                            <td></td>
                                            <td>3,000</td>
                                            <td></td>
                                            <td>2018.04.03</td>
                                        </tr>
                                        <tr>
                                            <td>PDZ020002-1</td>
                                            <td>수술확인서(세부내용기재)</td>
                                            <td></td>
                                            <td>10,000</td>
                                            <td></td>
                                            <td>2026.03.12</td>
                                        </tr>
                                        <tr>
                                            <td>PDZ160000</td>
                                            <td>제증명서 사본</td>
                                            <td></td>
                                            <td>1,000</td>
                                            <td></td>
                                            <td>2018.04.03</td>
                                        </tr>
                                        <tr>
                                            <td>PDZ120000</td>
                                            <td>소견서(보험회사제출용 등)</td>
                                            <td></td>
                                            <td>20,000</td>
                                            <td></td>
                                            <td>2026.03.12</td>
                                        </tr>
                                        <tr>
                                            <td>PDE010001</td>
                                            <td>영문진단서</td>
                                            <td></td>
                                            <td>20,000</td>
                                            <td></td>
                                            <td>2018.04.03</td>
                                        </tr>
                                        <tr>
                                            <td>PDZ110101</td>
                                            <td>진료기록사본(1-5매/장당)</td>
                                            <td></td>
                                            <td>1,000</td>
                                            <td></td>
                                            <td>2018.04.03</td>
                                        </tr>
                                        <tr>
                                            <td>PDZ110102</td>
                                            <td>진료기록사본(6매이상/장당)</td>
                                            <td></td>
                                            <td>100</td>
                                            <td></td>
                                            <td>2018.04.03</td>
                                        </tr>
                                        <tr>
                                            <td>PDZ110004</td>
                                            <td>진료기록영상(CD)</td>
                                            <td></td>
                                            <td>10,000</td>
                                            <td></td>
                                            <td>2019.06.01</td>
                                        </tr>
                                        <tr>
                                            <td>PDZ110005</td>
                                            <td>진료기록영상(DVD)</td>
                                            <td></td>
                                            <td>20,000</td>
                                            <td></td>
                                            <td>2023.05.01</td>
                                        </tr>
                                        <tr>
                                            <td>PDZ140001</td>
                                            <td>향후진료비추정서(천만원 미만)</td>
                                            <td></td>
                                            <td>50,000</td>
                                            <td></td>
                                            <td>2025.09.04</td>
                                        </tr>
                                        <tr>
                                            <td>PDZ140002</td>
                                            <td>향후진료비추정서(천만원 이상)</td>
                                            <td></td>
                                            <td>100,000</td>
                                            <td></td>
                                            <td>2025.09.04</td>
                                        </tr>
                                        </tbody>
                                    </table>

                                </div>
                            </li>

                        </ul>
                    </div>
                    <?php
                }
                ?>
                <?php
                if ( $para_val == '05' ) { // 5. 기타
                    ?>
                    <div class="clinical_content fade_in_up">
                        <ul class="005_list" style="max-width: 1200px; margin: 0 auto;">
                            <li class="fade_in_up">
                                <h5 class="sub_tit02">기타</h5>
                                <div class="list_table">
                                    <table>
                                        <colgroup>
                                            <col style="width:12%"> <!-- 분류 -->
                                            <col style="width:12%"> <!-- 코드 -->
                                            <col style="width:26%"> <!-- 명칭 -->
                                            <col style="width:13%"> <!-- 진료비용 -->
                                            <col style="width:24%"> <!-- 특이사항 -->
                                            <col style="width:13%"> <!-- 최종변경일 -->
                                        </colgroup>
                                        <tbody>
                                        <tr>
                                            <th rowspan="2">분류</th>
                                            <th colspan="2">항목</th>
                                            <th rowspan="2">진료비용 등<br>(단위:원)</th>
                                            <th rowspan="2">특이사항</th>
                                            <th rowspan="2">최종변경일</th>
                                        </tr>
                                        <tr>
                                            <th>코드</th>
                                            <th>명칭</th>
                                        </tr>
                                        <tr>
                                            <td>건강검진</td>
                                            <td>-</td>
                                            <td>청 검진</td>
                                            <td>650,000</td>
                                            <td>두부 제외 전신 혈관CT</td>
                                            <td>2022.05.10</td>
                                        </tr>
                                        <tr>
                                            <td>건강검진</td>
                                            <td>-</td>
                                            <td>맥 검진</td>
                                            <td>800,000</td>
                                            <td>두부 포함 전신 혈관CT</td>
                                            <td>2022.05.10</td>
                                        </tr>
                                        <tr>
                                            <td>건강검진</td>
                                            <td>-</td>
                                            <td>청맥검진</td>
                                            <td>1,200,000</td>
                                            <td>청검진 + 맥검진 + 초음파</td>
                                            <td>2022.05.10</td>
                                        </tr>
                                        <tr>
                                            <td>식  대</td>
                                            <td>-</td>
                                            <td>보호자식</td>
                                            <td>8,000</td>
                                            <td>-</td>
                                            <td>2026.03.12</td>
                                        </tr>
                                        <tr>
                                            <td>식  대</td>
                                            <td>-</td>
                                            <td>공 기 밥</td>
                                            <td>2,000</td>
                                            <td>-</td>
                                            <td>2026.05.01</td>
                                        </tr>
                                        </tbody>
                                    </table>

                                </div>
                            </li>
                        </ul>
                    </div>
                    <?php
                }
                ?>
            </div>
        </section>
    </div>
</div>
<script>
    window.onload = function () {
        const now_url = new URLSearchParams(location.search);
        const pra_value = now_url.get('category');

        if ( pra_value ) {
            document.getElementById(pra_value).className += 'on';
        }
    }

    function category_change(e) {
        var select_category = document.getElementById(e.getAttribute('id')).getAttribute('id');

        const now_pra = new URLSearchParams(location.search);
        now_pra.set('category', String(select_category));
        const new_pra = now_pra.toString();
        window.open(location.pathname + '?' + new_pra, '_self');
    }
</script>
<?php
include_once('../footer.php');
?>
