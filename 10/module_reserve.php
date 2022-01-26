<script>
    function formatBytes(bytes, decimals = 2) {
        if (bytes === 0) {
            return '0 Bytes';
        }
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }

    function fileUpload(fileId){
        let checkUpload = document.getElementById(fileId);

        for(let i = 0; i < checkUpload.files.length; i++){
            let file = checkUpload.files[i];
            const formData = new FormData();
            formData.append('file', file);

            axios.post('<?=BACKEND_PAGE2?>/upload/attachment/counsel',  formData,  {
                headers: {
                    'Content-Type': 'multipart/form-data',
                }
            })
                .then((res) => {

                })
                .catch((err) => {
                    console.log(err);
                    filelist_menu_alert("파일 업로드가 제대로 되지 않았습니다.")
                });

        }
    }
    function reserveWriteSubmit(target){

        axios
            .post('<?=BACKEND_PAGE2?>/reservations', target, {
                headers: {
                    accept: 'application/json',
                },
            })
            .then((res) => {
                // 값 초기화
                goCounselPCClear();

                let modal_wrap = document.getElementById('modal_wrap');
                let modal_counseling = document.getElementById('modal_counseling');

                modal_wrap.style.display = 'none';
                modal_counseling.style.display = 'none';
                alt_title.innerText = "의료진 상담 문의";

                alt_check.onclick = function() {
                    alt_modal.style.display = 'none';
                    reserve_close('reserve_write_modal_wrap');
                    reserveList(1);
                };

                alt_msg[1].innerHTML = "상담 문의가 완료되었습니다!";
                alt_modal.style.display = 'block';

                // 구글 분석 코드 추가
                gtag('event', 'conversion', {'send_to': 'AW-347822477/EML2CJucgoEDEI2z7aUB'});
                gtag('event', 'click_write_online');

            })
            .catch((err) => {
                console.log(err);
            });
    }
    function m_reserveWriteSubmit(target){

        console.log(target);

        axios
            .post('<?=BACKEND_PAGE2?>/reservations', target, {
                headers: {
                    accept: 'application/json',
                },
            })
            .then((res) => {
                // 값 초기화
                goCounselClear();

                alt_title.innerText = "의료진 상담 문의";

                alt_check.onclick = function() {
                    reserveList(1);
                    reserve_close('counseling');
                    alt_modal.style.display = 'none';
                };
                alt_msg[1].innerHTML = "상담 문의가 완료되었습니다!";
                alt_modal.style.display = 'block';

                // 구글 분석 코드 추가
                gtag('event', 'conversion', {'send_to': 'AW-347822477/EML2CJucgoEDEI2z7aUB'});
                gtag('event', 'click_write_online');

            })
            .catch((err) => {
                console.log(err);
            });
    }
