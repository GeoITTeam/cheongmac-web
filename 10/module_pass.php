<script>

    // sns 인증체크
    let NAVERwindow;
    let KAKAOwindow;

    function passOpen(type){

        switch(type){
            case "naver":
                    window.open('', 'NAVERwindow', 'width=450, height=500, resizable=0, scrollbars=yes, status=0, titlebar=0, toolbar=0, left=300, top=200' );
                document.reqNAVERForm.action = 'https://yeshazi.com/rest/rest_auth_naver.php';
                document.reqNAVERForm.target = 'NAVERwindow';
                document.reqNAVERForm.submit();

                break;
            case "kakao":
                KAKAOwindow =
                    window.open('', 'KAKAOwindow', 'width=450, height=500, resizable=0, scrollbars=yes, status=0, titlebar=0, toolbar=0, left=300, top=200' );
                document.reqKAKAOForm.action = 'https://yeshazi.com/rest/rest_auth_kakao.php';
                document.reqKAKAOForm.target = 'KAKAOwindow';
                document.reqKAKAOForm.submit();
                break;
        }

    }

    let checkPassScroll = $(document).scrollTop();

    function pass_close(obj){

        // 지역 변수
        let modal_wrap = document.getElementById('pass_modal_wrap');
        let modal_close = document.getElementById("pass_close");
        let modal_obj = document.getElementById(obj);
        let modal_block_counseling = document.getElementById("write_block_counseling");
        let modal_block_review = document.getElementById("write_block_review");

        // 실수클릭 방지
        alt_title.innerText = "창 닫기";
        alt_ok.onclick = function() {
            alt_modal.style.display = 'none';
        };
        alt_check.onclick = function() {
            alt_modal.style.display = 'none';
        };
        alt_complate.style.display = 'block';
        alt_fail.style.display = 'none';
        alt_button.style.display = 'none';
        alt_confirm.style.display = 'block';

        alt_msg[0].innerHTML =
            "<div>이 기능을 이용하려면 창을 닫아야 합니다!</div><div>창을 닫으시겠습니까?</div>" +
            "<div class=\"alert_impact\"><span>* 현재 작성된 내용은 삭제됩니다.</span></div>";

        alt_ok.onclick = function() {

            // 임시값 제거
            modal_block_counseling.setAttribute('onclick', 'location.href=\'/10/09.php\';');
            modal_block_review.setAttribute('onclick', 'location.href=\'/05/06.php\';');

            // 실행
            modal_wrap.classList.remove('on');
            $('html, body').css({'overflow': '', 'height': ''});
            window.scrollTo(0,checkPassScroll);

            setTimeout(function() {
                modal_wrap.style.display = 'none';
                modal_obj.style.display = 'none';
            }, 300);

            // 모달끄기
            alt_modal.style.display = 'none';

        }

        alt_modal.style.display = 'block';

    }

    function pass_modal_open(obj) {

        //지역변수
        let modal_wrap = document.getElementById('pass_modal_wrap');
        let modal_close = document.getElementById("pass_close");
        let modal_wrap_jquery = $('#pass_modal_wrap');
        let modal_block_counseling = document.getElementById("write_block_counseling");
        let modal_block_review = document.getElementById("write_block_review");
        let modal_obj = document.getElementById(obj);

        // 실행 및 재실행
        if( modal_wrap.style.display == 'block'){

            modal_wrap.classList.remove('on');
            $('.care_preview_login').removeClass('on');
            $('.care_preview_hidden').removeClass('on');
            $('.care_prev_next').removeClass('preview');

            modal_wrap.style.display = 'none';
            modal_obj.style.display = 'none';

            setTimeout(function() {
                modal_block_counseling.setAttribute('onclick','write_chk(\'/10/09.php\');');
                modal_block_review.setAttribute('onclick','write_chk(\'/05/06.php\');');
                modal_wrap.style.display = 'block';
                modal_obj.style.display = 'block';
            }, 100);

        }else{
            modal_block_counseling.setAttribute('onclick','write_chk(\'/10/09.php\');');
            modal_block_review.setAttribute('onclick','write_chk(\'/05/06.php\');');
            modal_wrap.style.display = 'block';
            modal_obj.style.display = 'block';
        }

        // 랜더링
        setTimeout(function () {
            modal_wrap.classList.add('on');
            passView();
        }, 300);


        // 기능추가: 영역외 클릭시 닫기
        window.onclick = function(event) {
            if (event.target == modal_wrap) {
                pass_close(obj);
            }
        }

        // 기능추가: 닫기
        modal_close.onclick = function() {
            pass_close(obj);
        };

        // 기능추가: 스크롤 기능 막기
        checkPassScroll = $(document).scrollTop();
        $('html, body').css({'overflow': 'hidden', 'height': '100%'});
        modal_wrap_jquery.on('scroll touchmove mousewheel', function(event) {
            if (event.target == modal_wrap) {
                event.preventDefault();
                event.stopPropagation();
                return false;
            }else{
                return true;
            }
        });

    }

    function passView(){

        // 뷰용
        let dataActive = "";
        let dataListID = $('#pass_view');
        let insertData = "";

        // 초기화
        dataListID.html(insertData);

        // 랜더링
        // view_bar
        insertData += "" +
            "<span id=\"view_bar\" class=\"view_bar\">" +
            "   <div class=\"bar_menu\">" +
            "       <div class=\"menu_title\">" +
            "          <span class=\"ic_color7_1\"></span>본인 인증 확인" +
            "       </div>" +
            "   </div>" +
            "</span>";
        // viewContents
        insertData += "" +
            "<div class=\"contents_doc\">" +
            "   <div class=\"document_box\">" +
            "       <div class=\"info_box_type6\">" +
            "           <div class=\"box_txt_area\">" +
            "               <ul class=\"box_bullet01\">        " +
            "                   <li>인증이 필요한 서비스 입니다.</li>" +
            "                   <li>" +
            "                       <strong class=\"text-dark_naver\">네이버</strong> 또는," +
            "                       <strong class=\"text-dark_kakao\">카카오</strong>로 본인 확인을 해주세요." +
            "                   </li>" +
            "          </ul>" +
            "       </div>" +
            "   </div>" +
            "   <div class=\"subSection\">" +
            "        <ul class=\"joins_box_di\">" +
            "           <li>" +
            "               <div class=\"join_area\">" +
            "                   <span class=\"jon_imgall naver\"></span>" +
            "                   <span class=\"sTit\">네이버 인증</span>" +
            "                   <span class=\"cont\">" +
            "                       네이버를 통한<br> 본인확인 서비스 입니다." +
            "                   </span>" +
            "                   <form name=\"reqNAVERForm\" method=\"get\" class=\"link_tab\"> " +
            "                       <button type=\"submit\" onclick=\"passOpen(\'naver\');\"" +
            "                            class=\"btn_s_box_01 mt15 naver_type\" title=\"네이버 로그인 새창 열림\">본인확인요청</button>" +
            "                   </form>" +
            "               </div>" +
            "           </li>" +
            "           <li>" +
            "               <div class=\"join_area\">" +
            "                   <span class=\"jon_imgall kakao\"></span>" +
            "                   <span class=\"sTit\">카카오 인증</span>" +
            "                   <span class=\"cont\">" +
            "                       카카오를 통한<br> 본인확인 서비스 입니다." +
            "                   </span>" +
            "                   <form name=\"reqKAKAOForm\" method=\"get\" class=\"link_tab\"> " +
            "                       <button type=\"submit\" onclick=\"passOpen(\'kakao\');\"" +
            "                            class=\"btn_s_box_01 mt15 kakao_type\" title=\"카카오페이 로그인 새창 열림\">본인확인요청</button>" +
            "                  </form>" +
            "               </div>" +
            "           </li>" +
            "       </ul>" +
            "   </div>" +
            "</div>" +
            "";

        // 마무리
        dataListID.html(insertData);

    }
    function passCheckDelete(seq, currentPassword, checkSns = false){
        // 인증체크
        dataURL = 'https://cheongmacbackend.azurewebsites.net/Members/check/password';
        data = {
            "seq": seq,
            "currentPassword": currentPassword
        };

        // 결과
        axios
            .post(dataURL, data,{
                headers: {
                    accept: 'application/json',
                }
            })
            .then((res) => {
                let authCheck = res.data;

                // SNS 로그인시 강제 작업진행
                if(checkSns){
                    authCheck = true;
                }

                if(authCheck){
                    alt_complate.style.display = 'block';
                    alt_fail.style.display = 'none';
                    alt_confirm.style.display = 'block';
                    alt_button.style.display = 'none';
                    alt_title.innerText = "재탈퇴 확인";
                    alt_msg[0].innerHTML = "정말로 탈퇴하시겠습니까?";

                    alt_modal.style.display = 'block';

                    $('#alt_ok').attr('onclick',
                        'document.getElementById(\'alt_complate\').style.display = \'none\';' +
                        'document.getElementById(\'alt_fail\').style.display = \'block\';' +
                        'document.getElementById(\'alt_confirm\').style.display = \'none\';' +
                        'document.getElementById(\'alt_button\').style.display = \'block\';' +
                        'memberDelete(' + seq + ', 1);');

                    authCheck = false;

                }else{
                    alt_title.innerText = "현재 비밀번호 확인";
                    alt_msg[1].innerHTML = "비밀번호가 일치하지 않습니다.<br>다시 한번 확인해 주세요.";

                    alt_modal.style.display = 'block';

                    alt_check.onclick = function () {
                        alt_modal.style.display = 'none';
                    };
                    alt_close.onclick = function () {
                        alt_modal.style.display = 'none';
                    };
                }
            })
            .catch((err) => {
                console.log(err);
                alt_title.innerText="아이디확인";
                switch(err.response.status){
                    case '400':
                        alt_msg[1].innerHTML = "서버에 접근하였으나 사용된 데이터가 형식에 맞지 않습니다.<br>잠시후 다시 한번 확인해 주세요."
                        break;
                    case '404':
                        alt_msg[1].innerHTML = "서버에 접근하였으나 고유값을 찾지 못했습니다.<br>잠시후 다시 한번 확인해 주세요."
                        break;
                    default:
                        alt_msg[1].innerHTML = "인증서버에 문제가 있습니다.<br>잠시후 다시 한번 확인해 주세요.";
                }

                alt_modal.style.display = 'block';

                alt_check.onclick = function() {
                    alt_modal.style.display = 'none';
                };
                alt_close.onclick = function() {
                    alt_modal.style.display = 'none';
                };
            })




    }
    function passCheckSave(valueEmail, checkSms, checkEmail, newPassword, currentPassword){

        // 인증체크
        dataURL = 'https://cheongmacbackend.azurewebsites.net/Members/check/password';
        data = {
            "seq": seq,
            "currentPassword": currentPassword
        };

        // 결과
        axios
            .post(dataURL, data,{
                headers: {
                    accept: 'application/json',
                }
            })
            .then((res) => {
                let authCheck = res.data;
                if(authCheck){
                    memberSave(valueEmail, checkSms, checkEmail, newPassword);
                    authCheck = false;
                }else{
                    alt_title.innerText = "현재 비밀번호 확인";
                    alt_msg[0].innerHTML = "비밀번호가 일치하지 않습니다.<br>다시 한번 확인해 주세요.";

                    alt_modal.style.display = 'block';

                    alt_check.onclick = function () {
                        alt_modal.style.display = 'none';
                    };
                    alt_close.onclick = function () {
                        alt_modal.style.display = 'none';
                    };
                }
            })
            .catch((err) => {
                console.log(err);
                alt_complate.style.display = 'none';
                alt_fail.style.display = 'block';
                alt_title.innerText="아이디확인";
                switch(err.response.status){
                    case '400':
                        alt_msg[1].innerHTML = "서버에 접근하였으나 사용된 데이터가 형식에 맞지 않습니다.<br>잠시후 다시 한번 확인해 주세요."
                        break;
                    case '404':
                        alt_msg[1].innerHTML = "서버에 접근하였으나 고유값을 찾지 못했습니다.<br>잠시후 다시 한번 확인해 주세요."
                        break;
                    default:
                        alt_msg[1].innerHTML = "인증서버에 문제가 있습니다.<br>잠시후 다시 한번 확인해 주세요.";
                }

                alt_modal.style.display = 'block';

                alt_check.onclick = function() {
                    alt_modal.style.display = 'none';
                };
                alt_close.onclick = function() {
                    alt_modal.style.display = 'none';
                };
            })
    }

    function passSearch(id, name, hp){
        let frm = document.pass_form;
        let authCheck = false;
        dataURL = 'https://cheongmacbackend.azurewebsites.net/Members/find/password';
        data = {
            id: id,
            name: name,
            hp: hp,
        };

        // 결과
        axios
            .post(dataURL, data,{
                headers: {
                    accept: 'application/json',
                }
            })
            .then(() => {

                alt_title.innerText="비밀번호 찾기";
                alt_msg[1].innerHTML = "임시비밀번호 발송이 완료되었습니다.";
                alt_modal.style.display = 'block';

                alt_check.onclick = function() {
                    alt_modal.style.display = 'none';
                    location.reload();
                };
                alt_close.onclick = function() {
                    alt_modal.style.display = 'none';
                    location.reload();
                };

            })
            .catch((err) => {
                console.log(err);
                alt_title.innerText="비밀번호 찾기";
                alt_msg[1].innerHTML = "이름 / 전화번호 / 아이디 일치하는 계정이 존재하지 않습니다.<br>다시 한번 확인해 주세요.";
                alt_modal.style.display = 'block';

                alt_check.onclick = function() {
                    alt_modal.style.display = 'none';
                    location.reload();
                };
                alt_close.onclick = function() {
                    alt_modal.style.display = 'none';
                    location.reload();
                };
            });
    }

    function idSearch(name, hp){
        let frm = document.pass_form;
        dataURL = 'https://cheongmacbackend.azurewebsites.net/Members/find/id';
        data = {
            name: name,
            hp: hp,
        };

        // 결과
        axios
            .post(dataURL, data,{
                headers: {
                    accept: 'application/json',
                }
            })
            .then((res) => {

                alt_title.innerText="아이디 찾기";
                alt_msg[1].innerHTML = "메세지 발송이 완료되었습니다.";
                alt_modal.style.display = 'block';

                alt_check.onclick = function() {
                    alt_modal.style.display = 'none';
                    location.reload();
                };
                alt_close.onclick = function() {
                    alt_modal.style.display = 'none';
                    location.reload();
                };

            })
            .catch((err) => {
                console.log(err);
                alt_title.innerText="아이디 찾기";
                alt_msg[1].innerHTML = "이름과 전화번호가 일치하는 아이디가 존재하지 않습니다.<br>다시 한번 확인해 주세요.";
                alt_modal.style.display = 'block';

                alt_check.onclick = function() {
                    alt_modal.style.display = 'none';
                    location.reload();
                };
                alt_close.onclick = function() {
                    alt_modal.style.display = 'none';
                    location.reload();
                };
            });
    }

    function idCheck(user_id){
        let frm = document.join_form;
        dataURL = 'https://cheongmacbackend.azurewebsites.net/Members/single/id/' + user_id;
        data = {
            id: user_id,
        };
        let chkID_complate = document.getElementById("chkID_complate");
        let chkID_fail = document.getElementById("chkID_fail");
        let chkID_id = document.getElementById('chkID_id');

        // 결과
        axios
            .get(dataURL,{
                headers: {
                    accept: 'application/json',
                }
            })
            .then(() => {
                // 아이디 있음
                chkID_complate.style.display = 'none';
                chkID_fail.style.display = 'block';
                frm.id_check_ok.value = "N";
                chkID_id.value = '';
                $('#id').removeClass('read_only');
                $('.chk_id').text(user_id);
            })
            .catch((err) => {
                // 아이디가 없음
                chkID_complate.style.display = 'block';
                chkID_fail.style.display = 'none';
                frm.user_id.readOnly = false;
                frm.id_check_ok.value = "Y";
                $('#id').addClass('read_only');
                $('.chk_id').text(user_id);
            });
    }

    function resetCode(){

        let frm = document.join_form;

        // 아이디가 없음
        frm.hphone1.readOnly = false;
        frm.hphone2.readOnly = false;
        frm.hphone3.readOnly = false;
        frm.tel_check_ok.value = "N";
        $('#hphone1').removeClass('read_only');
        $('#hphone2').removeClass('read_only');
        $('#hphone3').removeClass('read_only');
        $('#confirmSMS').show();
        $('#hphoneAuth').show();
        $('#confirmCode').show();
        $('#confirmSMS').html("코드 인증");
        $('#resetSMS').hide();

    }

    function checkCode(){

        let code = document.getElementById('hphoneAuth').value;

        if(code.length == 6){
            let frm = document.join_form;
            let hp = $('#hphone1').val() + '-' + $('#hphone2').val() + '-' + $('#hphone3').val();
            console.log(hp);
            console.log(code);
            dataURL = 'https://cheongmacbackend.azurewebsites.net/Verifications/check/hp';
            data = {
                toHP: hp,
                code: code
            };

            // 결과
            axios
                .post(dataURL, data,{
                    headers: {
                        accept: 'application/json',
                    }
                })
                .then((res) => {
                    if(res){

                        alt_msg[1].innerHTML = "인증코드가 확인되었습니다!";

                        alt_modal.style.display = 'block';

                        // 아이디가 없음
                        frm.hphone1.readOnly = true;
                        frm.hphone2.readOnly = true;
                        frm.hphone3.readOnly = true;
                        frm.tel_check_ok.value = "Y";
                        $('#hphone1').addClass('read_only');
                        $('#hphone2').addClass('read_only');
                        $('#hphone3').addClass('read_only');
                        $('#confirmSMS').hide();
                        $('#hphoneAuth').hide();
                        $('#confirmCode').hide();
                        $('#resetSMS').show();
                    }
                })
                .catch((err) => {
                    console.log(err);
                    alt_title.innerText="회원가입 코드확인 실패";
                    switch(err.response.status){
                        case 401:
                            alt_msg[1].innerHTML = "코드가 일치하지 않습니다.<br>다시 확인해 주세요";
                            break;
                        default:
                            alt_msg[1].innerHTML = "전화번호를 다시 한번 확인해 주세요.";
                    }

                    alt_modal.style.display = 'block';

                    alt_check.onclick = function() {
                        alt_modal.style.display = 'none';
                    };
                    alt_close.onclick = function() {
                        alt_modal.style.display = 'none';
                    };

                });
        }else{
            alt_title.innerText="회원가입 코드확인 실패";
            alt_msg[1].innerHTML = "코드가 입력되지 않았습니다.<br>다시 한번 확인해 주세요.";

            alt_modal.style.display = 'block';

            alt_check.onclick = function() {
                alt_modal.style.display = 'none';
            };
            alt_close.onclick = function() {
                alt_modal.style.display = 'none';
            };
        }

    }

    function joinCode(type = 0){
        switch(type){
            case 0:
                dataURL = 'https://cheongmacbackend.azurewebsites.net/Verifications/hp';
                break;
            case 1:
                dataURL = 'https://cheongmacbackend.azurewebsites.net/Verifications/hp/signUp';
        }
        let hp = $('#hphone1').val() + '-' + $('#hphone2').val() + '-' + $('#hphone3').val();

        data = {
            toHP: hp,
        };

        // 결과
        axios
            .post(dataURL, data,{
                headers: {
                    accept: 'application/json',
                }
            })
            .then((res) => {
                if(res){
                    alt_msg[1].innerHTML = "인증코드가 발송되었습니다!";

                    alt_modal.style.display = 'block';

                    $('#confirmSMS').html("코드 재발송");

                }
            })
            .catch((err) => {
                console.log(err);
                alt_title.innerText="회원가입 인증 실패";

                switch(err.response.status){
                    case 403:
                        alt_msg[1].innerHTML = "이미 회원가입된 계정의 핸드폰 번호입니다.<br>아이디 찾기페이지로 이동합니다.";

                        alt_modal.style.display = 'block';

                        alt_check.onclick = function() {
                            alt_modal.style.display = 'none';
                            location.href='/10/04.php';
                        };
                        alt_close.onclick = function() {
                            alt_modal.style.display = 'none';
                            location.href='/10/04.php';
                        };
                        break;
                    default:
                        alt_msg[1].innerHTML = "전화번호를 다시 한번 확인해 주세요.";

                        alt_modal.style.display = 'block';

                        alt_check.onclick = function() {
                            alt_modal.style.display = 'none';
                        };
                        alt_close.onclick = function() {
                            alt_modal.style.display = 'none';
                        };
                }

            });
    }
</script>