<?php
// 기본 코드
include_once('../head.php');
include_once('../modal_alert.php');
include_once('../module_start.php');
include_once('../module_protect.php');

// 인증 모달
include_once('modal_pass.php');

// 의존 코드
include_once('module_member.php');
include_once('module_pass.php');

// url 저장
$save_url = $_SERVER['HTTP_REFERER'];

?>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/member.css"/>
<div class="wrap">
    <div id="contents_10_06" class="cnt_wrap">
        <?php
        $top_page_name = "마이페이지";
        $now_page_name = "마이페이지";
        include_once('../page_top.php');
        ?>
        <div class="w_wrap in_page">
            <div class="view_w">
                <ul class="snb">
                    <li class="on"><a href="<?=URL_MENU_10?>/06.php"><?=$MENU_NAME_10_6?></a></li>
                    <li><a href="" onclick="logout();">로그아웃</a></li>
                </ul>
            </div>
            <div class="view_m">
                <ul class="snb">
                    <li class="on"><a href="<?=URL_MENU_10?>/06.php"><?=$MENU_NAME_10_6?></a></li>
                    <li><a href="<?=URL_MENU_10?>/07.php"><?=$MENU_NAME_10_7?></a></li>
                </ul>
            </div>
            <div class="content_box">
                <form id="edit_form" class="edit_form" name="edit_form" method="post" action="">
                    <fieldset class="box type1">
                        <h1 class="box_title">비밀번호 확인</h1>
                        <div class="box_wrap">
                            <div id="wrap_pw" class="box_line col">
                                <label for="private_pw">
                                    현재 비밀번호
                                </label>
                                <input type="password" id="private_pw" class="check_input"
                                       name="private_pw" maxlength="20"/>
                                <p class="txt_line"></p>
                            </div>
                            <div id="wrap_pw1" class="box_line col">
                                <label for="private_pw1">
                                    새 비밀번호
                                </label>
                                <input type="password" id="private_pw1" class="check_input"
                                       name="private_pw1" maxlength="20"/>
                                <p class="txt_line">4자 이상 12자 이내의 소문자영문/숫자 조합</p>
                            </div>
                            <div id="wrap_pw2" class="box_line col">
                                <label for="private_pw2">
                                    새 비밀번호 확인
                                </label>
                                <input type="password" id="private_pw2" class="check_input"
                                       name="private_pw2" maxlength="20"/>
                                <p class="txt_line"></p>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset class="box type2">
                        <h1 class="box_title">개인 정보 확인</h1>
                        <div class="box_wrap">
                            <div id="wrap_id" class="box_line col">
                                <label for="id">
                                    아이디
                                </label>
                                <span id="private_id" class="read_only"><?=$_SESSION['ss_id']?></span>
                            </div>
                            <div id="wrap_name" class="box_line col">
                                <label for="name">
                                    이름
                                </label>
                                <span id="private_name" class="read_only" >
                                    <?=$_SESSION['user_name']?>
                                </span>
                            </div>
                            <div id="wrap_hp" class="box_line col">
                                <label for="private_hp">
                                    휴대폰번호
                                </label>
                                <div id="private_hp" class="line_wrap read_only">
                                    <span id="private_hp1"></span>
                                    <span class="bar">-</span>
                                    <span id="private_hp2"></span>
                                    <span class="bar">-</span>
                                    <span id="private_hp3"></span>
                                </div>
                            </div>
                            <div id="wrap_email" class="box_line overwrap">
                                <label for="private_email">
                                    이메일
                                </label>
                                <div id="private_email" class="line_wrap">
                                    <input type="text" id="private_email_id" class="check_input"
                                           name="private_email_id" value=""/>
                                    <span class="dot">@</span>
                                    <input type="text" id="private_email_address" class="check_input"
                                           name="private_email_address" value=""/>
                                    <select id="private_email_select" name="private_email_select"
                                            onchange="document.getElementById('private_email_address').value = this.value;">
                                        <option value="">직접입력</option>
                                        <option value="naver.com">naver.com</option>
                                        <option value="nate.com">nate.com</option>
                                        <option value="daum.net">daum.net</option>
                                        <option value="korea.com">korea.com</option>
                                        <option value="gmail.com">gmail.com</option>
                                        <option value="freechal.com">freechal.com</option>
                                        <option value="unitel.co.kr">unitel.co.kr</option>
                                        <option value="kornet.net">kornet.net</option>
                                    </select>
                                    <p class="txt_line custom"></p>
                                </div>
                            </div>
                    </fieldset>
                    <fieldset class="box type3">
                        <h1 class="box_title">수신 동의</h1>
                        <div class="box_wrap col">
                            <div id="wrap_email_check" class="box_line">
                                <label for="">이메일 수신 여부</label>
                                <div class="line_wrap">
                                    <label class="switch">
                                        <input type="checkbox" id="private_email_check"
                                               class="check_checkbox" name="private_email_check"/>
                                        <span class="slider round"></span>
                                    </label>
                                    <span id="private_email_check_val" class="switch_value">수신안함</span>
                                </div>
                                <p class="txt_line"></p>
                            </div>
                            <div id="wrap_sms_check" class="box_line">
                                <label for="">SMS 수신 여부</label>
                                <div class="line_wrap">
                                    <label class="switch">
                                        <input type="checkbox" id="private_sms_check"
                                               class="check_checkbox" name="private_sms_check"/>
                                        <span class="slider round"></span>
                                    </label>
                                    <span id="private_sms_check_val" class="switch_value">수신안함</span>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <div class="member_delete">
                        <a class="click_bold" href="<?=URL_MENU_10?>/07.php">
                            <?=$MENU_NAME_10_7?>를 하시려면  클릭해주세요.
                        </a>
                    </div>
                    <div class="box_button">
                        <a class="btn_prevate_save" onclick="">저장하기</a>
                        <a class="btn_auth_save" href="/10/01_01.php?mode=update">보안수정</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {

        // 페이지 셋팅값
        alt_title.innerText="회원수정 창";

        // 데이터 가져오기
        memberSelect();

        // 줄처리 기능
        let maskWidth = window.document.body.clientWidth;
        let checkMobile = false;
        if(maskWidth <= 1140){
            checkMobile = true;
        }
        if(checkMobile){
            $('#private_email_id').siblings('p').html('' +
                '이메일은 본인확인 및 개인정보 수정 시 사용됩니다.<br>정확한 이메일을 입력해주세요.');
            $('#wrap_email_check').children('p').html('' +
                '수신 시 본인확인, 의학정보 및 개인정보 수정 시 사용됩니다');
        }else{
            $('#private_email_id').siblings('p').html('' +
                '이메일은 본인확인 및 개인정보 수정 시 사용됩니다. 정확한 이메일을 입력해주세요.');
            $('#wrap_email_check').children('p').html('' +
                '이메일 수신 여부는 본인확인, 의학정보 및 개인정보 수정 시 사용됩니다.');
        }

        // 텍스트 클린 기능 확인
        $('#private_pw').addClass('clean_box');
        $('#private_pw1').addClass('clean_box');
        $('#private_pw2').addClass('clean_box');
        if(!$('#private_email_id').val){
            $('#private_email_address').addClass('clean_box');
        }
        if(!$('#private_email_address').val){
            $('#private_email_address').addClass('clean_box');
        }

        // 1.버튼 클릭 전 에러 체크
        $('.btn_prevate_save').on('click',function(){

            let errorCheck = $('.txt_line');
            let functionPlay = true;

            for(let i = 0; i < errorCheck.length; i++){
                if(errorCheck.eq(i).hasClass('error')){
                    alt_msg[1].innerHTML = "잘못 입력된 부분이 발견되었습니다. 확인 후 다시 부탁드립니다.";

                    alt_modal.style.display = 'block';
                    alt_check.onclick = function() {
                        alt_modal.style.display = 'none';
                    };
                    alt_close.onclick = function() {
                       alt_modal.style.display = 'none';
                    };
                    functionPlay = false;

                    return false;
                }
            }
            if(functionPlay){

                let valueEmail = $('#private_email_id').val() + '@' + $('#private_email_address').val();
                let checkSms = $('#private_sms_check').is(":checked");
                let checkEmail = $('#private_email_check').is(":checked");

                if($('#private_pw1').val()) {
                    $.ajax({
                        url: "/ajax/ajax_chk.php",
                        type: "POST",
                        data: {
                            content_passwd: $('#private_pw').val()
                        },
                        success: function (data) {

                            let currentPassword  = data;

                            $.ajax({
                                url: "/ajax/ajax_chk.php",
                                type: "POST",
                                data: {
                                    content_passwd: $('#private_pw1').val()
                                },
                                success: function (data1) {

                                    let newPassword = data1;

                                    passCheckSave(valueEmail, checkSms, checkEmail, newPassword, currentPassword);

                                }, error: function (err) {
                                    console.log(err);
                                }
                            });

                        }, error: function (err) {
                            console.log(err);
                        }
                    });
                }else{
                    memberSave(valueEmail, checkSms, checkEmail);
                }
            }

        });

        // 2. 각 버튼 이러 정보 체크
        $('.check_input').on('keyup',function(){
            let checkId = $('.check_input');
            let errorCheck = false;

            // 비율에 따라 한줄에서 두줄 처리
            maskWidth = window.document.body.clientWidth;
            checkMobile = false;
            if(maskWidth <= 1140){
                checkMobile = true;
            }

            for(let i = 0; i < checkId.length; i++){
                let selectId = $('#' + checkId.eq(i).attr('id'));
                let regExp = "";
                switch(checkId.eq(i).attr('id')){
                    case 'private_pw':
                        selectId.removeClass('clean_box');
                        if(!selectId.val().length && !selectId.hasClass('error_box')){
                            selectId.addClass('clean_box');
                        }
                        break;

                    case 'private_pw1':
                        if(selectId.val().length > 0 &&
                            (selectId.val().length < 4 || selectId.val().length > 13)){
                            selectId.siblings('p').addClass('error');
                            selectId.siblings('p').text('4자 이상 12자 이내의 소문자영문/숫자 조합');
                            selectId.addClass('error_box');
                        }else{
                            selectId.siblings('p').removeClass('error');
                            selectId.removeClass('error_box');
                        }
                        selectId.removeClass('clean_box');
                        if(!selectId.val().length && !selectId.hasClass('error_box')){
                            selectId.addClass('clean_box');
                        }
                        break;

                    case 'private_pw2':
                        if($('#private_pw1').val() != $('#private_pw2').val()){
                            selectId.siblings('p').addClass('error');
                            selectId.addClass('error_box');
                            selectId.siblings('p').text('비밀번호가 일치하지 않습니다.');
                        }else{
                            selectId.siblings('p').removeClass('error');
                            selectId.removeClass('error_box');
                            selectId.siblings('p').text('');
                        }
                        selectId.removeClass('clean_box');
                        if(!selectId.val().length && !selectId.hasClass('error_box')){
                            if($('#private_pw1').val() != $('#private_pw2').val()){
                                selectId.removeClass('clean_box');
                            }else{
                                selectId.addClass('clean_box');
                            }
                        }
                        break;

                    case 'private_email_id':
                        regExp = /^[0-9a-zA-Z]([-_.]?[0-9a-zA-Z])/i;
                        if(selectId.val().length <= 0){
                            selectId.siblings('p').addClass('error');
                            selectId.addClass('error_box');
                            selectId.siblings('p').text('내용을 채워주세요.');
                            errorCheck = true;
                        }else if(selectId.val().match(regExp) == null){
                            selectId.siblings('p').addClass('error');
                            selectId.addClass('error_box');
                            selectId.siblings('p').text('특수문자를 들어갈 수 없습니다. 다시 입력해주세요.');
                            errorCheck = true;
                        }else{
                            selectId.siblings('p').removeClass('error');
                            selectId.removeClass('error_box');
                            if(checkMobile){
                                selectId.siblings('p').html('' +
                                    '이메일은 본인확인 및 개인정보 수정 시 사용됩니다.<br>정확한 이메일을 입력해주세요.');
                            }else{
                                selectId.siblings('p').html('' +
                                    '이메일은 본인확인 및 개인정보 수정 시 사용됩니다.정확한 이메일을 입력해주세요.');
                            }
                            errorCheck = false;
                        }
                        selectId.removeClass('clean_box');
                        if(!selectId.val().length && !selectId.hasClass('error_box')){
                            selectId.addClass('clean_box');
                        }
                        break;

                    case 'private_email_address':
                        regExp = /^[0-9a-zA-Z]([-_.]?[0-9a-zA-Z])*.[a-zA-Z]{2,3}$/i;
                        if(!errorCheck){
                            if(selectId.val().length <= 0){
                                selectId.siblings('p').addClass('error');
                                selectId.addClass('error_box');
                                selectId.siblings('p').text('내용을 채워주세요.');
                            }else if(selectId.val().match(regExp) == null){
                                selectId.siblings('p').addClass('error');
                                selectId.addClass('error_box');
                                selectId.siblings('p').text('이메일 형식에 맞지않습니다. 다시 입력해주세요.');
                            }else{
                                selectId.siblings('p').removeClass('error');
                                selectId.removeClass('error_box');
                                if(checkMobile){
                                    selectId.siblings('p').html('' +
                                        '이메일은 본인확인 및 개인정보 수정 시 사용됩니다.<br>정확한 이메일을 입력해주세요.');
                                }else{
                                    selectId.siblings('p').html('' +
                                        '이메일은 본인확인 및 개인정보 수정 시 사용됩니다.정확한 이메일을 입력해주세요.');
                                }
                                for(let j = 0; j < selectId.siblings('select').children('option').length; j++){
                                    if(selectId.siblings('select').children('option').eq(j).val() == selectId.val()){
                                        selectId.siblings('select').val(selectId.val());
                                        return false;
                                    }else{
                                        selectId.siblings('select').val('');
                                    }
                                }
                                selectId.removeClass('clean_box');
                                if(!selectId.val().length && !selectId.hasClass('error_box')){
                                    selectId.addClass('clean_box');
                                }
                            }
                        }
                        break;

                };
            }
        });

        // 3. 셀렉트 박스 감지 변화
        $('#private_email_select').on('change',function() {
            let checkId = $('.check_input');

            for (let i = 0; i < checkId.length; i++) {
                let selectId = $('#' + checkId.eq(i).attr('id'));
                switch (checkId.eq(i).attr('id')) {
                    case 'private_email_address':
                        selectId.siblings('select').val(selectId.val());
                        selectId.siblings('p').removeClass('error');
                        selectId.removeClass('error_box');
                        if (checkMobile) {
                            selectId.siblings('p').html('' +
                                '이메일은 본인확인 및 개인정보 수정 시 사용됩니다.<br>정확한 이메일을 입력해주세요.');
                        } else {
                            selectId.siblings('p').html('' +
                                '이메일은 본인확인 및 개인정보 수정 시 사용됩니다.정확한 이메일을 입력해주세요.');
                        }
                        selectId.removeClass('clean_box');
                        if (!selectId.val().length && !selectId.hasClass('error_box')) {
                            selectId.siblings('select').val('');
                            selectId.siblings('p').addClass('error');
                            selectId.addClass('error_box');
                            selectId.siblings('p').text('내용을 채워주세요.');
                        }
                        break;

                }
            }

        });

        // 4. 체크박스 감지 변화
        $('.check_checkbox').on('change',function(){
            let checkId = $('.check_checkbox');

            for(let i = 0; i < checkId.length; i++){
                let selectId = $('#' + checkId.eq(i).attr('id'));
                switch(checkId.eq(i).attr('id')){
                    case 'private_email_check':
                    case 'private_sms_check':
                        if(selectId.prop("checked")){
                            $('#' + checkId.eq(i).attr('id') + "_val").text("수신함");
                            $('#' + checkId.eq(i).attr('id') + "_val").addClass('on');
                        }else{
                            $('#' + checkId.eq(i).attr('id') + "_val").text("수신안함");
                            $('#' + checkId.eq(i).attr('id') + "_val").removeClass('on');
                        }
                        break;

                }
            }
        });
    });
</script>
<?php
include_once('../footer.php');
?>