</script>
<script>

    function reserveList(num){
        // 필수 변환 인자
        let list_range = 8;
        if(<?=$list_range? 1 : 0?>){
            list_range = <?=$list_range? $list_range: 8?>;
        }
        let page_range = 10;
        if(<?=$page_range? 1 : 0?>){
            page_range = <?=$page_range? $page_range: 10?>;
        }
        let board_page = num;

        document.form3.reserve_num.value = num;

        // 화면 사이별로 페이즈를 다르게 부름
        let maskWidth = window.document.body.clientWidth;
        let maskHeight = window.document.body.clientHeight;
        let checkMobile = <?=$chkMobile? 1 : 0?>;
        if(!checkMobile){
            if ( maskHeight >= '1200' ) {
                list_range = 8;
            }else if ( maskHeight >= '1000' && maskHeight < '1200' ) {
                list_range = 7;
            }else if ( maskHeight >= '800' && maskHeight < '1000' ) {
                list_range = 5;
            }else {
                list_range = 4;
                page_range = 5;
            }
        }

        // 리스트용
        let dataActive = "";
        let dataListID = $('#reserve_list');
        let dataURL = '<?=BACKEND_PAGE2?>/reservations/paginated?pageSize=' + list_range + '&pageIndex='+ (board_page - 1);

        // 페이징용
        let pagingListID = $('#paging_list');

        // 검색내용이 있을 경우

        if($('#br_search').val()){
            dataURL = '<?=BACKEND_PAGE2?>/reservations/contains/' +
                $('#ex_select').val() + '/type/online?query=' + $('#br_search').val() +
                '&pageSize=' + + list_range + '&pageIndex='+ (board_page - 1);

        }

        // 검색 또는 페이지 2이상 클릭시 숨기기 처리
        if(maskWidth <= 1140){
            if($('#br_search').val() || num >= 2){
                $('#counseling').slideUp();
            }else{
                $('#counseling').slideDown();
            }
        }

        // 결과
        axios
            .get(dataURL, {
                headers: {
                    accept: 'application/json'
                }
            })
            .then((res) => {

                // 총수 및 리스트 가져오기
                dataActive = res.data.data;
                let insertData = "";

                // 총검색수 집어 넣기
                $('#row_num').html(res.data.count.toLocaleString());

                // 검색 문구가 있을 경우 그대로 살려두기
                maskWidth = window.document.body.clientWidth;

                if(res.data.count > 0){
                    for (let i = 0; i < dataActive.length; i++) {
                        // 이름 암호화
                        let nameHidden = "";
                        nameHidden = dataActive[i].userName.substr(0,1) + "<span class=\"ic_hidden\"></span>" + dataActive[i].userName.substr(2,dataActive[i].userName.length);

                        let adminCheck = false;

                        <?php
                        if ( $_SESSION['user_type'] == 'admin' || $_SESSION['user_type'] == 'manager') {
                        ?>
                            adminCheck = true;
                        <?php
                        }
                        ?>

                        // 비밀글 유무
                        if(dataActive[i].isPublic || adminCheck) {
                            insertData += "" +
                                "<div class=\"notiBox qna\" onclick=\"reserve_modal_open(\'reserve_view\', \'" + dataActive[i].seq +"\')\">";
                        }else{
                            insertData += "" +
                                "<div class=\"notiBox qna\" onclick=\"passwd_modal_open(\'" + dataActive[i].seq +"\')\">";
                        }
                        insertData += "" +
                            "   <div class=\"box transition\">" +
                            "       <div class=\"cont\">" +
                            "              <h2>" +
                            "                  <a>";
                        if(maskWidth > 1140){
                            insertData += dataActive[i].subject;
                        }
                        // 비밀글 계산
                        if(!dataActive[i].isPublic){
                            insertData += "<img src=\"<?=ST_COMMON_URL?>/ic_reserve_lock.svg\" alt=\"비밀글\" class=\"board_lock\"/>";
                        }
                        // 날짜 계산
                        let signDate = new Date(
                            dataActive[i].updatedAt.substr(0, 4),
                            parseInt(dataActive[i].updatedAt.substr(5, 2)) - 1,
                            parseInt(dataActive[i].updatedAt.substr(8, 2))
                        )
                        let todayDate = new Date();
                        let dateDiff = Math.ceil((todayDate.getTime()-signDate.getTime())/(1000*3600*24));
                        if (dateDiff < 9){
                            insertData += "<img src=\"<?=ST_COMMON_URL?>/ic_reserve_new_post.svg\" alt=\"New\">";
                        }
                        if(maskWidth <= 1140){
                            insertData += dataActive[i].subject;
                        }
                        insertData += "" +
                            "                   </a>" +
                            "              </h2>" +
                            "              <span class=\"answer\">";
                        if(!dataActive[i].hasComments){
                            insertData += "<div class=\"doctors_answer wait\">답변중</div>";
                        }else{
                            insertData += "<div class=\"doctors_answer complete\">완 료</div>";
                        }
                        insertData += "" +
                            "               </span>" +
                            "               <span class=\"name\">" + nameHidden + "</span>" +
                            "               <span class=\"date\">" + dataActive[i].updatedAt.substr(0, 10) + "</span>"+
                            "               <span class=\"bar\">|</span>"+
                            "               <span id=\"counseling_hit_" + dataActive[i].seq + "\" class=\"hit\">" + dataActive[i].hits + "</span>" +
                            /*r"           </div>"+*/
                            "       </div>" +
                            "   </div>" +
                            "</div>" +
                            "";
                    }
                }else{
                    insertData = "<div class='no_search'>검색 결과가 없습니다.</div>";
                }

                dataListID.html(insertData);

                // 페이징 계산 및 데이터 가져오기
                let insertPagingData = "";
                let last_page = 20;
                if (res.data.count % list_range == 0) {
                    last_page = Math.floor(res.data.count / list_range);
                } else {
                    last_page = Math.floor(res.data.count / list_range) + 1;
                }
                let prev_board_page = page_range * (Math.ceil(board_page / page_range)) - page_range;
                let next_board_page = page_range * (Math.ceil(board_page / page_range)) + 1;
                let min_board_page = page_range * (Math.ceil(board_page / page_range) - 1);
                let max_board_page = page_range * (Math.ceil(board_page / page_range));

                if (board_page > page_range) {
                    insertPagingData += "" +
                        "<a onclick=\"reserveList('1');\">" +
                        "   <img src=\"<?=ST_BTN_URL?>/btn_root05_prv_paging01.png\" alt=\"처음페이지\" class=\"pre\"/>" +
                        "</a>" +
                        "<a onclick=\"reserveList(\'" + prev_board_page  + "\');\">" +
                        "   <img src=\"<?=ST_BTN_URL?>/btn_root05_prv_paging02.png\" alt=\"이전페이징보기\" class=\"pre\"/>" +
                        "</a>" +
                        "";
                }

                for (let i = 1; i <= last_page; i++) {
                    if (i > min_board_page && i <= max_board_page) {
                        if (board_page == i) {
                            insertPagingData += "" +
                                "<span class=\"on\">" +
                                "   <a>" + i + "</a>" +
                                "</span>"+
                                "";
                        } else {
                            insertPagingData += "" +
                                "<span>" +
                                "   <a onclick=\"reserveList(\'" + i + "\');\">" + i + "</a>" +
                                "</span>" +
                                "";
                        }
                    }
                }

                if (board_page < last_page - (res.data.count / list_range % page_range) && last_page > page_range) {
                    if ( res.data.count >= 1) {
                        insertPagingData += "" +
                            "<a onclick=\"reserveList(\'" + next_board_page + "\');\">" +
                            "   <img src=\"<?=ST_BTN_URL?>/btn_root05_next_paging01.png\" alt=\"다음페이징보기\" class=\"next\"/>" +
                            "</a>" +
                            "<a onclick=\"reserveList(\'" + last_page + "\');\">" +
                            "   <img src=\"<?=ST_BTN_URL?>/btn_root05_next_paging02.png\" alt=\"마지막페이지\" class=\"next\"/>" +
                            "</a>";

                    }
                }

                pagingListID.html(insertPagingData);

            })
            .catch((err) => {
                console.log(err);
            });
    }

    function reserveView(seq, data = false){
        // 뷰용
        let dataActive = "";
        let dataListID = $('#reserve_view');
        let dataURL = '<?=BACKEND_PAGE2?>/reservations/with/counsel/seq/' + seq;
        let insertData = "";

        if (data !== false) {
            dataURL = '<?=BACKEND_PAGE2?>/reservations/with/counsel/seq/' + seq + '/hashedPass/' + data;
        }

        // 초기화
        dataListID.html(insertData);

        // 결과
        axios
            .get(dataURL, {
                headers: {
                    accept: 'application/json'
                }
            })
            .then((res) => {
                // 세부 정보 가져오기
                dataActive = res.data;

                // 답변 체크
                let replyCheck =  res.data.hasCounsel;
                let replyActive = "";
                if(replyCheck){
                    replyActive = res.data.counsel;
                }

                // 이름 암호화
                let nameHidden = "";
                nameHidden = dataActive.userName.substr(0,1) + "<span class=\"ic_hidden\"></span>" + dataActive.userName.substr(2,dataActive.userName.length);
                insertData += "" +
                    "<span id=\"view_bar\" class=\"view_bar\">" +
                    "   <div class=\"bar_menu\">" +
                    "       <div class=\"menu_title\">" +
                    "          <span class=\"ic_color6_1";
                insertData += "" +
                    "           \"></span>의료진 상담";
                insertData += "" +
                    "       </div>" +
                    "   </div>" +
                    "</span>" +
                    "<div class=\"view_text\">";
                insertData += "<div class=\"question\">" +
                    "   <h3 class=\"text_title \"> Q. " +  dataActive.subject +
                    "   </h3>" +
                    "   <div class=\"text_line\"></div>" +
                    "   <p class=\"text_data\">" +
                    "       <span class=\"data_name\"> " + nameHidden + "</span>" +
                    "       <span class=\"data_bar\"></span>"+
                    "       <span class=\"data_date\"> " + dataActive.updatedAt.substr(0, 10) + "</span>" +
                    "       <span class=\"data_bar\"></span>"+
                    "       <span id=\"data_hit\" class=\"data_hit\">조회수 "+ dataActive.hits +"</span>" +
                    "   </p>" +
                    "   <div class=\"text_cont\">" +
                    "       <div class=\"cont_scroll\">" + dataActive.contents + "</div>";

                if(dataActive.attachments.length > 0){
                    insertData += "<div class=\"cont_attactments\">";
                    for(let i = 0; i < dataActive.attachments.length; i++){

                        let fileNameArr = dataActive.attachments[i].fileName.split('.');
                        fileNameArr[0] = fileNameArr[0].substr(0,20) + '...';

                        insertData += "<a class=\"attactment_name\" " +
                            "href=\"" + dataActive.attachments[i].blobUrl +"\" " +
                            "download=\"" + dataActive.attachments[i].fileName + "\">" +
                            "<div class=\"name_tag\">" +
                            "<input type=\"text\" class=\"tag_fileName\" value=\"" + "[" + fileNameArr[fileNameArr.length - 1] + "] " +  fileNameArr[0] + "\" />" +
                            "<span class=\"tag_fileSize\">" + formatBytes(dataActive.attachments[i].fileSizeBytes) + "</span>" +
                            "</div>" +
                            "<span class=\"name_button\"" + "</span>" +
                            "</a>";
                    }

                    insertData += "</div>";
                }

                insertData += "<p class=\"btn_center\">";

                <?php
                if ( $_SESSION['user_type'] == 'admin' || $_SESSION['user_type'] == 'manager') {
                ?>
                insertData += "" +
                    "<a onclick=\"counsel_modal_open(\'delete\',\'" + dataActive.seq + "\')\" class=\"btn_normal\" style=\"\">상담 삭제</a>";
                <?php
                }
                ?>

                insertData += "</p>";
                insertData += "</div>";


                if(replyCheck){
                    insertData += "<div class=\"answer\">" +
                        "   <h3 class=\"text_title\">A. 청맥병원에서 답변드립니다." +
                        "   </h3>" +
                        "   <div class=\"text_line\"></div>" +
                        "   <p class=\"text_data\">" +
                        "       <span class=\"data_date\">답변일: " + replyActive.createdAt.substr(0, 10) + "</span>" +
                        "   </p>" +
                        "   <div class=\"text_cont\">" +
                        "       <div class=\"cont_scroll\">" + replyActive.contents + "</div>" +
                        "   </div>";

                    <?php
                    if ( $_SESSION['user_type'] == 'admin' || $_SESSION['user_type'] == 'manager') {
                    ?>
                        insertData += "" +
                            "       <p class=\"btn_center\" style=\"\">" +
                            "           <a onclick=\"counsel_modal_open(\'delete\',\'" + dataActive.seq + "\', \'";
                    if(dataActive.hasCounsel) {
                        insertData += replyActive.seq;
                    }
                    insertData += "" +
                            "\')\" class=\"btn_normal\" style=\"\">답변 삭제</a>" +
                            "       </p>" +
                            "";
                    <?php
                    }
                    ?>
                insertData += "" +
                    "</div>";
                }
                <?php
                if ( $_SESSION['user_type'] == 'admin' || $_SESSION['user_type'] == 'manager') {
                ?>

                // 답변쓰기 기능
                insertData += "" +
                    "  <div class=\"answer_write\">" +
                    "       <h2 class=\"text_title\">답변 남기기</h2>";
                insertData += "" +
                    "       </p>" +
                    "       <textarea name=\"smarteditor\" id=\"smarteditor\" class=\"smarteditor_content\" placeholder='상담에 대한 답변을 남겨주세요.' onkeyup='limitEditorString_chk(this);'></textarea>" +
                    "       <p id=\"text_check\" class=\"text_check\"></p>" ;
                insertData += "" +
                    "       <p class=\"btn_center\" style=\"\">";
                if(dataActive.hasCounsel) {
                    insertData += "           <a onclick=\"counsel_modal_open('update',\'" + dataActive.seq + "\',\'" + replyActive.seq + "\')\" class=\"btn_normal\" style=\"\">수정하기</a>";
                }else{
                    insertData += "           <a onclick=\"counsel_modal_open('save',\'" + dataActive.seq + "\',\'" + replyActive.seq + "\',\'" + dataActive.uid + "\')\" class=\"btn_normal\" style=\"\">저장하기</a>";
                }
                insertData += "" +
                    "       </p>" +
                    "   </div>";
                <?php
                }
                ?>

                dataListID.html(insertData);

                <?php
                if ( $_SESSION['user_type'] == 'admin' || $_SESSION['user_type'] == 'manager') {
                ?>
                    if(dataActive.hasCounsel){
                        $('#smarteditor').html(strip_tags(replyActive.contents,'<br><p>'));
                        $('#smarteditor').text($('#smarteditor').text().replaceAll('<br>',"\r\n"));
                        $('#smarteditor').text($('#smarteditor').text().replaceAll('<p>',""));
                        $('#smarteditor').text($('#smarteditor').text().replaceAll('</p>',"\r\n"));
                        $('#text_check').text($('#smarteditor').text().length + ' / 3000');
                    }else{
                        $('#smarteditor').html();
                        $('#text_check').text('0 / 3000');
                    }
                <?php
                }
                ?>

                // 조회수 올리기
                dataURL = "<?=BACKEND_PAGE2?>/reservations/increase/hit";
                const data = {
                    seq: seq,
                };
                axios
                    .put(dataURL, data, {
                        headers: {
                            accept: 'application/json'
                        }
                    })
                    .then((res) => {
                        $('#data_hit').html('조회수 ' + (dataActive.hits + 1));
                        $('#counseling_hit_'+ seq).html(dataActive.hits + 1);
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            })
            .catch((err) => {
                console.log(err);
                alt_title.innerText="상담비밀번호 확인창";

                switch(err.response.status){
                    case 401:
                        alt_msg[1].innerHTML = "비밀번호가 틀렸습니다.<br>입력하신 정보를 다시 한번 확인해 주세요.";
                        break;
                    default:
                        alt_msg[1].innerHTML = "인증서버에 문제가 있습니다.<br> 계속 문제시 문의 부탁드립니다!";
                }

                alt_modal.style.display = 'block';


                alt_close.onclick = function() {
                    alt_modal.style.display = 'none';
                    reserve_close('reserve_view');
                }
                alt_ok.onclick = function() {
                    alt_modal.style.display = 'none';
                    reserve_close('reserve_view');
                };
                alt_check.onclick = function() {
                    alt_modal.style.display = 'none';
                    reserve_close('reserve_view');
                };
                alt_cancel.onclick = function() {
                    alt_modal.style.display = 'none';
                    reserve_close('reserve_view');
                };

            });
    }

    function reserveChk(seq, data){

        reserve_modal_open('reserve_view', seq, data);

    }

    function reserveWrite(seq){

        // 뷰용
        let dataActive = "";
        let dataListID = $('#reserve_book_view');
        let dataURL = '<?=BACKEND_PAGE?>/Boards/' + forum_id + '?pageSize=4&pageIndex=0';
        let insertData = "";

        // 초기화
        dataListID.html(insertData);

        // 결과
        axios
            .get(dataURL, {
                headers: {
                    accept: 'application/json'
                }
            })
            .then((res) => {

                // 세부 정보 가져오기
                dataActive = res.data.data;

                //forum_id 요약
                let forumNum = 1;
                switch(forum_id){
                    case 'notice':
                        forumNum = 1;
                        break;
                    case 'news':
                        forumNum = 2;
                        break;
                    case 'media':
                        forumNum = 3;
                        break;
                    case 'contribution':
                        forumNum = 4;
                        break;
                }

                // 포럼넘버 확인하기
                let checkNum = 4;
                if(res.data.count < 4){
                    checkNum = res.data.count;
                }



                // 내용 채워 넣기
                insertData += "" +
                    "               <div class=\"bb-item\">" +
                    "                    <div class=\"open_book_left bg_list_left_" + forumNum + "\"></div>" +
                    "                    <div class=\"open_book_right bg_list_right_" + forumNum + "\">" +
                    "                        <div class=\"bb-num\">" +
                    "                            총 <strong>" + res.data.count + "</strong>개의 글이 있습니다." +
                    "                        </div>" +
                    "";


                // 최근글 최대 4개만 보여주기
                if(checkNum > 0) {
                    for (let i = 0; i < checkNum; i++) {

                        // 글자 나누기
                        let titleSplit = dataActive[i].subject.split(']');

                        if(titleSplit[0] != dataActive[i].subject){
                            titleSplit[0] = titleSplit[0].substr(1,titleSplit[1].length);
                            titleSplit[0] = titleSplit[0].replace('환자님','');
                            titleSplit[0] = titleSplit[0].replace(' 환자님','');
                            titleSplit[1] = titleSplit[1].substr(0,titleSplit[1].length);
                        }else{
                            titleSplit[0] = "부산청맥병원";
                            titleSplit[1] = dataActive[i].subject;
                        }

                        insertData += "" +
                            "<div class=\"notiBox\">" +
                            "    <div class=\"box transition\">" +
                            "        <div class=\"cont\">" +
                            "            <span class=\"thumbnail\">" +
                            "                <a onclick=\"reserve_root_close('reserve_book_view');reserve_modal_open('reserve_view','" + dataActive[i].seq +"')\">" +
                            "                    <img src=\"" + dataActive[i].thumbnailUrl + "\" onerror=\"this.src='<?=ST_COMMON_URL?>/img_root05_thumb_no.gif'\">" +
                            "                    <span class=\"open_book_mark bg_" + forumNum +"\">" + i + "</span>" +
                            "                </a>" +
                            "            </span>" +
                            "            <p class=\"s_data\">" +
                            "                <h2>" +
                            "                    <span class=\"open_book_label bg_" + forumNum + "\">" +
                            "                        " + "부산청맥병원" + "" +
                            "                    </span>" +
                            "                    <br>" +
                            "                    <a onclick=\"reserve_root_close('reserve_book_view');reserve_modal_open('reserve_view','" + dataActive[i].seq +"')\">" +
                            "                        " + titleSplit[1] + "" +
                            "                    </a>" +
                            "                </h2>" +
                            "            </p>" +
                            "        </div>" +
                            "    </div>" +
                            "</div>" +
                            "";
                    }
                }

                insertData += "" +
                    "                    </div>" +
                    "";

                insertData += "" +
                    "                        <button class=\"bg_0 border_" + forumNum + " color_" + forumNum + " effect_" + forumNum + " jt_btn secondary\"" +
                    "                                onclick=\"location.href='/05/0" + (forumNum + 1) + ".php'\">" +
                    "                            <span class=\"open_btn_font\">공지사항 보러가기</span><span class=\"move_leftRight arrow_3_" + forumNum + "\"></span>" +
                    "                        </button>" +
                    "               </div>";
                "";

                dataListID.html(insertData);

            })
            .catch((err) => {
                console.log(err);
            });
    }

    /*  s: 2021/08/17 lbj: 의료진 상담에 사용할 기능 추가(닫기 및 초기화 함수) */
    function insertCounsel(){
        let counsel_radio = $('#counseling input[name=post_id]:checked').val();
        let counsel_passwd = $('#counseling input[name=post_passwd]').val();
        let counsel_title = $('#counseling input[name=post_title]').val();
        let counsel_username = $('#counseling input[name=post_username]').val();
        let counsel_usertel = $('#counseling input[name=post_usertel]').val();
        let counsel_content = $('#counseling textarea[name=post_content]').val();
        counsel_content = counsel_content.replace(/\n/g, "<br>");

        if(counsel_radio == 2){
            counsel_radio = false;
        }else{
            counsel_radio = true;
        }

        $.ajax({
            url: "/ajax/ajax_chk.php",
            type: "POST",
            data: {
                content_passwd: counsel_passwd
            },
            success: function (data) {
                // NOTE: 비밀번호가 empty 로 입력됬을 경우, DTO 에 undefined를 적용
                counsel_passwd = data === 'd41d8cd98f00b204e9800998ecf8427e' ? undefined : data;

                let connsel_attachments = document.getElementById('m_process_input_file_multiple');
                let target;

                if(connsel_attachments.files.length > 0){

                    let file = connsel_attachments.files[0];
                    const formData = new FormData();
                    formData.append('file', file);

                    axios.post('<?=BACKEND_PAGE2?>/upload/attachment/counsel',  formData,  {
                        headers: {
                            'Content-Type': 'multipart/form-data',
                        }
                    })
                        .then((res) => {
                            if(connsel_attachments.files.length > 1){
                                let file1 = connsel_attachments.files[1];
                                const formData1 = new FormData();
                                formData1.append('file', file1);

                                axios.post('<?=BACKEND_PAGE2?>/upload/attachment/counsel',  formData1,  {
                                    headers: {
                                        'Content-Type': 'multipart/form-data',
                                    }
                                })
                                .then((res1) => {
                                    if(connsel_attachments.files.length > 2){
                                        let file2 = connsel_attachments.files[2];
                                        const formData2 = new FormData();
                                        formData2.append('file', file2);

                                        axios.post('<?=BACKEND_PAGE2?>/upload/attachment/counsel',  formData2,  {
                                            headers: {
                                                'Content-Type': 'multipart/form-data',
                                            }
                                        })
                                        .then((res2) => {

                                            target = {
                                                "subject": counsel_title,
                                                "userName": counsel_username,
                                                "userHP": counsel_usertel,
                                                "contents": counsel_content,
                                                "isPublic": counsel_radio,
                                                "password": counsel_passwd,
                                                "attachments": [
                                                    {
                                                        "fileName": res.data.fileName,
                                                        "blobUrl": res.data.blobUrl,
                                                        "fileSizeBytes": res.data.fileSizeBytes,
                                                    },
                                                    {
                                                        "fileName": res1.data.fileName,
                                                        "blobUrl": res1.data.blobUrl,
                                                        "fileSizeBytes": res1.data.fileSizeBytes,
                                                    },
                                                    {
                                                        "fileName": res2.data.fileName,
                                                        "blobUrl": res2.data.blobUrl,
                                                        "fileSizeBytes": res2.data.fileSizeBytes,
                                                    },
                                                ],
                                            };
                                            m_reserveWriteSubmit(target);
                                        })
                                        .catch((err) => {
                                            console.log(err);
                                            m_filelist_menu_alert("파일 업로드가 제대로 되지 않았습니다.")
                                        });

                                    }else{
                                        target = {
                                            "subject": counsel_title,
                                            "userName": counsel_username,
                                            "userHP": counsel_usertel,
                                            "contents": counsel_content,
                                            "isPublic": counsel_radio,
                                            "password": counsel_passwd,
                                            "attachments": [
                                                {
                                                    "fileName": res.data.fileName,
                                                    "blobUrl": res.data.blobUrl,
                                                    "fileSizeBytes": res.data.fileSizeBytes,
                                                },
                                                {
                                                    "fileName": res1.data.fileName,
                                                    "blobUrl": res1.data.blobUrl,
                                                    "fileSizeBytes": res1.data.fileSizeBytes,
                                                },
                                            ],
                                        };
                                        m_reserveWriteSubmit(target);
                                    }
                                })
                                .catch((err) => {
                                    console.log(err);
                                    m_filelist_menu_alert("파일 업로드가 제대로 되지 않았습니다.")
                                });
                            }else{
                                target = {
                                    "subject": counsel_title,
                                    "userName": counsel_username,
                                    "userHP": counsel_usertel,
                                    "contents": counsel_content,
                                    "isPublic": counsel_radio,
                                    "password": counsel_passwd,
                                    "attachments": [
                                        {
                                            "fileName": res.data.fileName,
                                            "blobUrl": res.data.blobUrl,
                                            "fileSizeBytes": res.data.fileSizeBytes,
                                        },
                                    ],
                                };
                                m_reserveWriteSubmit(target);
                            }
                        })
                        .catch((err) => {
                            console.log(err);
                            m_filelist_menu_alert("파일 업로드가 제대로 되지 않았습니다.")
                        });

                }else{
                    target = {
                        "subject": counsel_title,
                        "userName": counsel_username,
                        "userHP": counsel_usertel,
                        "contents": counsel_content,
                        "isPublic": counsel_radio,
                        "password": counsel_passwd
                    };

                    m_reserveWriteSubmit(target);
                }

            }, error: function (err) {
                console.log(err);
            }
        });
    }

    function insertPCCounsel(){

        let counsel_radio = $('#reserve_write_modal_wrap .counselPC_radio:checked').val();
        let counsel_passwd = $('#reserve_write_modal_wrap #counselPC_passwd').val();
        let counsel_title = $('#reserve_write_modal_wrap #counselPC_text').val();
        let counsel_username = $('#reserve_write_modal_wrap #counselPC_input1').val();
        let counsel_usertel = $('#reserve_write_modal_wrap #counselPC_input2').val();
        let counsel_content = $('#reserve_write_modal_wrap #counselPC_content').val();
        counsel_content = counsel_content.replace(/\n/g, "<br>");

        $.ajax({
            url: "/ajax/ajax_chk.php",
            type: "POST",
            data: {
                content_passwd: counsel_passwd
            },
            success: function (data) {

                // NOTE: 비밀번호가 empty 로 입력됬을 경우, DTO 에 undefined를 적용
                counsel_passwd = data === 'd41d8cd98f00b204e9800998ecf8427e' ? undefined : data;

                if(counsel_passwd == 'd41d8cd98f00b204e9800998ecf8427e'){
                    consel_passwd = '';
                }

                // isPublic true
                let isPublic = true;
                if(counsel_radio == 2){
                    isPublic = false;
                }

                let connsel_attachments = document.getElementById('process_input_file_multiple');
                let target;


                if(connsel_attachments.files.length > 0){

                    let file = connsel_attachments.files[0];
                    const formData = new FormData();
                    formData.append('file', file);

                    axios.post('<?=BACKEND_PAGE2?>/upload/attachment/counsel',  formData,  {
                        headers: {
                            'Content-Type': 'multipart/form-data',
                        }
                    })
                        .then((res) => {
                            if(connsel_attachments.files.length > 1){
                                let file1 = connsel_attachments.files[1];
                                const formData1 = new FormData();
                                formData1.append('file', file1);

                                axios.post('<?=BACKEND_PAGE2?>/upload/attachment/counsel',  formData1,  {
                                    headers: {
                                        'Content-Type': 'multipart/form-data',
                                    }
                                })
                                    .then((res1) => {
                                        if(connsel_attachments.files.length > 2){
                                            let file2 = connsel_attachments.files[2];
                                            const formData2 = new FormData();
                                            formData2.append('file', file2);

                                            axios.post('<?=BACKEND_PAGE2?>/upload/attachment/counsel',  formData2,  {
                                                headers: {
                                                    'Content-Type': 'multipart/form-data',
                                                }
                                            })
                                                .then((res2) => {

                                                    target = {
                                                        "subject": counsel_title,
                                                        "userName": counsel_username,
                                                        "userHP": counsel_usertel,
                                                        "contents": counsel_content,
                                                        "isPublic": counsel_radio,
                                                        "password": counsel_passwd,
                                                        "attachments": [
                                                            {
                                                                "fileName": res.data.fileName,
                                                                "blobUrl": res.data.blobUrl,
                                                                "fileSizeBytes": res.data.fileSizeBytes,
                                                            },
                                                            {
                                                                "fileName": res1.data.fileName,
                                                                "blobUrl": res1.data.blobUrl,
                                                                "fileSizeBytes": res1.data.fileSizeBytes,
                                                            },
                                                            {
                                                                "fileName": res2.data.fileName,
                                                                "blobUrl": res2.data.blobUrl,
                                                                "fileSizeBytes": res2.data.fileSizeBytes,
                                                            },
                                                        ],
                                                    };
                                                    reserveWriteSubmit(target);
                                                })
                                                .catch((err) => {
                                                    console.log(err);
                                                    filelist_menu_alert("파일 업로드가 제대로 되지 않았습니다.")
                                                });

                                        }else{
                                            target = {
                                                "subject": counsel_title,
                                                "userName": counsel_username,
                                                "userHP": counsel_usertel,
                                                "contents": counsel_content,
                                                "isPublic": counsel_radio,
                                                "password": counsel_passwd,
                                                "attachments": [
                                                    {
                                                        "fileName": res.data.fileName,
                                                        "blobUrl": res.data.blobUrl,
                                                        "fileSizeBytes": res.data.fileSizeBytes,
                                                    },
                                                    {
                                                        "fileName": res1.data.fileName,
                                                        "blobUrl": res1.data.blobUrl,
                                                        "fileSizeBytes": res1.data.fileSizeBytes,
                                                    },
                                                ],
                                            };
                                            reserveWriteSubmit(target);
                                        }
                                    })
                                    .catch((err) => {
                                        console.log(err);
                                        filelist_menu_alert("파일 업로드가 제대로 되지 않았습니다.")
                                    });
                            }else{
                                target = {
                                    "subject": counsel_title,
                                    "userName": counsel_username,
                                    "userHP": counsel_usertel,
                                    "contents": counsel_content,
                                    "isPublic": counsel_radio,
                                    "password": counsel_passwd,
                                    "attachments": [
                                        {
                                            "fileName": res.data.fileName,
                                            "blobUrl": res.data.blobUrl,
                                            "fileSizeBytes": res.data.fileSizeBytes,
                                        },
                                    ],
                                };
                                reserveWriteSubmit(target);
                            }
                        })
                        .catch((err) => {
                            console.log(err);
                            filelist_menu_alert("파일 업로드가 제대로 되지 않았습니다.")
                        });

                }else{
                    target = {
                        "subject": counsel_title,
                        "userName": counsel_username,
                        "userHP": counsel_usertel,
                        "contents": counsel_content,
                        "isPublic": counsel_radio,
                        "password": counsel_passwd
                    };

                    reserveWriteSubmit(target);
                }


            }, error: function (err) {
                console.log(err);
            }
        });

    }

    function board_delete(seq) {

        let target = {
            "seq": seq,
        };

        axios
            .delete('<?=BACKEND_PAGE2?>/reservations', {
                headers: {
                    accept: 'application/json',
                    'Content-Type': 'application/json',
                },
                data: target
            })
            .then(() => {

                alt1_title.innerText="상담 관리창";
                alt_msg[3].innerHTML = "상담 글 전체가 삭제되었습니다.";
                alt1_modal.style.display = 'block';

                let chk_modal = document.getElementById('chk_modal');
                let chk_modal1 = document.getElementById('chk_modal1');

                alt1_close.onclick = function() {
                    chk_modal.style.display = 'none';
                    alt_modal.style.display = 'none';
                    alt1_modal.style.display = 'none';
                    reserve_close('reserve_view');
                    reserveList(1);
                }

                alt1_check.onclick = function() {
                    chk_modal1.style.display = 'none';
                    alt_modal.style.display = 'none';
                    alt1_modal.style.display = 'none';
                    reserve_close('reserve_view');
                    reserveList(1);
                };
            })
            .catch((err) => {
                console.log(err);

                alt_title.innerText="상담 관리창";
                alt_msg[1].innerHTML = "답변기능서버에 문제가 있습니다.<br> 계속 문제시 문의 부탁드립니다!";
                alt_modal.style.display = 'block';

                let chk_modal1 = document.getElementById('chk_modal1');

                alt_close.onclick = function() {
                    chk_modal1.style.display = 'none';
                    alt_modal.style.display = 'none';
                }
                alt_check.onclick = function() {
                    chk_modal1.style.display = 'none';
                    alt_modal.style.display = 'none';
                };
            });

    }

    function answer_delete(board_seq, answer_seq) {

        let target = {
            "seq": answer_seq,
        };

        axios
            .delete('<?=BACKEND_PAGE2?>/counsels', {
                headers: {
                    accept: 'application/json',
                    'Content-Type': 'application/json',
                },
                data: target
            })
            .then((res) => {

                alt1_title.innerText="상담 관리창";
                alt_msg[3].innerHTML = "상담 답변이 삭제되었습니다.";
                alt1_modal.style.display = 'block';

                let chk_modal1 = document.getElementById('chk_modal1');
                let chk_modal = document.getElementById('chk_modal');

                alt1_close.onclick = function() {
                    chk_modal.style.display = 'none';
                    alt_modal.style.display = 'none';
                    alt1_modal.style.display = 'none';
                    reserve_modal_open('reserve_view', board_seq);
                    reserveList(1);
                }
                alt1_check.onclick = function() {
                    chk_modal1.style.display = 'none';
                    alt_modal.style.display = 'none';
                    alt1_modal.style.display = 'none';
                    reserve_modal_open('reserve_view', board_seq);
                    reserveList(1);
                };
            })
            .catch((err) => {
                console.log(err);

                alt_title.innerText="상담 관리창";
                alt_msg[1].innerHTML = "답변기능서버에 문제가 있습니다.<br> 계속 문제시 문의 부탁드립니다!";
                alt_modal.style.display = 'block';

                let alt_check = document.getElementById("alt_check");

                alt_close.onclick = function() {
                    chk_modal1.style.display = 'none';
                    alt_modal.style.display = 'none';
                }
                alt_check.onclick = function() {
                    chk_modal1.style.display = 'none';
                    alt_modal.style.display = 'none';
                };
            });
    }

    function answer_save(board_seq, uid, contents, adminSeq) {

        let target = {
            "uid": uid,
            "contents": contents,
            "adminSeq": adminSeq
        };

        axios
            .post('<?=BACKEND_PAGE2?>/counsels', target, {
                headers: {
                    accept: 'application/json',
                },
                data: target
            })
            .then(() => {

                alt1_title.innerText="상담 관리창";
                alt_msg[3].innerHTML = "상담 답변이 등록되었습니다.";
                alt1_modal.style.display = 'block';

                let chk_modal = document.getElementById('chk_modal');

                alt1_close.onclick = function() {
                    chk_modal.style.display = 'none';
                    alt_modal.style.display = 'none';
                    alt1_modal.style.display = 'none';
                    reserve_modal_open('reserve_view', board_seq);
                    reserveList(1);
                }
                alt1_check.onclick = function() {
                    chk_modal.style.display = 'none';
                    alt_modal.style.display = 'none';
                    alt1_modal.style.display = 'none';
                    reserve_modal_open('reserve_view', board_seq);
                    reserveList(1);
                };
            })
            .catch((err) => {
                console.log(err);

                alt_title.innerText="상담 관리창";
                alt_msg[1].innerHTML = "답변기능서버에 문제가 있습니다.<br> 계속 문제시 문의 부탁드립니다!";
                alt_modal.style.display = 'block';

                let chk_modal1 = document.getElementById("chk_modal1");

                alt_close.onclick = function() {
                    chk_modal1.style.display = 'none';
                    alt_modal.style.display = 'none';
                }
                alt_check.onclick = function() {
                    chk_modal1.style.display = 'none';
                    alt_modal.style.display = 'none';
                };
            });
    }

    function answer_update(board_seq, answer_seq, contents) {
        let target = {
            "seq": answer_seq,
            "contents": contents,
        };

        axios
            .put('<?=BACKEND_PAGE2?>/counsels', target, {
                headers: {
                    accept: 'application/json',
                },
                data: target
            })
            .then(() => {

                alt1_title.innerText="상담 관리창";
                alt_msg[3].innerHTML = "상담 답변이 수정되었습니다.";
                alt1_modal.style.display = 'block';

                let chk_modal = document.getElementById("chk_modal");
                let chk_modal1 = document.getElementById("chk_modal1");

                alt1_close.onclick = function() {
                    chk_modal.style.display = 'none';
                    alt_modal.style.display = 'none';
                    alt1_modal.style.display = 'none';
                    reserve_modal_open('reserve_view', board_seq);
                }
                alt1_check.onclick = function() {
                    chk_modal1.style.display = 'none';
                    alt_modal.style.display = 'none';
                    alt1_modal.style.display = 'none';
                    reserve_modal_open('reserve_view', board_seq);
                };
            })
            .catch((err) => {
                console.log(err);

                alt_title.innerText="상담 관리창";
                alt_msg[1].innerHTML = "답변기능서버에 문제가 있습니다.<br> 계속 문제시 문의 부탁드립니다!";
                alt_modal.style.display = 'block';

                alt_close.onclick = function() {
                    chk_modal1.style.display = 'none';
                    alt_modal.style.display = 'none';
                }
                alt_check.onclick = function() {
                    chk_modal1.style.display = 'none';
                    alt_modal.style.display = 'none';
                };
            });
    }

    function pw_chk(seq) {
        let result = "";
        let content_passwd = document.getElementById('pw_password').value;
        if (!content_passwd || content_passwd === '') {
            modal_wrap.style.display = 'none';
            modal_counseling.style.display = 'none';
            alt_title.innerText = "비밀번호 확인";

            alt_check.onclick = function() {
                alt_modal.style.display = 'none';
            };

            alt_msg[1].innerHTML = "게시판의 비밀번호를 입력해 주세요!";
            alt_modal.style.display = 'block';
            return;
        }

        $.ajax({
            url: "/ajax/ajax_chk.php",
            type: "POST",
            data: {
                content_passwd: content_passwd
            },
            success: function (data) {
                result = data;

                passwd_close();

                reserveChk(seq, data);

            }, error: function (err) {
                console.log(err);
            }
        });
    }

    function write_chk(url) {
        goClose(url);
    }

    function limitEditorString_chk(obj) {
        const maxString = 3000; //최대 3000자
        let numCheck = obj.value.length;
        if(numCheck > maxString){

            alt_title.innerText="글자 관리창";
            alt_msg[1].innerHTML = "제한된 글자수를 초과하셨습니다.<br> 지우고 다시 입력해주세요.";
            alt_modal.style.display = 'block';

            alt_close.onclick = function() {
                document.getElementById('alt_modal').style.display = 'none';
            }
            alt_check.onclick = function() {
                document.getElementById('alt_modal').style.display = 'none';
            };

            return false;
        }else{
            $('#text_check').text(numCheck + "/ 3000");
        }
    }

    function goCounselSave(num){

        // 1. 변경할값 매칭 하기
        let counsel_radio;
        let counsel_passwd;
        let counsel_title;
        let counsel_username;
        let counsel_usertel;
        let counsel_content;
        let counsel_type;
        let counsel_private_check = $("input:checkbox[name=privacy_chk]").is(":checked");

        switch(num){
            // 글쓰기
            case 1:
                counsel_radio = $('#counseling input[name=post_id]:checked').val();
                counsel_passwd = $('#counseling input[name=post_passwd]').val();
                counsel_title = $('#counseling input[name=post_title]').val();
                counsel_username = $('#counseling input[name=post_username]').val();
                counsel_usertel = $('#counseling input[name=post_usertel]').val();
                counsel_content = $('#counseling textarea[name=post_content]').val();
                alt_title.innerText = "의료진 상담 문의";
                break;
            // 전화상담
            case 2:
                counsel_username = $('#counseling #tel input[name=m_inputbox1_input').val();
                counsel_usertel = $('#counseling #tel  input[name=m_inputbox2_input]').val();
                counsel_type = $('#counseling #tel input[name=m_selectbox_input]').val();
                alt_title.innerText = "전화 상담 문의";
                break;
        }


        // 2. 조건 확인 (check false로 오류 확인)
        let check = true;

        switch(num){
            case 1:
                if (counsel_title == ''){
                    alt_msg[1].innerHTML = "제목을 입력해 주세요.";
                    alt_modal.style.display = 'block';
                    check = false;
                    $('input[name=post_title]').focus();
                    return false;
                }

                if (counsel_radio == '2' && counsel_passwd.length < 4){
                    alt_msg[1].innerHTML = "비공개시 비밀번호를 4자리이상 입력해 주세요.";
                    alt_modal.style.display = 'block';
                    check = false;
                    $('input[name=post_passwd]').focus();
                    return false;
                }

                if (counsel_username == ''){
                    alt_msg[1].innerHTML = "성함을 입력해 주세요.";
                    alt_modal.style.display = 'block';
                    check = false;
                    $('input[name=post_username]').focus();
                    return false;
                }

                if (counsel_usertel == ''){
                    alt_msg[1].innerHTML = "연락처를 입력해 주세요.";
                    alt_modal.style.display = 'block';
                    check = false;
                    $('input[name=post_usertel]').focus();
                    return false;
                }

                reg = /^01([0|1|6|7|8|9]?)-?([0-9]{3,4})-?([0-9]{4})$/;

                if(!reg.test(counsel_usertel)){
                    alt_msg[1].innerHTML = "휴대폰 번호는 '01X-XXX-XXXX' 또는 '01X-XXXX-XXXX' 으로 구성해야합니다.";
                    alt_modal.style.display = 'block';
                    check = false;
                    $('input[name=post_usertel]').focus();
                    return false;
                }

                if( counsel_content == "" ){
                    alt_msg[1].innerHTML = "상담내용을 입력해주세요";
                    alt_modal.style.display = 'block';
                    check = false;
                    $('textarea[name=post_id]').focus();
                    return false
                }

                break;
            case 2:
                if( counsel_type == "" ){
                    alt_msg[1].innerHTML = "상담내용을 선택해주세요";
                    alt_modal.style.display = 'block';
                    check = false;
                    $('#counseling #tel input[name=m_selectbox_input').focus();
                    return false
                }

                if (counsel_username == ''){
                    alt_msg[1].innerHTML = "성함을 입력해 주세요.";
                    alt_modal.style.display = 'block';
                    check = false;
                    $('#counseling #tel input[name=m_inputbox_input1').focus();
                    return false;
                }

                if (counsel_usertel == ''){
                    alt_msg[1].innerHTML = "연락처를 입력해 주세요.";
                    alt_modal.style.display = 'block';
                    check = false;
                    $('#counseling #tel input[name=m_inputbox_input2').focus();
                    return false;
                }

                reg = /^01([0|1|6|7|8|9]?)-?([0-9]{3,4})-?([0-9]{4})$/;

                if(!reg.test(counsel_usertel)){
                    alt_msg[1].innerHTML = "휴대폰 번호는 '01X-XXX-XXXX' 또는 '01X-XXXX-XXXX' 으로 구성해야합니다.";
                    alt_modal.style.display = 'block';
                    check = false;
                    $('#counseling #tel input[name=m_inputbox_input2').focus();
                    return false;
                }

                break;
        }

        if (counsel_private_check == false) {
            alt_msg[1].innerHTML = "개인정보 수집 및 이용 방침에 동의해 주세요.";
            alt_modal.style.display = 'block';
            check = false;
            return false
        }

        if(check){
            alt_complate.style.display = 'block';
            alt_fail.style.display = 'none';
            alt_check.style.display = 'none';
            alt_confirm.style.display = 'block';

            switch(num) {
                // 글쓰기
                case 1:
                    alt_msg[0].innerHTML = "의료진 상담문의를 하시겠습니까?";
                    alt_ok.onclick = function() {
                        alt_modal.style.display = 'none';
                        alt_complate.style.display = 'none';
                        alt_fail.style.display = 'block';
                        alt_check.style.display = 'block';
                        alt_confirm.style.display = 'none';
                        insertCounsel();
                    };
                    break;
                // 전화상담
                case 2:
                    alt_msg[0].innerHTML = "전화 상담문의를 하시겠습니까?";
                    alt_ok.onclick = function() {
                        alt_modal.style.display = 'none';
                        alt_complate.style.display = 'none';
                        alt_fail.style.display = 'block';
                        alt_check.style.display = 'block';
                        alt_confirm.style.display = 'none';
                        reserve_tel_submit(counsel_username, counsel_usertel, counsel_type, true);
                    };
                    break;
            }

            alt_cancel.onclick = function() {
                alt_modal.style.display = 'none';
                alt_complate.style.display = 'none';
                alt_fail.style.display = 'block';
                alt_check.style.display = 'block';
                alt_confirm.style.display = 'none';
            };

            alt_modal.style.display = 'block';

            return false;
        }

        return false;
    }

    function goMobileClose(){

        alt_complate.style.display = 'block';
        alt_fail.style.display = 'none';
        alt_check.style.display = 'none';
        alt_confirm.style.display = 'block';
        alt_title.innerText = "창 닫기";

        alt_msg[0].innerHTML = "<div>의료진 상담문의 창이 사라집니다.</div><div>창을 닫으시겠습니까?</div><div style='font-size: 14px;color: #777777;margin-top:10px;'>* 현재 작성된 내용은 삭제됩니다.</div>";

        alt_ok.onclick = function() {

            alt_modal.style.display = 'none';
            alt_complate.style.display = 'none';
            alt_fail.style.display = 'block';
            alt_check.style.display = 'block';
            alt_confirm.style.display = 'none';
            goCounselClear();
            $('#counseling').slideUp();

        };

        alt_cancel.onclick = function() {
            alt_modal.style.display = 'none';
            alt_complate.style.display = 'none';
            alt_fail.style.display = 'block';
            alt_check.style.display = 'block';
            alt_confirm.style.display = 'none';
        };

        alt_modal.style.display = 'block';

        return false;
    }

    let checkReserveScroll = $(document).scrollTop();

    function reserve_close(obj){
        let modal_wrap = document.getElementById('reserve_modal_wrap');
        let modal_obj = document.getElementById(obj);

        modal_wrap.classList.remove('on');
        $('html, body').css({'overflow': '', 'height': ''});
        window.scrollTo(0,checkReserveScroll);

        setTimeout(function() {
            modal_wrap.style.display = 'none';
            modal_obj.style.display = 'none';
        }, 300);
    }

    function reserve_modal_open(obj, seq , data = false) {
        let modal_wrap = document.getElementById('reserve_modal_wrap');
        let modal_close = document.getElementById("reserve_close");
        let modal_obj = document.getElementById(obj);

        if( modal_wrap.style.display == 'block'){

            modal_wrap.classList.remove('on');
            modal_wrap.style.display = 'none';
            modal_obj.style.display = 'none';

            setTimeout(function() {
                modal_wrap.style.display = 'block';
                modal_obj.style.display = 'block';
            }, 100);


        }else{
            modal_wrap.style.display = 'block';
            modal_obj.style.display = 'block';
        }

        setTimeout(function() {
            modal_wrap.classList.add('on');
            reserveView(seq, data);
        }, 300);


        modal_close.onclick = function() {
            reserve_close(obj);
        };

        window.onclick = function(event) {
            if (event.target == modal_wrap) {
                reserve_close(obj);
            }
        }

        // 스크롤 기능 막기
        checkReserveScroll = $(document).scrollTop();
        $('html, body').css({'overflow': 'hidden', 'height': '100%'});
        $('#reserve_modal_wrap').on('scroll touchmove mousewheel', function(event) {
            if (event.target == modal_wrap) {
                event.preventDefault();
                event.stopPropagation();
                return false;
            }
        });
    }

    function passwd_close(){
        let modal_wrap = document.getElementById('chk_modal');
        let modal_keyup = document.getElementById('pw_password');
        let modal_result = document.getElementById('chk_result');

        modal_wrap.classList.remove('on');
        modal_wrap.style.display = 'none';
        modal_keyup.setAttribute('onkeyup','');
        modal_result.setAttribute('onclick','');
        modal_keyup.value = null;

        setTimeout(function() {
            modal_wrap.style.display = 'none';
        }, 300);
    }

    function passwd_modal_open(seq) {
        let modal_wrap = document.getElementById('chk_modal');
        let modal_close = document.getElementById('chk_close');
        let modal_keyup = document.getElementById('pw_password');
        let modal_result = document.getElementById('chk_result');

        if( modal_wrap.style.display == 'block'){

            modal_wrap.style.display = 'none';
            modal_wrap.classList.remove('on');
            modal_keyup.setAttribute('onkeyup','');
            modal_result.setAttribute('onclick','');

            setTimeout(function() {
                modal_keyup.setAttribute('onkeyup','if(window.event.keyCode==13){pw_chk(\'' + seq + '\')}');
                modal_result.setAttribute('onclick','pw_chk(\'' + seq + '\')');
                modal_wrap.style.display = 'block';

            }, 100);

        }else{
            modal_keyup.setAttribute('onkeyup','if(window.event.keyCode==13){pw_chk(\'' + seq + '\')}');
            modal_result.setAttribute('onclick','pw_chk(\'' + seq + '\')');
            modal_wrap.style.display = 'block';
        }

        modal_close.onclick = function() {
            passwd_close();
        };

        window.onclick = function(event) {
            if (event.target == modal_wrap) {
                passwd_close();
            }
        }
        $('#chk_modal').on('scroll touchmove mousewheel', function(event) {
            if (event.target == modal_wrap) {
                event.preventDefault();
                event.stopPropagation();
                return false;
            }
        });
    }

    function counsel_modal_open(obj, board_seq = '', answer_seq = '', uid = '') {

        $('#chk_modal1').css("display","block");

        let modal_title = '';
        let modal_content = '';

        //닫기 기능
        $('#close_button').css('display', 'inline-block');

        let close_button = document.getElementById('close_button');

        close_button.onclick = function() {
            $('#chk_modal1').hide();
        }

        if (obj == 'save') {
            let smarteditor = $("#smarteditor").val().replace(/\n/g, "<br>");

            if( smarteditor == "" || smarteditor == null || smarteditor == '&nbsp;'
                || smarteditor == '<p>&nbsp;</p>' || smarteditor == "<br>") {
                $('#answer_button').css('display', 'none');
                $('#board_delete').css('display', 'none');
                $('#answer_delete').css('display', 'none');

                modal_title = '내용 입력';
                modal_content = '내용을 입력해주세요.';
                document.getElementById('modal_title_top').innerText = modal_title;
                document.getElementById('modal_content').innerText = modal_content;

                return false;
            } else {
                $('#answer_button').css('display', 'inline-block');
                $('#board_delete').css('display', 'none');
                $('#answer_delete').css('display', 'none');

                let modal_board_save = document.getElementById('answer_button');

                let contents = "";
                let adminSeq = "";

                contents = smarteditor;

                adminSeq = '<?=$_SESSION['ss_seq']?>';

                if(board_seq != '' && uid != '' && contents != '' && adminSeq != '') {
                    modal_board_save.setAttribute('onclick', 'answer_save(\'' + board_seq + '\', \'' + uid + '\', \'' + contents + '\', \'' + adminSeq + '\')');
                    modal_board_save.innerText = '저장 하기';
                    modal_title = '답변 저장';
                    modal_content = '상담 답변을 저장하시겠습니까?';
                    document.getElementById('modal_title_top').innerText = modal_title;
                    document.getElementById('modal_content').innerText = modal_content;
                }else{
                    $('#answer_button').css('display', 'none');
                    $('#board_delete').css('display', 'none');
                    $('#answer_delete').css('display', 'none');

                    modal_title = '답변서버 문제';
                    modal_content = '서버에 잠시 문제가 생겼습니다. 반복될경우 요청부탁드립니다.';
                    document.getElementById('modal_title_top').innerText = modal_title;
                    document.getElementById('modal_content').innerText = modal_content;

                }


            }

        }else if(obj == 'update'){
            let smarteditor = $("#smarteditor").val().replace(/\n/g, "<br>");

            if( smarteditor == "" || smarteditor == null
                || smarteditor == '&nbsp;' || smarteditor == '<p>&nbsp;</p>' || smarteditor == "<br>") {
                $('#answer_button').css('display', 'none');
                $('#board_delete').css('display', 'none');
                $('#answer_delete').css('display', 'none');

                modal_title = '내용 입력';
                modal_content = '내용을 입력해주세요.';
                document.getElementById('modal_title_top').innerText = modal_title;
                document.getElementById('modal_content').innerText = modal_content;

                return false;
            } else {
                modal_title = '답변 수정';
                modal_content = '상담 답변을 수정하시겠습니까?';

                let modal_board_update = document.getElementById('answer_button');

                let contents = "";

                contents = smarteditor;

                if(board_seq != '' && answer_seq != '' && contents != '') {
                    modal_board_update.setAttribute('onclick', 'answer_update(\'' + board_seq + '\', \'' + answer_seq + '\', \'' + contents + '\')');
                    modal_board_update.innerText = '수정 하기';
                }else{
                    $('#answer_button').css('display', 'none');
                    $('#board_delete').css('display', 'none');
                    $('#answer_delete').css('display', 'none');

                    modal_title = '답변서버 문제';
                    modal_content = '서버에 잠시 문제가 생겼습니다. 반복될경우 요청부탁드립니다.';
                    document.getElementById('modal_title_top').innerText = modal_title;
                    document.getElementById('modal_content').innerText = modal_content;

                    return false;
                }

                $('#answer_button').css('display', 'inline-block');
                $('#board_delete').css('display', 'none');
                $('#answer_delete').css('display', 'none');

                document.getElementById('modal_title_top').innerText = modal_title;
                document.getElementById('modal_content').innerText = modal_content;
            }

        } else if (obj == 'delete') {
            let modal_board_delete = document.getElementById('board_delete');
            let modal_answer_delete = document.getElementById('answer_delete');

            if(answer_seq != ''){
                modal_answer_delete.setAttribute('onclick','answer_delete(\'' + board_seq + '\', \'' + answer_seq + '\')');
                $('#answer_button').css('display', 'none');
                $('#board_delete').css('display', 'none');
                $('#answer_delete').css('display', 'inline-block');
                modal_title = '답변 삭제';
                modal_content = '답변 내용을 삭제하시겠습니까?';
            }else{
                modal_board_delete.setAttribute('onclick', 'board_delete(\'' + board_seq + '\')');
                $('#answer_button').css('display', 'none');
                $('#board_delete').css('display', 'inline-block');
                $('#answer_delete').css('display', 'none');
                modal_title = '상담 삭제';
                modal_content = '상담 전체를 삭제하시겠습니까?';
            }

            

            document.getElementById('modal_title_top').innerText = modal_title;
            document.getElementById('modal_content').innerText = modal_content;
        }



        $('#chk_modal1').on('scroll touchmove mousewheel', function(event) {
            event.preventDefault();
            event.stopPropagation();
            return false;
        });
    }

    function reserve_write_close(){

        goClose('off');

    }

    let checkReserveWriteScroll = $(document).scrollTop();

    function reserve_write_modal_open(obj) {
        let modal_wrap = document.getElementById('reserve_write_modal_wrap');
        let modal_close = document.getElementById("reserve_write_close");
        let modal_block_counseling = document.getElementById("write_block_counseling");
        let modal_block_review = document.getElementById("write_block_review");
        let modal_obj = document.getElementById(obj);


        if( modal_wrap.style.display == 'block'){

            goClose('off');

            setTimeout(function() {
                modal_block_counseling.setAttribute('onclick','write_chk(\'/10/09.php\');');
                modal_block_review.setAttribute('onclick','write_chk(\'/05/06.php\');');
                modal_wrap.style.display = 'block';
                modal_obj.style.display = 'block';
            }, 300);

        }else{
            modal_block_counseling.setAttribute('onclick','write_chk(\'/10/09.php\');');
            modal_block_review.setAttribute('onclick','write_chk(\'/05/06.php\');');
            modal_wrap.style.display = 'block';
            modal_obj.style.display = 'block';
        }

        setTimeout(function() {
            modal_wrap.classList.add('on');
        }, 300);

        modal_close.onclick = function() {
            reserve_write_close();
        };

        window.onclick = function(event) {
            if (event.target == modal_wrap) {
                reserve_write_close();
            }
        }

        // 스크롤 기능 막기
        checkReserveWriteScroll = $(document).scrollTop();
        $('html, body').css({'overflow': 'hidden', 'height': '100%'});
        $('#reserve_write_modal_wrap').on('scroll touchmove mousewheel', function(event) {
            if (event.target == modal_wrap) {
                event.preventDefault();
                event.stopPropagation();
                return false;
            }
        });
    }

    function goCounselPCSave(num){
        // 1. 변경할값 매칭 하기
        let counsel_radio;
        let counsel_passwd;
        let counsel_title;
        let counsel_username;
        let counsel_usertel;
        let counsel_content;

        switch(num){
            // 글쓰기
            case 1:
                counsel_radio = $('#reserve_write_modal_wrap .counselPC_radio:checked').val();
                counsel_passwd = $('#reserve_write_modal_wrap #counselPC_passwd').val();
                counsel_title = $('#reserve_write_modal_wrap #counselPC_text').val();
                counsel_username = $('#reserve_write_modal_wrap #counselPC_input1').val();
                counsel_usertel = $('#reserve_write_modal_wrap #counselPC_input2').val();
                counsel_content = $('#reserve_write_modal_wrap #counselPC_content').val();
                break;
        }

        // 2. 확인 모달창 추가 설정
        switch(num){
            case 1:
                alt_title.innerText = "의료진 상담 문의";
                document.getElementById("alt_ok").onclick = function() {
                    alt_modal.style.display = 'none';
                };
                document.getElementById("alt_check").onclick = function() {
                    alt_modal.style.display = 'none';
                };
                break;
        }

        // 3. 조건 확인 (check false로 오류 확인)
        check = true;
        switch(num){
            case 1:

                if (counsel_username == ''){
                    alt_msg[1].innerHTML = "성함을 입력해 주세요.";
                    alt_modal.style.display = 'block';
                    check = false;
                    $('input[name=post_username]').focus();
                    return false;
                }

                if (counsel_usertel == ''){
                    alt_msg[1].innerHTML = "연락처를 입력해 주세요.";
                    alt_modal.style.display = 'block';
                    check = false;
                    $('input[name=post_usertel]').focus();
                    return false;
                }

                if(counsel_usertel.length < 12){
                    alt_msg[1].innerHTML = "연락처는 10자리 이상이어야합니다.";
                    alt_modal.style.display = 'block';
                    check = false;
                    $('input[name=post_usertel]').focus();
                    return false;
                }

                reg = /^01([0|1|6|7|8|9]?)-?([0-9]{3,4})-?([0-9]{4})$/;

                if(!reg.test(counsel_usertel)){
                    alt_msg[1].innerHTML = "휴대폰 번호는 '01X-XXX-XXXX' 또는 '01X-XXXX-XXXX' 으로 구성해야합니다.";
                    alt_modal.style.display = 'block';
                    check = false;
                    $('input[name=post_usertel]').focus();
                    return false;
                }

                if (counsel_radio == '2' && counsel_passwd.length < 4){
                    alt_msg[1].innerHTML = "비공개시 비밀번호를 4자리이상 입력해 주세요.";
                    alt_modal.style.display = 'block';
                    check = false;
                    $('input[name=post_passwd]').focus();
                    return false;
                }

                if (counsel_title == ''){
                    alt_msg[1].innerHTML = "상담 유형을 입력해 주세요.";
                    alt_modal.style.display = 'block';
                    check = false;
                    $('input[name=post_title]').focus();
                    return false;
                }

                if( counsel_content == "" ){
                    alt_msg[1].innerHTML = "상담을 입력해주세요";
                    alt_modal.style.display = 'block';
                    check = false;
                    $('textarea[name=post_id]').focus();
                    return false
                }

                if ($("input:checkbox[name=privacy_chk]").is(":checked") == false) {
                    alt_msg[1].innerHTML = "개인정보 수집 및 이용 방침에 동의해 주세요.";
                    alt_modal.style.display = 'block';
                    check = false;
                    return false
                }

                break;
        }

        if(check){
            alt_complate.style.display = 'block';
            alt_fail.style.display = 'none';
            alt_check.style.display = 'none';
            alt_confirm.style.display = 'block';

            switch(num) {
                // 글쓰기
                case 1:
                    alt_msg[0].innerHTML = "상담문의를 하시겠습니까?";
                    break;
            }

            alt_ok.onclick = function() {
                alt_modal.style.display = 'none';
                alt_complate.style.display = 'none';
                alt_fail.style.display = 'block';
                alt_check.style.display = 'block';
                alt_confirm.style.display = 'none';
                insertPCCounsel();
            };

            alt_cancel.onclick = function() {
                alt_modal.style.display = 'none';
                alt_complate.style.display = 'none';
                alt_fail.style.display = 'block';
                alt_check.style.display = 'block';
                alt_confirm.style.display = 'none';
            };

            alt_modal.style.display = 'block';
            return false;
        }

        return false;
    }
    function goClose(url = ''){

        $('#counsel_select').css('color','');
        $('#counsel_select').css('background','');

        alt_complate.style.display = 'block';
        alt_fail.style.display = 'none';
        alt_check.style.display = 'none';
        alt_confirm.style.display = 'block';
        alt_title.innerText = "창 닫기";

        alt_msg[0].innerHTML = "<div>이 기능을 이용하려면 창을 닫아야 합니다!</div><div>창을 닫으시겠습니까?</div><div style='font-size: 14px;margin-top: 6px;'><span style='color:#777777;'>* 현재 작성된 내용은 삭제됩니다.</span></div>";

        alt_ok.onclick = function() {

            alt_modal.style.display = 'none';
            alt_complate.style.display = 'none';
            alt_fail.style.display = 'block';
            alt_check.style.display = 'block';
            alt_confirm.style.display = 'none';

            $('html, body').css({'overflow': '', 'height': ''});
            window.scrollTo(0,checkReserveWriteScroll);

            goCounselPCClear();

            document.getElementById('modal_wrap').style.display = 'none';


            let modal_block_counseling = document.getElementById("write_block_counseling");
            let modal_block_review = document.getElementById("write_block_review");
            modal_block_counseling.setAttribute('onclick','location.href=\'/10/09.php\';');
            modal_block_review.setAttribute('onclick','location.href=\'/05/06.php\';');

            if(url != ''){
                let modal_wrap = document.getElementById('reserve_write_modal_wrap');
                if(url == 'off'){

                    modal_wrap.classList.remove('on');

                    setTimeout(function() {
                        modal_wrap.style.display = 'none';
                    }, 300);

                }else{
                    modal_wrap.style.display = 'none';
                    location.href = url;
                }
            }

        };

        alt_cancel.onclick = function() {
            alt_modal.style.display = 'none';
            alt_complate.style.display = 'none';
            alt_fail.style.display = 'block';
            alt_check.style.display = 'block';
            alt_confirm.style.display = 'none';
        };

        alt_modal.style.display = 'block';

        return false;
    }

    function goCounselPCClear(){
        let counsel_passwd = $('#reserve_write_modal_wrap #counselPC_passwd');
        let counsel_title = $('#reserve_write_modal_wrap #counselPC_text');
        let counsel_username = $('#reserve_write_modal_wrap #counselPC_input1');
        let counsel_usertel = $('#reserve_write_modal_wrap #counselPC_input2');
        let counsel_content = $('#reserve_write_modal_wrap #counselPC_content');

        $('#counsel_select').css('color','');
        $('#counsel_select').css('background','');
        $('.counselPC #counselPC_id1').prop("checked", true);

        counsel_title.val('');
        counsel_passwd.val('');
        counsel_username.val('');
        counsel_usertel.val('');
        counsel_content.val('');

        counsel_title.siblings('label').removeClass('motion');
        counsel_passwd.siblings('label').removeClass('motion');
        counsel_username.siblings('label').removeClass('motion');
        counsel_usertel.siblings('label').removeClass('motion');

        counsel_title.siblings('p').text('');
        counsel_passwd.siblings('p').text('');
        counsel_username.siblings('p').text('');
        counsel_usertel.siblings('p').text('');

        counsel_title.siblings('span').removeClass('error');
        counsel_passwd.siblings('span').removeClass('error');
        counsel_username.siblings('span').removeClass('error');
        counsel_usertel.siblings('span').removeClass('error');
        counsel_title.siblings('span').removeClass('clear');
        counsel_passwd.siblings('span').removeClass('clear');
        counsel_username.siblings('span').removeClass('clear');
        counsel_usertel.siblings('span').removeClass('clear');

        counsel_title.removeClass('error');
        counsel_passwd.removeClass('error');
        counsel_username.removeClass('error');
        counsel_usertel.removeClass('error');
        counsel_title.removeClass('clear');
        counsel_passwd.removeClass('clear');
        counsel_username.removeClass('clear');
        counsel_usertel.removeClass('clear');

        counsel_passwd.siblings('div').removeClass('clear');
        counsel_passwd.siblings('div').removeClass('error');

        $('#counselCheck3').hide();
        document.getElementById('privacyPC_checkbox').checked = false;


        $('.mini_button').removeClass('selection');
        $(".counselprocess > .full").removeClass('active');
        $(".counselprocess > .full").removeClass('complete');
        $(".counselPC_save").removeClass('allClear');

        $(".counselprocess > .full:nth-child(1)").addClass('active');
    }
    function goCounselClear(){
        // 값 초기화
        document.getElementById('counsel_select').value = 1;
        document.getElementById('counsel_text').value = "";
        document.getElementById('post_id1').checked = true;
        document.getElementById('counsel_passwd').value = '';
        document.getElementById('counsel_passwd').style.display = 'none'
        el = document.getElementsByClassName('counsel_input');
        for(let i=0; i<el.length; i++){
            el[i].value = '';
        }
        document.getElementById('counsel_content').value = '';
        document.getElementById('privacy_checkbox').checked = false;
    }

    function checkOpenlevel(){
        let openLevel = 5;

        // 1. check & textarea 에러 체크
        let errorBox = $('#privacyPC_checkbox').is(':checked');
        let errorTextarea =  $('#counselPC_content').val();

        if(errorBox){
            openLevel = 5;
            if(errorTextarea == '') {
                openLevel = 3;
            }
        }else{
            if(errorTextarea != '') {
                openLevel = 4;
            }else{
                openLevel = 3;
            }
        }

        // 2. input 에러 체크
        let inpCheck = true;
        let errorInp = $.makeArray($(".counselCheck input[type='text'], .counselCheck input[type='password']").map(function(){
            return $(this).attr("id");
        }));

        for(let i = errorInp.length - 1; i >= 0; i--){
            if($('#'+ errorInp[i]).val() == ''){
                switch(i){
                    case 0:
                        inpCheck = false;
                        openLevel = 1;
                        break;
                    case 1:
                        inpCheck = false;
                        openLevel = 1;
                        break;
                    case 2:
                        if($('.counselPC_radio').val() == 2){
                            inpCheck = false;
                            openLevel = 1;
                        }
                        break;
                    case 3:
                        inpCheck = false;
                        openLevel = 2;
                        break;
                }
            }
        }

        // 3. p 에러 체크
        let pCheck = true;
        let errorP = $.makeArray($("#reserve_write_modal_wrap .check_error").map(function(){
            return $(this).attr("id");
        }));

        for(let i = errorP.length - 1; i >= 0; i--){

            if($('#'+ errorP[i]).text() != ''){
                switch(i){
                    case 0:
                        pCheck = false;
                        openLevel = 1;
                        break;
                    case 1:
                        pCheck = false;
                        openLevel = 1;
                        break;
                    case 2:
                        pCheck = false;
                        openLevel = 1;
                        break;
                    case 3:
                        pCheck = false;
                        openLevel = 2;
                        break;
                }
            }
        }

        // 4. radio check 에러 체크
        let radiocheck = $('.counselPC_radio:checked').val();

        if(radiocheck == 2){
            if($('#counselPC_passwd').val() == ''){
                openLevel = 1;
            }
        }

        $(".counselprocess > .full").removeClass('active');
        $(".counselprocess > .full").removeClass('complete');
        $(".counselPC_save").removeClass('allClear');

        switch(openLevel){
            case 1:
                $(".counselprocess > .full:nth-child(1)").addClass('active');
                break;
            case 2:
                $(".counselprocess > .full:nth-child(1)").addClass('complete');
                $(".counselprocess > .full:nth-child(2)").addClass('active');
                break;
            case 3:
                $(".counselprocess > .full:nth-child(1)").addClass('complete');
                $(".counselprocess > .full:nth-child(2)").addClass('complete');
                $(".counselprocess > .full:nth-child(3)").addClass('active');
                break;
            case 4:
                $(".counselprocess > .full:nth-child(1)").addClass('complete');
                $(".counselprocess > .full:nth-child(2)").addClass('complete');
                $(".counselprocess > .full:nth-child(3)").addClass('complete');
                $(".counselprocess > .full:nth-child(4)").addClass('active');
                break;
            case 5:
                $(".counselprocess > .full:nth-child(1)").addClass('complete');
                $(".counselprocess > .full:nth-child(2)").addClass('complete');
                $(".counselprocess > .full:nth-child(3)").addClass('complete');
                $(".counselprocess > .full:nth-child(4)").addClass('complete');
                $(".counselPC_save").addClass('allClear');
                break;
        }
    }

    function checkInputName(obj){
        let filter = obj.value.replace(/[^a-zA-Zㄱ-ㅎ가-힣 ]/g, "");
        let checkValue = "";
        let reg = "";
        checkValue = filter;

        reg = /^[가-힣]{2,5}|[a-zA-Z ]{2,20}\s[a-zA-Z ]{2,20}$/;

        if(!reg.test(checkValue) && checkValue.length != 0){
            $('#' + obj.id).siblings('p').text('실패: 이름 형태오류');
        }else{
            $('#' + obj.id).siblings('p').text('');
        }
        obj.value = checkValue;
    }

    function checkInputPhone(obj){
        let filter = obj.value.replace(/[^0-9]/g, "");
        let checkValue = "";
        let reg = "";
        if(filter.length < 4) {
            checkValue = filter;
        } else if(filter.length < 7) {
            checkValue += filter.substr(0, 3);
            checkValue += "-";
            checkValue += filter.substr(3);
        } else if(filter.length < 10) {
            checkValue += filter.substr(0, 2);
            checkValue += "-";
            checkValue += filter.substr(2, 3);
            checkValue += "-";
            checkValue += filter.substr(5);
        } else if(filter.length < 11) {
            checkValue += filter.substr(0, 3);
            checkValue += "-";
            checkValue += filter.substr(3, 3);
            checkValue += "-";
            checkValue += filter.substr(6);
        } else {
            checkValue += filter.substr(0, 3);
            checkValue += "-";
            checkValue += filter.substr(3, 4);
            checkValue += "-";
            checkValue += filter.substr(7, 4);
        }

        reg = /^\d{3}-\d{3,4}-\d{4}$/;

        if(!reg.test(checkValue) && checkValue.length != 0){
            $('#' + obj.id).siblings('p').text('실패: 전화번호 형태오류');
        }else{
            $('#' + obj.id).siblings('p').text('');
        }
        obj.value = checkValue;
    }

    function checkInputPasswd(obj){
        let filter = obj.value.replace(/[^A-Za-z0-9@$!%*#?&]/g, "");
        let checkValue = "";
        let reg = "";
        checkValue = filter;

        reg = /^[A-Za-z0-9@$!%*#?&]{4,}$/

        if(!reg.test(checkValue) && checkValue.length != 0){
            $('#' + obj.id).siblings('p').text('실패: 패스워드 4자이상');
        }else{
            $('#' + obj.id).siblings('p').text('');
        }
        obj.value = checkValue;
    }

    function checkInputTitle(obj){
        let filter = obj.value;
        let checkValue = "";
        checkValue = filter;
        obj.value = checkValue;
    }
</script>