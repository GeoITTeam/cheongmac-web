<?php
// 기본 코드
include_once('../head.php');
include_once('../modal_alert.php');
include_once('../module_start.php');

// 추가 코드
include_once('module_member.php');
include_once('module_pass.php');
?>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/member.css"/>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/pass.css"/>
<div class="wrap">
    <div id="contents_10_05" class="cnt_wrap">
        <div id="pass_search_page" class="w_wrap">
            <div class="content">
                <div class="section_title_sub">
                    <h2 class="title">비밀번호 찾기</h2>
                </div>
                <form name="pass_form" method="post" action="<?=$_SERVER['PHP_SELF']?>">
                    <div class="member_wrap">
                        <div class="member_cnt">
                            <div class="find_id_box">
                                <ul class="bor_tab">
                                    <li class="">
                                        <a href="<?= URL_MENU_10 ?>/04.php">아이디 찾기</a>
                                    </li>
                                    <li class="active">
                                        <a id="findPwTab"><span class="btn_searchCheck"></span>비밀번호 찾기</a>
                                    </li>
                                </ul>
                                <div class="idBox">
                                    <fieldset>
                                        <div class="input_sum">
                                            <label for="id" class="confirm_label">아이디</label>
                                            <input type="text" id="pass_search_id" name="user_id"
                                                   class="input_txt"/>
                                        </div>
                                        <div class="input_sum">
                                            <label for="name" class="confirm_label">이름</label>
                                            <input type="text" id="pass_search_name" name="user_name"
                                                   class="input_txt"/>
                                        </div>
                                        <div class="input_sum" id="hp_check">
                                            <label class="confirm_label" for="hp0">휴대폰 번호</label>
                                            <span class="select_style m_r">
                                            <label for="ex_select">선택</label>
                                            <select id="hp0" name="hphone1"
                                                    title="휴대폰 번호 첫번째 자리 선택" class="num_sel">
                                                <option value="">선택</option>
                                                <option value="010">010</option>
                                                <option value="011">011</option>
                                                <option value="016">016</option>
                                                <option value="017">017</option>
                                                <option value="018">018</option>
                                                <option value="019">019</option>
                                            </select>
                                        </span>
                                            <label class="blind" for="hp1">휴대폰 번호 두번째 자리 입력</label>
                                            <input type="text" id="hp1" name="hphone2"
                                                   class="input_txt_w1" maxlength="4"/>
                                            <span class="dv"> - </span>
                                            <label class="blind" for="hp2">휴대폰 번호 세번째 자리 입력</label>
                                            <input type="text" id="hp2" name="hphone3"
                                                   class="input_txt_w1"maxlength="4"/>
                                        </div>
                                    </fieldset>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="btn_center">
                        <button id="passSearch" class="btn_normal1 yg_color">확인</button>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {

        // 1. 버튼 제약조건 체크 확인
        $('#passSearch').on("click", function () {
            let inputID = $('#pass_search_id');
            let inputName = $('#pass_search_name');
            let checkTel = $('#hp0').val() +"-"+ $('#hp1').val()+"-"+$('#hp2').val();
            alt_title.innerText="본인인증";
            alt_check.onclick = function() {
                alt_modal.style.display = "none";
            };

            reg = /^01([0|1|6|7|8|9]?)-?([0-9]{3,4})-?([0-9]{4})$/;

            // 에러체크
            if(!inputID.val()){
                alt_msg[1].innerHTML = "아이디를 입력해주세요!";
                alt_modal.style.display = 'block';
                return false;
            }
            if(!inputName.val()){
                alt_msg[1].innerHTML = "이름을 입력해주세요!";
                alt_modal.style.display = 'block';
                return false;
            }
            if(!reg.test(checkTel)){
                alt_msg[1].innerHTML = "휴대폰 번호는 '01X-XXX-XXXX' 또는 '01X-XXXX-XXXX' 으로 구성해야합니다.";
                alt_modal.style.display = 'block';
                return false;
            }

            // 에러 없으면 다음 단계 진행
            if (inputID.val() != "" && checkTel != "") {

                passSearch(inputID.val(), inputName.val(), checkTel);

            }
            return false;
        });

    });
</script>