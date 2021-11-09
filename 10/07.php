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
?>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/member.css"/>
<div class="wrap">
    <div id="contents_10_07" class="cnt_wrap">
        <?php
        $top_page_name = "회원탈퇴";
        $now_page_name = "회원탈퇴";
        include_once('../page_top.php');
        ?>
        <div class="w_wrap in_page">
            <div class="view_w">
                <ul class="snb">
                    <li><a href="<?=URL_MENU_10?>/06.php"><?=$MENU_NAME_10_6?></a></li>
                    <li><a href="" onclick="logout();">로그아웃</a></li>
                </ul>
            </div>
            <div class="view_m">
                <ul class="snb">
                    <li><a href="<?=URL_MENU_10?>/06.php"><?=$MENU_NAME_10_6?></a></li>
                    <li class="on"><a href="<?=URL_MENU_10?>/07.php"><?=$MENU_NAME_10_7?></a></li>
                </ul>
            </div>
            <div class="content_box">
                <form id="edit_form" class="edit_form top_136u" name="edit_form" method="post" action="">
                    <div class="mobile_wrap">
                        <fieldset class="box bg_trans flex_col">
                            <span class="box_title">그동안 청맥병원을 이용해주셔셔 감사합니다.</span>
                            <span class="box_sub_title">더 좋은 의료 서비스로 보답하겠습니다.</span>
                            <span class="box_alert">회원탈퇴 신청에 앞서 아래의 사항을 반드시 확인하시기 바랍니다.</span>
                        </fieldset>
                        <fieldset class="box flex_col">
                            <h1 class="box_num">회원정보 및 회원제 서비스의 정보 삭제</h1>
                            <div class="box_contants pd_38 bb_d5d5d5">
                                회원 탈퇴 시 회원정보와 함께 회원제 서비스의 정보도 삭제됩니다. (문의 내역 및 온라인 진료기록)
                                <br>
                                <span class="contants_bold">단, 공공적 성격의 게시물은 탈퇴 후에도 삭제되지 않습니다.</span>
                                게시물 등의 삭제를 원하시는 경우에는 반드시 삭제하신 후 탈퇴를 신청하시기 바랍니다.
                            </div>
                            <div class="box_line"></div>
                            <h1 class="box_num mt_38">불량이용 및 이용제한에 관한 기록 1년 동안 보관</h1>
                            <div id="box_contants_border" class="box_contants">
                                개인정보취급방침에 따라 불량회원 및 이용제한에 관한 기록은 1년 동안 삭제되지 않고 보관됩니다.
                            </div>
                        </fieldset>
                        <fieldset class="box bg_trans flex_col padding_type1">
                            <div class="box_label">
                                <label class="label_privacy" for="privacy_chk">
                                    <input type="checkbox" id="privacy_chk" class="check_checkbox"
                                           name="privacy_chk">
                                    <div class="privacy_custom_box"></div>
                                </label>
                                안내사항을 모두 확인하였으며, 이에 동의합니다.
                            </div>
                        </fieldset>
                        <fieldset id="no_sns_box" class="box flex_col flex_wrap">
                            <h1 class="box_num no_num">본인확인</h1>
                            <div id="wrap_pw" class="box_line">
                                <p class="line_txt w_345 mr_80">
                                    확인을 위해 비밀번호를 한번 더 입력해 주시기 바랍니다.
                                </p>
                                <label class="line_label mr_18" for="private_pw">
                                    비밀번호
                                </label>
                                <input type="password" id="private_pw" class="check_input w_218"
                                       name="private_pw" maxlength="20"/>
                            </div>
                        </fieldset>
                        <fieldset id="finish_delete" class="box flex_col flex_center no_display">
                            <div class="box_img m_32"></div>
                            <span class="box_title">그동안 청맥병원을 이용해 주셔서 감사합니다.</span>
                            <span class="box_sub_title">더 좋은 의료 서비스로 보답하겠습니다.</span>
                        </fieldset>
                    </div>
                    <div class="button">
                        <a id="btn_prevate_back" class="btn_prevate_back" onclick="location.href='/10/06.php'">돌아가기</a>
                        <a id="btn_prevate_delete"  class="btn_prevate_delete">탈퇴하기</a>
                        <a id="btn_prevate_logout" class="btn_prevate_logout no_display">첫 화면으로</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {

        // 페이지 셋팅값
        alt_title.innerText="회원탈퇴 창";

        // 줄처리 기능
        let maskWidth = window.document.body.clientWidth;
        let checkMobile = false;
        if(maskWidth <= 1140){
            checkMobile = true;
        }
        if(checkMobile){
            $('.box_title').html('그동안 청맥병원을<br>이용해주셔셔 감사합니다.');
        }else{
            $('.box_title').html('그동안 청맥병원을 이용해주셔셔 감사합니다.');
        }

        // SNS 처리
        if (id.substring(0, 6) == 'kakao_' ||
            id.substring(0, 6) == 'naver_'
        ){
            $('#no_sns_box').addClass('no_display');
        }else{
            $('#no_sns_box').removeClass('no_display');
        }

        // 1.회원버튼 클릭 액션 처리
        $('.btn_prevate_delete').on('click',function(){

            let checkId = $('.check_checkbox');
            let checkNotError = false;

            for(let i = 0; i < checkId.length; i++){
                let selectId = $('#' + checkId.eq(i).attr('id'));
                switch(checkId.eq(i).attr('id')){
                    case 'privacy_chk':
                        if(selectId.prop("checked")){
                            checkNotError = true;
                        }
                        break;
                }
            }

            if (id.substring(0, 6) == 'kakao_' ||
                id.substring(0, 6) == 'naver_'
            ){
                if(checkNotError){

                    $.ajax({
                        url: "/ajax/ajax_chk.php",
                        type: "POST",
                        data: {
                            content_passwd: $('#private_pw').val()
                        },
                        success: function (data) {

                            let currentPassword = data;

                            passCheckDelete(seq, currentPassword, true);

                        }, error: function (err) {
                            console.log(err);
                        }
                    });

                }else{
                    alt_title.innerText = "SNS 회원탈퇴";
                    alt_msg[1].innerHTML = "동의하기 버튼을 눌려야 진행할 수 있습니다.<br>다시 한번 확인해 주세요.";

                    alt_modal.style.display = 'block';

                    alt_check.onclick = function () {
                        alt_modal.style.display = 'none';
                    };
                    alt_close.onclick = function () {
                        alt_modal.style.display = 'none';
                    };

                }

            }else{
                if ($('#private_pw').val()) {

                    if(checkNotError){

                        $.ajax({
                            url: "/ajax/ajax_chk.php",
                            type: "POST",
                            data: {
                                content_passwd: $('#private_pw').val()
                            },
                            success: function (data) {

                                let currentPassword = data;

                                passCheckDelete(seq, currentPassword);

                            }, error: function (err) {
                                console.log(err);
                            }
                        });

                    }else{
                        alt_title.innerText = "회원탈퇴";
                        alt_msg[1].innerHTML = "동의하기 버튼을 눌려야 진행할 수 있습니다.<br>다시 한번 확인해 주세요.";

                        alt_modal.style.display = 'block';

                        alt_check.onclick = function () {
                            alt_modal.style.display = 'none';
                        };
                        alt_close.onclick = function () {
                            alt_modal.style.display = 'none';
                        };
                    }

                }else{
                    alt_title.innerText = "회원탈퇴";
                    alt_msg[1].innerHTML = "비밀번호를 눌려야 진행할 수 있습니다.<br>다시 한번 확인해 주세요.";

                    alt_modal.style.display = 'block';

                    alt_check.onclick = function () {
                        alt_modal.style.display = 'none';
                    };
                    alt_close.onclick = function () {
                        alt_modal.style.display = 'none';
                    };
                }
            }

        });

        // 2.로그아웃으로 처음이로 이동
        $('.btn_prevate_logout').on('click',function(){
            location.href = "/index.php";
        });

    });
</script>
<?php
include_once('../footer.php');
?>