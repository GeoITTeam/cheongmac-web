<script>
    function memberDelete(seq, type = 1){

        dataURL = 'https://cheongmacbackend.azurewebsites.net/Members/rank';
        data = {
            "seq": seq,
            "userType": "withdrawal",
        };

        axios
            .put(dataURL, data,{
                headers: {
                    accept: 'application/json',
                },
            })
            .then((res) => {
                if(res.data){
                    switch(type){
                        // 회원탈퇴
                        case 1:
                            $('.box').addClass('no_display');
                            $('#edit_form').removeClass('top_180u');
                            $('#finish_delete').removeClass('no_display');
                            $('#btn_prevate_delete').addClass('no_display');
                            $('#btn_prevate_logout').removeClass('no_display');

                            // 로그아웃
                            logout();

                            break;
                    }
                }
            })
            .catch((err) => {
                console.log(err);
                alt_complate.style.display = 'none';
                alt_fail.style.display = 'block';
                alt_title.innerText="회원정보 탈퇴";
                switch(err.response.status){
                    default:
                        alt_msg[1].innerHTML = "마이페이지 정보를 발견할 수 없습니다.<br> 로그인 확인 부탁드립니다!";
                }

                alt_modal.style.display = 'block';

                alt_check.onclick = function() {
                    alt_modal.style.display = 'none';
                    location.href='/10/02.php';
                };
                alt_close.onclick = function() {
                    alt_modal.style.display = 'none';
                    location.href='/10/02.php';
                };
                return false;
            });
    }

    function memberSave(valueEmail, checkSms, checkEmail, newPassword = null){

        dataURL = 'https://cheongmacbackend.azurewebsites.net/Members';

        //SNS 아이디 유무 판별
        if (id.substring(0, 6) == 'kakao_' ||
            id.substring(0, 6) == 'naver_'
        ) {

            data = {
                "seq": seq,
                "userType": type,
                "newPassword": null,
                "email": valueEmail,
                "allowNotificationsSMS": checkSms,
                "allowNotificationsEmail": checkEmail
            };

        }else{
            data = {
                "seq": seq,
                "userType": type,
                "newPassword": newPassword,
                "email": valueEmail,
                "allowNotificationsSMS": checkSms,
                "allowNotificationsEmail": checkEmail
            };
        }

        axios
            .patch(dataURL, data,{
                headers: {
                    accept: 'application/json',
                }
            })
            .then((res) => {
                alt_complate.style.display = 'block';
                alt_fail.style.display = 'none';
                alt_check.style.display = 'none';
                alt_confirm.style.display = 'block';
                alt_title.innerText="회원수정";
                alt_msg[0].classList.add('type_line1');
                alt_msg[0].innerHTML = "" +
                    "<span class=\"alert_font\">회원수정이" +
                    "   <span class=\"alert_font_color\">&nbsp; 완료되었습니다!</span>" +
                    "</span>" +
                    "";

                alt_modal.style.display = 'block';

                alt_ok.onclick = function() {
                    alt_modal.style.display = 'none';

                    //초기화
                    alt_msg[0].classList.remove('type_line1');
                    alt_complate.style.display = 'none';
                    alt_fail.style.display = 'block';
                    alt_check.style.display = 'block';
                    alt_confirm.style.display = 'none';
                };
                alt_cancel.onclick = function() {
                    alt_modal.style.display = 'none';

                    //초기화
                    alt_msg[0].classList.remove('type_line1');
                    alt_complate.style.display = 'none';
                    alt_fail.style.display = 'block';
                    alt_check.style.display = 'block';
                    alt_confirm.style.display = 'none';
                };

                return true;

            })
            .catch((err) => {
                console.log(err);
                alt_complate.style.display = 'none';
                alt_fail.style.display = 'block';
                alt_title.innerText="회원정보 저장";
                switch(err.response.status){
                    default:
                        alt_msg[1].innerHTML = "로그인 정보를 발견할 수 없습니다.<br> 로그인 확인 부탁드립니다!";
                }

                alt_modal.style.display = 'block';

                alt_check.onclick = function() {
                    alt_modal.style.display = 'none';
                    location.href='/10/02.php';
                };
                alt_close.onclick = function() {
                    alt_modal.style.display = 'none';
                    location.href='/10/02.php';
                };
                return false;
            });

        return false;
    }

    function memberSelect(){

        dataURL = 'https://cheongmacbackend.azurewebsites.net/Members/seq/' + seq;

        if(seq){
            axios
                .get(dataURL, {
                    headers: {
                        accept: 'application/json',
                    }
                })
                .then((res) => {
                    let dataActive = res.data;

                    // SNS 아이디 유무 판변
                    if (id.substring(0, 6) == 'kakao_' ||
                        id.substring(0, 6) == 'naver_'
                    ) {
                        $('.content_box').addClass('sns');
                    } else {
                        $('.content_box').removeClass('sns');
                    }

                    // 성별 부르기
                    let sexValue = dataActive.sex;
                    if(sexValue == 1){
                        $('#private_sex').text('남');
                    }else{
                        $('#private_sex').text('여');
                    }

                    // 휴대폰 부르기
                    let hpArray = dataActive.hp.split('-');
                    if(hpArray.length){
                        $('#private_hp1').text(hpArray[0]);
                        $('#private_hp2').text(hpArray[1]);
                        $('#private_hp3').text(hpArray[2]);
                    }

                    // 이메일 부르기
                    let emailArray = dataActive.email.split('@');
                    if(emailArray.length){
                        $('#private_email_id').val(emailArray[0]);
                        $('#private_email_address').val(emailArray[1]);
                        $('#private_email_select').val(emailArray[1]);
                    }

                    // 이메일 체크 부르기
                    if(dataActive.allowNotificationsEmail){
                        $('#private_email_check').prop("checked",true);
                        $('#private_email_check_val').text("수신함");
                        $('#private_email_check_val').addClass("on");
                    }else{
                        $('#private_email_check').prop("checked",false);
                        $('#private_email_check_val').text("수신안함");
                        $('#private_email_check_val').removeClass("on");
                    }
                    // SMS 체크 부르기
                    if(dataActive.allowNotificationsSMS){
                        $('#private_sms_check').prop("checked",true);
                        $('#private_sms_check_val').text("수신함");
                        $('#private_sms_check_val').addClass("on");
                    }else{
                        $('#private_sms_check').prop("checked",false);
                        $('#private_sms_check_val').text("수신안함");
                        $('#private_sms_check_val').removeClass("on");
                    }
                })
                .catch((err) => {
                    console.log(err);
                    alt_complate.style.display = 'none';
                    alt_fail.style.display = 'block';
                    alt_title.innerText="회원정보 최신로딩";
                    switch(err.response.status){
                        default:
                            alt_msg[1].innerHTML = "로그인 정보를 발견할 수 없습니다.<br>처음으로 돌아갑니다.";
                    }

                    alt_modal.style.display = 'block';

                    alt_check.onclick = function() {
                        alt_modal.style.display = 'none';
                        location.href='/auto_logout.php';

                    };
                    alt_close.onclick = function() {
                        alt_modal.style.display = 'none';
                        location.href='/auto_logout.php';
                    };
                });
        }else{
            alt_title.innerText="회원정보 최신로딩";
            alt_msg[1].innerHTML = "로그인 정보를 발견할 수 없습니다.<br>다시 한번 로그인 해주세요.";

            alt_modal.style.display = 'block';

            alt_check.onclick = function() {
                alt_modal.style.display = 'none';
                location.href='/10/02.php';
            };
            alt_close.onclick = function() {
                alt_modal.style.display = 'none';
                location.href='/10/02.php';
            };
        }

    }

    function signUp(mb_id, mb_userType, mb_passwd, mb_name, mb_gender, mb_phone, mb_email, birthday,
                    allowNotificationsSMS, allowNotificationsEmail){
        dataURL = 'https://cheongmacbackend.azurewebsites.net/Members/signUp';
        data = {
            id: mb_id,
            userType: mb_userType,
            password: mb_passwd,
            name: mb_name,
            sex: mb_gender,
            hp: mb_phone,
            email: mb_email,
            birthday: birthday,
            allowNotificationsSMS: allowNotificationsSMS,
            allowNotificationsEmail: allowNotificationsEmail,
        };

        // 결과
        axios
            .post(dataURL, data,{
                headers: {
                    accept: 'application/json',
                }
            })
            .then(() => {
                document.location.href = '/10/01_04.php';
            })
            .catch((err) => {
                console.log(err);
                alt_complate.style.display = 'none';
                alt_fail.style.display = 'block';
                alt_title.innerText="회원가입 실패";
                switch(err.response.status){
                    default:
                        alt_msg[1].innerHTML = "가입서버에 문제가 있습니다.<br>다시 한번 확인해 주세요.";
                }

                alt_modal.style.display = 'block';

                alt_check.onclick = function() {
                   alt_modal.style.display = 'none';
                };
                alt_close.onclick = function() {
                    alt_modal.style.display = 'none';
                };
            });
    }

    <!-- s: /10/02.php -->
    function saveId() {

        let myform = document.login_form;
        let saveIdText = document.getElementById('id').value;
        let btn_check = document.getElementById('btn_check');

        alt_complate.style.display = 'block';
        alt_fail.style.display = 'none';
        alt_title.innerText = "로그인창";

        if (btn_check.className === "btn_check" && saveIdText != ""
        ) {
            btn_check.setAttribute("class", "btn_check_c");
            setCookie('saveId', saveIdText, 30);

        } else if (saveIdText == "") {
            alt_complate.style.display = 'none';
            alt_fail.style.display = 'block';
            alt_msg[1].innerHTML = "아이디를 입력해주세요!";
            alt_modal.style.display = 'block';
            myform.user_id.focus();
        } else {
            btn_check.setAttribute("class", "btn_check");
            setCookie('saveId', 'off', 1);
        }

        return false;

    }

    function goLogin(frm){
        alt_complate.style.display = 'block';
        alt_fail.style.display = 'none';
        alt_title.innerText="로그인창";

        if(frm.user_id.value == ""){
            alt_complate.style.display = 'none';
            alt_fail.style.display = 'block';
            alt_msg[1].innerHTML = "아이디를 입력하세요.";
            alt_modal.style.display = 'block';
            frm.user_id.focus();
            return false;
        }

        if(frm.user_pass.value == ""){
            alt_complate.style.display = 'none';
            alt_fail.style.display = 'block';
            alt_msg[1].innerHTML = "비밀번호를 입력하세요.";
            alt_modal.style.display = 'block';
            frm.user_pass.focus();
            return false;
        }
    }
    <!-- e: /10/02.php -->
    <!-- s: /10/06.php -->
    function logout(){
        $.ajax({
            url: "/ajax/ajax_logout.php",
            type: "POST",
            success: function (data) {
                alt_title.innerText = "로그아웃 성공";
                alt_msg[1].innerHTML = "로그아웃 하였습니다.<br>즐거운 하루 되시길 바랍니다!";
                alt_modal.style.display = 'block';


                alt_check.onclick = function () {
                    alt_modal.style.display = 'none';
                };
                alt_close.onclick = function () {
                    alt_modal.style.display = 'none';
                };

            }, error: function (err) {
                console.log(err);
                alt_title.innerText = "로그아웃 실패";
                switch (err.response.status) {
                    default:
                        alt_msg[1].innerHTML = "인증 서버에 문제가 발생하였습니다.<br>다시 한번 확인해 주세요.";
                }

                alt_modal.style.display = 'block';

                alt_check.onclick = function () {
                    alt_modal.style.display = 'none';
                    location.href = "/index.php";
                };
                alt_close.onclick = function () {
                    alt_modal.style.display = 'none';
                    location.href = "/index.php";
                };
            }
        });
    }
    <!-- e: /10/06.php -->
    <!-- s: /10/01_01.php -->
    function allCheck(obj) {
        let frm = document.frm;
        if (obj.checked == true) {
            frm.check2.checked = true;
            frm.check3.checked = true;
            frm.check4.checked = true;
            frm.check5.checked = true;
        } else {
            frm.check2.checked = false;
            frm.check3.checked = false;
            frm.check4.checked = false;
            frm.check5.checked = false;
        }
    }
    function checkMember() {
        let frm = document.frm;

        alt_title.innerText="약관동의";

        if (frm.check5.checked == false) {
            alt_msg[1].innerHTML = "만 14세이상이 아닐 경우 가입이 제한됩니다!";
            alt_modal.style.display = 'block';
            frm.check5.focus();
            return false;
        }

        if (frm.check2.checked == false) {
            alt_msg[1].innerHTML = "개인정보의 수집 및 이용목적,보유 및 이용기간 약관에 동의해 주십시오. ";
            alt_modal.style.display = 'block';
            frm.check2.focus();
            return false;
        }

        if (frm.check3.checked == false) {
            alt_msg[1].innerHTML = "개인정보 제3자 제공관련 약관에 동의해 주십시오. ";
            alt_modal.style.display = 'block';
            frm.check3.focus();
            return false;
        }

        if (frm.check4.checked == false) {
            alt_msg[1].innerHTML = "개인정보취급 위탁관련 약관에 동의해 주십시오. ";
            alt_modal.style.display = 'block';
            frm.check4.focus();
            return false;
        }

        if (frm.check5.checked == true && frm.check2.checked == true
            && frm.check3.checked == true && frm.check4.checked == true) {
            frm.submit();
        }
    }
    <!-- e: /10/01_01.php -->
    <!-- s: /10/01_02.php -->
    function goInsert(){
        let frm = document.join_form;
        frm.submit();
    }
    <!-- e: /10/01_02.php -->
    <!-- s: /10/01_03.php -->
    function idse() {

        let frm = document.join_form;

        if(document.getElementById('chkID_id').value != ''){
            frm.user_id.value = document.getElementById('chkID_id').value;
        }

        let len = frm.user_id.value.length;
        str = "abcdefghijklmnopqrstuvwxyz0123456789-";
        bbb = frm.user_id.value.charAt(0);
        let check = true;

        alt_title.innerText="정보입력";

        if (frm.user_id.value == "") {
            alt_msg[1].innerHTML = "아이디를 입력해 주세요";
            alt_modal.style.display = 'block';
            frm.user_id.focus();
            check = false;
        }else if (frm.user_id.value.length < 4 || frm.user_id.value.length > 13) {
            alt_msg[1].innerHTML = "아이디는 4자리 이상 12자리 이하로 입력해주세요!";
            alt_modal.style.display = 'block';
            frm.user_id.focus();
            check = false;
        }else if (bbb == "-" || bbb == "_") {
            alt_msg[1].innerHTML = "맨 앞에 -, _ 는 올 수 없습니다.";
            alt_modal.style.display = 'block';
            frm.user_id.focus();
            check = false;
        }else{
            for (i = 0; i < len; i++) {
                aaa = frm.user_id.value.charAt(i);
                if (str.indexOf(aaa) == -1) {
                    alt_msg[1].innerHTML = "아이디는 영문 소문자, 숫자, -로 3~12자까지 가능합니다.";
                    alt_modal.style.display = 'block';
                    frm.user_id.focus();
                    check = false;
                }
            }
        }

        if(check){

            // 아이디 중복 체크
            let result = '';
            let user_id = frm.user_id.value;

            // chkID_id value 존재시 값처리
            let chkID_id = document.getElementById('id').value

            if(chkID_id != ""){
                // 체크 아이디가 없을 경우
                frm.user_id.value = chkID_id;
                user_id = chkID_id;

                idCheck(user_id);

                // 모달 ON
                let modal = document.getElementById('chkID_modal');
                let span = document.getElementById("chkID_close");

                modal.style.display = 'block';

                span.onclick = function() {
                    modal.style.display = "none";
                };

                window.onclick = function(event) {
                    if (event.target == modal) {
                        modal.style.display = "none";
                    }
                };

                return false;

            }
            else{
                alt_msg[1].innerHTML = "아이디가 비어 있는 것을 확인했습니다. 다시 입력 부탁드립니다.";
                alt_modal.style.display = 'block';
                frm.user_id.focus();
            }
        }
    }

    function sendit() {
        let myform = document.join_form;
        let check = true;

        alt_title.innerText="정보입력";

        if(myform.user_id.value == ""){
            alt_msg[1].innerHTML = "아이디를 입력해주세요";
            alt_modal.style.display = 'block';
            myform.user_id.focus();
            check = false;
        }else if(myform.user_id.value.length < 4 || myform.user_id.value.length > 13){
            alt_msg[1].innerHTML = "아이디는 4자리 이상 12자리 이하로 입력해주세요";
            alt_modal.style.display = 'block';
            myform.user_id.focus();
            check = false;
        }else if (myform.id_check_ok.value !== "Y") {
            alt_msg[1].innerHTML = "아이디 중복 확인을 하세요.";
            alt_modal.style.display = 'block';
            myform.user_id.focus();
            check = false;
        }else if(myform.user_pass.value == ""){
            alt_msg[1].innerHTML = "비밀번호를 입력하세요";
            alt_modal.style.display = 'block';
            myform.user_pass.focus();
            check = false;
        }else if(myform.user_pass.value.length < 4 || myform.user_pass.value.length > 13){
            alt_msg[1].innerHTML = "비밀번호는 4자리 이상 12자리 이하로 입력해주세요";
            alt_modal.style.display = 'block';
            myform.user_pass.focus();
            check = false;
        }else if(myform.user_pass.value != myform.user_pass2.value){
            alt_msg[1].innerHTML = "비밀번호가 일치하지 않습니다";
            alt_modal.style.display = 'block';
            myform.user_pass.focus();
            check = false;
        }else if (myform.user_nm.value == ""){
            alt_msg[1].innerHTML = "이름을 입력하세요";
            alt_modal.style.display = 'block';
            myform.user_nm.focus();
            check = false;
        }else if (myform.hphone1.value == "" || myform.hphone2.value == "" || myform.hphone3.value == ""){
            alt_msg[1].innerHTML = "휴대폰 번호를 입력하세요";
            alt_modal.style.display = 'block';
            myform.hphone1.focus();
            check = false;
        }else if (myform.hphone1.value.length < 3){
            alt_msg[1].innerHTML = "휴대폰 번호 자릿수를 확인하세요";
            alt_modal.style.display = 'block';
            myform.hphone1.focus();
            check = false;
        }else if (myform.hphone1.value.substr(0, 2) != '01'){
            alt_msg[1].innerHTML = "휴대폰 번호는 '01' 으로 시작하여야합니다.";
            alt_modal.style.display = 'block';
            myform.hphone1.focus();
            check = false;
        }else if (myform.hphone2.value.length < 4){
            alt_msg[1].innerHTML = "휴대폰 번호 자릿수를 확인하세요";
            alt_modal.style.display = 'block';
            myform.hphone2.focus();
            check = false;
        }else if (myform.hphone3.value.length < 4){
            alt_msg[1].innerHTML = "휴대폰 번호 자릿수를 확인하세요";
            alt_modal.style.display = 'block';
            myform.hphone3.focus();
            check = false;
        }else if (myform.tel_check_ok.value == "N") {
            alt_msg[1].innerHTML = "휴대폰 코드 인증을 완료해주세요!";
            alt_modal.style.display = 'block';
            check = false;
        }else if (myform.email2.value == "") {
            alt_msg[1].innerHTML = "이메일 도메인을 입력하세요";
            alt_modal.style.display = 'block';
            myform.email2.focus();
            check = false;
        }

        if(check) {
            alt_complate.style.display = 'block';
            alt_fail.style.display = 'none';
            alt_button.style.display = 'none';
            alt_confirm.style.display = 'block';
            alt_msg[0].innerHTML = "입력된 정보로 가입하시겠습니까?";
            alt_modal.style.display = 'block';

            alt_ok.onclick = function() {
                alt_modal.style.display = 'none';

                $.ajax({
                    url: "/ajax/ajax_chk.php",
                    type: "POST",
                    data: {
                        content_passwd: $('#pw1').val()
                    },
                    success: function (data) {
                        signUp(
                            myform.user_id.value,
                            'user',
                            data,
                            myform.user_nm.value,
                            myform.idnum2_ck.value,
                            myform.hphone1.value + '-' + myform.hphone2.value + '-' + myform.hphone3.value,
                            myform.email1.value + '@' + myform.email2.value,
                            myform.user_birthday.value,
                            myform.is_email_receive.value == 'On' ? true : false,
                            myform.is_sms_receive.value == 'On' ? true : false
                        );
                    },
                    error: function (err) {
                        console.log(err);
                    }
                });

            };

            alt_close.onclick = function() {
                alt_modal.style.display = 'none';
            };

            alt_cancel.onclick = function() {
                alt_modal.style.display = 'none';
            };
        }

        return false;

    }
    function sendUpdate() {
        let myform = document.join_form;
        let check = true;

        alt_title.innerText="정보입력";

        if(myform.user_id.value == ""){
            alt_msg[1].innerHTML = "아이디를 입력해주세요";
            alt_modal.style.display = 'block';
            myform.user_id.focus();
            check = false;
        }else if(myform.user_id.value.length < 4 || myform.user_id.value.length > 13){
            alt_msg[1].innerHTML = "아이디는 4자리 이상 12자리 이하로 입력해주세요";
            alt_modal.style.display = 'block';
            myform.user_id.focus();
            check = false;
        }else if (myform.id_check_ok.value !== "Y") {
            alt_msg[1].innerHTML = "아이디 중복 확인을 하세요.";
            alt_modal.style.display = 'block';
            myform.user_id.focus();
            check = false;
        }else if (myform.user_nm.value == ""){
            alt_msg[1].innerHTML = "이름을 입력하세요";
            alt_modal.style.display = 'block';
            myform.user_nm.focus();
            check = false;
        }else if (myform.hphone1.value == "" || myform.hphone2.value == "" || myform.hphone3.value == ""){
            alt_msg[1].innerHTML = "휴대폰 번호를 입력하세요";
            alt_modal.style.display = 'block';
            myform.hphone1.focus();
            check = false;
        }else if (myform.hphone1.value.length < 3){
            alt_msg[1].innerHTML = "휴대폰 번호 자릿수를 확인하세요";
            alt_modal.style.display = 'block';
            myform.hphone1.focus();
            check = false;
        }else if (myform.hphone1.value.substr(0, 2) != '01'){
            alt_msg[1].innerHTML = "휴대폰 번호는 '01' 으로 시작하여야합니다.";
            alt_modal.style.display = 'block';
            myform.hphone1.focus();
            check = false;
        }else if (myform.hphone2.value.length < 4){
            alt_msg[1].innerHTML = "휴대폰 번호 자릿수를 확인하세요";
            alt_modal.style.display = 'block';
            myform.hphone2.focus();
            check = false;
        }else if (myform.hphone3.value.length < 4){
            alt_msg[1].innerHTML = "휴대폰 번호 자릿수를 확인하세요";
            alt_modal.style.display = 'block';
            myform.hphone3.focus();
            check = false;
        }else if (myform.tel_check_ok.value == "N") {
            alt_msg[1].innerHTML = "휴대폰 코드 인증을 완료해주세요!";
            alt_modal.style.display = 'block';
            check = false;
        }else if (myform.email2.value == "") {
            alt_msg[1].innerHTML = "이메일 도메인을 입력하세요";
            alt_modal.style.display = 'block';
            myform.email2.focus();
            check = false;
        }

        if(check) {
            alt_complate.style.display = 'block';
            alt_fail.style.display = 'none';
            alt_button.style.display = 'none';
            alt_confirm.style.display = 'block';
            alt_msg[0].innerHTML = "입력된 정보로 수정하시겠습니까?<br><br>";
            alt_modal.style.display = 'block';

            alt_ok.onclick = function() {
                alt_modal.style.display = 'none';

                signUpdate(
                    myform.seq.value,
                    myform.type.value,
                    null,
                    myform.user_nm.value,
                    myform.idnum2_ck.value,
                    myform.hphone1.value + '-' + myform.hphone2.value + '-' + myform.hphone3.value,
                    myform.email1.value + '@' + myform.email2.value,
                    myform.user_birthday.value,
                    myform.is_email_receive.value == 'On' ? true : false,
                    myform.is_sms_receive.value == 'On' ? true : false
                );
                
            };

            alt_close.onclick = function() {
                alt_modal.style.display = 'none';
            };

            alt_cancel.onclick = function() {
                alt_modal.style.display = 'none';
            };
        }

        return false;

    }
    function signUpdate(seq, userType, newPassword, name, sex, hp, email, birthday,
                        allowNotificationsSMS, allowNotificationsEmail){

        dataURL = 'https://cheongmacbackend.azurewebsites.net/Members';
        data = {
            'seq': seq,
            'userType': userType,
            'newPassword': newPassword,
            'name': name,
            'sex': sex,
            'hp': hp,
            'email': email,
            'birthday': birthday,
            'allowNotificationsSMS': allowNotificationsSMS,
            'allowNotificationsEmail': allowNotificationsEmail,
        };

        // 결과
        axios
            .put(dataURL, data,{
                headers: {
                    accept: 'application/json',
                }
            })
            .then(() => {
                let frm = document.join_form;
                frm.submit();
            })
            .catch((err) => {
                console.log(err);
                alt_complate.style.display = 'none';
                alt_fail.style.display = 'block';
                alt_title.innerText="회원수정 실패";
                switch(err.response.status){
                    default:
                        alt_msg[1].innerHTML = "서버에 문제가 있습니다.<br>다시 한번 확인해 주세요.";
                }

                alt_modal.style.display = 'block';

                alt_check.onclick = function() {
                    alt_modal.style.display = 'none';
                };
                alt_close.onclick = function() {
                    alt_modal.style.display = 'none';
                };
            });

    }
    <!-- e: /10/01_03.php -->

</script>