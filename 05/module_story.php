<script>
    let checkStoryScroll = $(document).scrollTop();

    function storyList(forum_id, num){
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


        document.form3.story_num.value = num;

        // 리스트용
        let dataActive = "";
        let dataListID = $('#story_list');
        let dataURL = '<?=BACKEND_PAGE2?>/stories/' + forum_id + '?pageSize=' + list_range + '&pageIndex='+ (board_page - 1);

        // 페이징용
        let pagingListID = $('#paging_list');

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

                if(res.data.count > 0){
                    for (let i = 0; i < dataActive.length; i++) {
                        // subject 나누기
                        let titleSplit = dataActive[i].subject.split(']');

                        if(titleSplit[0] != dataActive[i].subject){
                            titleSplit[0] = titleSplit[0].substr(1,titleSplit[1].length);
                            titleSplit[1] = titleSplit[1].substr(0,titleSplit[1].length);
                        }else{
                            titleSplit[0] = "부산청맥병원";
                            titleSplit[1] = dataActive[i].subject;
                        }

                        // cate1 구분값 나누기
                        let cate1Type = 'ic_color1_1';

                        // 로딩 용 아이콘 변경 및 스타일 추가
                        let cate1 = '1';


                        switch(forum_id) {
                            case "notice":
                                switch (dataActive[i].cate1) {
                                    case 2:
                                        cate1Type = "ic_color1_2";
                                        cate1 = '2';
                                        break;
                                    default:
                                        cate1Type = "ic_color1_1";
                                }
                                break;
                            case "news":
                                switch (dataActive[i].cate1) {
                                    case 2:
                                        cate1Type = "ic_color2_2";
                                        cate1 = '2';
                                        break;
                                    default:
                                        cate1Type = "ic_color2_1";
                                }
                                break;
                            case "media":
                                switch (dataActive[i].cate1) {
                                    case 2:
                                        cate1Type = "ic_color3_2";
                                        cate1 = '2';
                                        break;
                                    default:
                                        cate1Type = "ic_color3_1";
                                }
                                break;
                            case "contribution":
                                switch (dataActive[i].cate1) {
                                    case 2:
                                        cate1Type = "ic_color4_2";
                                        cate1 = '2';
                                        break;
                                    default:
                                        cate1Type = "ic_color4_1";
                                }
                                break;
                        }

                        // 모바일 유무 체크
                        let checkMobile = false;
                        maskWidth  = window.document.body.clientWidth;
                        if(maskWidth <= 1140){
                            checkMobile = true;
                        }



                        // 랜더링
                        insertData += "" +
                            "<div class=\"notiBox\">" +
                            "   <div class=\"box transition\">" +
                            "       <div class=\"cont\">" +
                            "           <span class=\"thumbnail\">" +
                            "               <a onclick=\"story_modal_open(\'story_view\',\'" + dataActive[i].seq + "\',\'" + cate1 + "\');\">";
                        //    "                   <div class=\"thumbnail_border\">" +
                        //    "                   </div>";
                        //if(checkMobile) {
                        //    insertData += "                   <div class=\"frame\">" +
                        //        "                       <img src=\"" + dataActive[i].thumbnailMobileUrl + "\" onerror=\"this.src='<?//=ST_COMMON_URL?>///img_root05_thumb_no.gif'\">";
                        //}
                        //else{
                        //    insertData += "" +
                        //        "                   <div class=\"frame\">" +
                        //        "                       <img src=\"" + dataActive[i].thumbnailUrl + "\" onerror=\"this.src='<?//=ST_COMMON_URL?>///img_root05_thumb_no.gif'\">";
                        //}

                        // 임시 사이즈 정보 변경
                        if(checkMobile) {
                            insertData += "                   <div class=\"frame\">" +
                                "                       <img src=\"" + dataActive[i].thumbnailMobileUrl + "\" onerror=\"this.src='<?=ST_COMMON_URL?>/img_root05_thumb_no.gif'\">";
                        }
                        else{
                            insertData += "" +
                                "                   <div class=\"frame\">" +
                                "                       <img src=\"" + dataActive[i].thumbnailUrl + "\" onerror=\"this.src='<?=ST_COMMON_URL?>/img_root05_thumb_no.gif'\">";
                        }
                        insertData += "" +
                            "                   </div>";
                            let signDate = new Date(
                                dataActive[i].createdAt.substr(0, 4),
                                parseInt(dataActive[i].createdAt.substr(5, 2)) - 1,
                                parseInt(dataActive[i].createdAt.substr(8, 2))
                            )
                            let todayDate = new Date();
                            let dateDiff = Math.ceil((todayDate.getTime()-signDate.getTime())/(1000*3600*24));
                            if (dateDiff < 9){
                                insertData +=  "<span class=\"thumbnail_new\"></span>";
                            }
                        insertData += "" +
                            "               </a>" +
                            "           </span>" +
                            "           <div id=\"view_story_num_" + dataActive[i].seq + "\" class=\"textnail\" onclick=\"story_modal_open(\'story_view\',\'" + dataActive[i].seq + "\',\'" + cate1 + "\');\">" +
                            "              <h2>" +
                            "                  <a>" +
                            "                       <p class=\"list_title\">" +
                            "                       <span class=\"" + cate1Type +"\"></span>" + titleSplit[1] +
                            "                       </p>" +
                            "                   </a>" +
                            "              </h2>" +
                            "              <p class=\"s_data\">" +
                            "                   <span class=\"date\"> " + dataActive[i].createdAt.substr(0, 10) + "</span>" +
                            "                   <span class=\"bar\">|</span>"+
                            "                   <span class=\"hit\">조회수 "+ dataActive[i].ref +"</span>" +
                            "               </p>" +
                            "           </div>"+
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
                        "<a onclick=\"storyList(\'" + forum_id +"\','1');\">" +
                        "   <img src=\"<?=ST_BTN_URL?>/btn_root05_prv_paging01.png\" alt=\"처음페이지\" class=\"pre\"/>" +
                        "</a>" +
                        "<a onclick=\"storyList(\'" + forum_id +"\',\'" + prev_board_page  + "\');\">" +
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
                                "   <a onclick=\"storyList(\'" + forum_id +"\',\'" + i + "\');\">" + i + "</a>" +
                                "</span>" +
                                "";
                        }
                    }
                }

                if (board_page < last_page - (res.data.count / list_range % page_range) && last_page > page_range) {
                    if ( res.data.count >= 1) {
                        insertPagingData += "" +
                            "<a onclick=\"storyList(\'" + forum_id +"\',\'" + next_board_page + "\');\">" +
                            "   <img src=\"<?=ST_BTN_URL?>/btn_root05_next_paging01.png\" alt=\"다음페이징보기\" class=\"next\"/>" +
                            "</a>" +
                            "<a onclick=\"storyList(\'" + forum_id +"\',\'" + last_page + "\');\">" +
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

    function storyView(seq){

        // 뷰용
        let dataActive = "";
        let dataListID = $('#story_view');
        let dataURL = '<?=BACKEND_PAGE2?>/stories/prev/next/seq/' + seq;
        let insertData = "";


        // 결과
        axios
            .get(dataURL, {
                headers: {
                    accept: 'application/json'
                }
            })
            .then((res) => {
                // 초기화
                dataListID.html(insertData);

               // 세부 정보 가져오기
                dataActive = res.data.current;
                let prevActive = res.data.prev;
                if(!prevActive){
                    prevActive = '';
                }
                let nextActive = res.data.next;
                if(!nextActive){
                    nextActive = '';
                }

                // 내용 채워 넣기
                // 글자 나누기
                let titleSplit = dataActive.subject.split(']');

                if(titleSplit[0] != dataActive.subject){
                    titleSplit[0] = titleSplit[0].substr(1,titleSplit[1].length);
                    titleSplit[0] = titleSplit[0].replace('환자님','');
                    titleSplit[0] = titleSplit[0].replace(' 환자님','');
                    titleSplit[1] = titleSplit[1].substr(0,titleSplit[1].length);
                }else{
                    titleSplit[0] = "부산청맥병원";
                    titleSplit[1] = dataActive.subject;
                }
                // 로딩 type 구분 적용
                let cate0 = '1';
                let cate1 = '1';

                // 루트페이지 체크
                <?php
                $check_type = explode(".", $_SERVER['REQUEST_URI']);
                ?>
                let checkUrl = '<?=$check_type[0]?>';

                // patientName 가공하기
                let fixPatientName = dataActive.patientName;
                let checkPatientName = true;

                if(fixPatientName){
                    fixPatientName =
                        fixPatientName;
                }else{
                    checkPatientName = false;
                }

                // 랜더링
                insertData += "" +
                    "<span id=\"view_bar\" class=\"view_bar\">" +
                    "   <div class=\"bar_menu\">" +
                    "       <div class=\"menu_title\">" +
                    "          <span class=\"";
                switch(dataActive.forumId){
                    case "notice":
                        cate0 = 1;
                        switch(dataActive.cate1){
                            case 2:
                                insertData += "ic_color1_2";
                                cate1 = '2';
                                break;
                            default:
                                insertData += "ic_color1_1";
                        }
                        break;
                    case "news":
                        cate0 = 2;
                        switch(dataActive.cate1){
                            case 2:
                                insertData += "ic_color2_2";
                                cate1 = '2';
                                break;
                            default:
                                insertData += "ic_color2_1";
                        }

                        break;
                    case "media":
                        cate0 = 3;
                        switch(dataActive.cate1){
                            case 2:
                                insertData += "ic_color3_2";
                                cate1 = '2';
                                break;
                            default:
                                insertData += "ic_color3_1";
                        }

                        break;
                    case "contribution":
                        cate0 = 4;
                        switch(dataActive.cate1){
                            case 2:
                                insertData += "ic_color4_2";
                                cate1 = '2';
                                break;
                            default:
                                insertData += "ic_color4_1";
                        }

                        break;
                }

                insertData += "" +
                    "\"></span>";
                switch(dataActive.forumId){
                    case "notice":
                        insertData += "공지 사항";
                        break;
                    case "news":
                        insertData += "연구/학회";
                        break;
                    case "media":
                        insertData += "청맥 뉴스";
                        break;
                    case "contribution":
                        insertData += "착한 청맥";
                        break;
                }
                insertData += "" +
                    "       </div>" +
                    "   </div>" +
                    "</span>" +
                    "<div class=\"view_title\">" +
                    "      <h3 class=\"text_title\">" + titleSplit[1] +
                    "     </h3>" +
                    "       <div class=\"text_line\"></div>" +
                    "       <p class=\"text_data\">" +
                    "           <span class=\"data_date\"> " + dataActive.createdAt.substr(0, 10) + "</span>" +
                    "           <span class=\"data_bar\"></span>"+
                    "           <span class=\"data_hit\">조회수 "+ dataActive.ref +"</span>" +
                    "       </p>" +
                    "</div>" +
                    "<div class=\"view_text\">" +
                    "   <div id=\"text_img_mobile\" class=\"text_img\">";
                if(dataActive.detailUrl != ''){
                    insertData += "" +
                        "       <img class=\"img_thumbnail\" src=\"" + dataActive.detailUrl + "\">";
                }
                if(checkPatientName){
                    insertData += "" +
                        "       <span class=\"text_patientName\">" + fixPatientName + "<span>";
                }
                insertData += "" +
                    "   </div>" +
                    "   <div class=\"wrap_text\">" +
                     "       <div id=\"text_img_pc\" class=\"text_img \">" ;
                if(dataActive.detailUrl != ''){
                    insertData += "" +
                        "       <img class=\"img_thumbnail\" src=\"" + dataActive.detailUrl + "\">";
                }
                if(checkPatientName){
                    insertData += "" +
                        "       <span class=\"text_patientName\">" + fixPatientName + "<span>";
                }
                insertData += "" +
                    "       </div>" +
                    "       <div class=\"text_cont\">" +
                    "           <div class=\"cont_scroll\">" + dataActive.contents + "</div>" +
                    "       </div>" +
                    "   </div>" +
                    "   <div class=\"page_prev_next\">" +
                    "       <div class=\"prev_title\">이전글" +
                    "       </div>" +
                    "       <div class=\"prev_subject\">";
                switch(prevActive.forumId){
                    case "notice":
                        cate0 = 1;
                        switch(prevActive.cate1){
                            case 2:
                                cate1 = '2';
                                break;
                            default:
                                cate1 = '1';
                        }
                        break;
                    case "news":
                        cate0 = 2;
                        switch(prevActive.cate1){
                            case 2:
                                cate1 = '2';
                                break;
                            default:
                                cate1 = '1';
                        }
                        break;
                    case "media":
                        cate0 = 3;
                        switch(prevActive.cate1){
                            case 2:
                                cate1 = '2';
                                break;
                            default:
                                cate1 = '1';
                        }
                        break;
                    case "contribution":
                        cate0 = 4;
                        switch(prevActive.cate1){
                            case 2:
                                cate1 = '2';
                                break;
                            default:
                                cate1 = '1';
                        }
                        break;
                }
                if(!prevActive){

                    insertData += "<strong>이전 글이 없습니다.</strong>";

                }else{
                    if(checkUrl == '/05/01'){
                        insertData += "" +
                            "               <a onclick=\"story_modal_open('story_view','" + prevActive.seq +"','root_" + cate0 + "_" + cate1 + "');\">" + prevActive.subject +
                            "               </a>";
                    }else{
                        insertData += "" +
                            "               <a onclick=\"story_modal_open('story_view',\'" + prevActive.seq +"\',\'" + cate1 + "\');\">" + prevActive.subject +
                            "               </a>";
                    }

                }
                switch(nextActive.forumId){
                    case "notice":
                        cate0 = 1;
                        switch(nextActive.cate1){
                            case 2:
                                cate1 = '2';
                                break;
                            default:
                                cate1 = '1';
                        }
                        break;
                    case "news":
                        cate0 = 2;
                        switch(nextActive.cate1){
                            case 2:
                                cate1 = '2';
                                break;
                            default:
                                cate1 = '1';
                        }
                        break;
                    case "media":
                        cate0 = 3;
                        switch(nextActive.cate1){
                            case 2:
                                cate1 = '2';
                                break;
                            default:
                                cate1 = '1';
                        }
                        break;
                    case "contribution":
                        cate0 = 4;
                        switch(nextActive.cate1){
                            case 2:
                                cate1 = '2';
                                break;
                            default:
                                cate1 = '1';
                        }
                        break;
                }
                insertData += "" +
                    "       </div>" +
                    "       <div class=\"next_title\">다음글" +
                    "       </div>" +
                    "       <div class=\"next_subject\">";
                if(!nextActive){

                    insertData += "<strong>다음 글이 없습니다.</strong>";

                }else{
                    if(checkUrl == '/05/01') {
                        insertData += "" +
                            "              <a onclick=\"story_modal_open('story_view','" + nextActive.seq +"','root_" + cate0 + "_" + cate1 + "');\">" + nextActive.subject +
                            "              </a>";
                    }else{
                        insertData += "" +
                            "              <a onclick=\"story_modal_open(\'story_view\',\'" + nextActive.seq + "\',\'" + cate1 + "\');\">" + nextActive.subject +
                            "              </a>";
                    }

                }
                insertData += "" +
                    "       </div>" +
                    "</div>";

                dataListID.html(insertData);

                // 조회수 추가
                let dataURL = '<?=BACKEND_PAGE2?>/stories/increase/hit';
                const data = {
                    seq: seq
                };
                axios
                    .put(dataURL, data, {
                        headers: {
                            accept: 'application/json',
                        }
                    })
                    .then((res) => {
                        $('.data_hit').html('조회수 ' + (dataActive.ref + 1));
                        $('#view_story_num_' + seq + ' .hit').html('조회수 ' + (dataActive.ref + 1));
                    })
                    .catch((err) => {
                        console.log(err);
                    });

                // 로딩 종료
                $('#story_modal_wrap').removeClass('loading');

            })
            .catch((err) => {
                console.log(err);
            });
    }

    function storyBook(forum_id, type=''){

        // 뷰용
        let dataActive = "";
        let dataListID = $('#story_book_view');
        let dataURL = '<?=BACKEND_PAGE2?>/stories/' + forum_id + '?pageSize=4&pageIndex=0';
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
                let forumName = '공지사항';
                switch(forum_id){
                    case 'notice':
                        forumNum = 1;
                        forumName = '공지사항';
                        break;
                    case 'news':
                        forumNum = 2;
                        forumName = '연구/학회';
                        break;
                    case 'media':
                        forumNum = 3;
                        forumName = '청맥뉴스';
                        break;
                    case 'contribution':
                        forumNum = 4;
                        forumName = '착한청맥';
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

                        let cate0 = 1;
                        let cate1 = 1;
                        switch(dataActive[i].forumId){
                            case "notice":
                                cate0 = 1;
                                switch(dataActive[i].cate1){
                                    case 2:
                                        cate1 = 2;
                                        break;
                                }
                                break;
                            case "news":
                                cate0 = 2;
                                switch(dataActive[i].cate1){
                                    case 2:
                                        cate1 = 2;
                                        break;
                                }
                                break;
                            case "media":
                                cate0 = 3;
                                switch(dataActive[i].cate1){
                                    case 2:
                                        cate1 = 2;
                                        break;
                                }
                                break;
                            case "contribution":
                                cate0 = 4;
                                switch(dataActive[i].cate1){
                                    case 2:
                                        cate1 = 2;
                                        break;
                                }
                                break;
                        }

                        insertData += "" +
                            "<div class=\"notiBox\">" +
                            "    <div class=\"box transition\">" +
                            "        <div class=\"cont\">" +
                            "            <span class=\"thumbnail\">" +
                            "                <a onclick=\"story_root_close('story_book_view');story_modal_open('story_view','" + dataActive[i].seq +"','root_" + cate0 + "_" + cate1 + "')\">" +
                            "                    <img src=\"" + dataActive[i].thumbnailUrl + "\" onerror=\"this.src='<?=ST_COMMON_URL?>/img_root05_thumb_no.gif'\">" +
                            "                    <span class=\"open_book_mark bg_" + forumNum +"\">" + i + "</span>" +
                            "                </a>" +
                            "            </span>" +
                            "              <h2 class=\"data_title\">" +
                            "                  <a onclick=\"story_root_close('story_book_view');story_modal_open('story_view','" + dataActive[i].seq +"','root_" + cate0 + "_" + cate1 + "')\">" +
                            "                     <span class=\"ic_color" + forumNum + "_" + cate1 + "\">" +
                            "                     </span>" +
                            "                      " + titleSplit[1] + "" +
                            "                  </a>" +
                            "              </h2>" +
                            "        </div>" +
                            "    </div>" +
                            "</div>" +
                            "";
                    }
                }
                insertData += "" +
                    "                        <button class=\"bg_"+ forumNum +" border_0 color_0 effect_" + forumNum + " jt_btn secondary\"" +
                    "                                onclick=\"location.href='/05/0" + (forumNum + 1) + ".php'\">" +
                    "                            <span class=\"open_btn_font\">'" + forumName + "' 보러가기</span><span class=\"move_leftRight arrow_3_0\"></span>" +
                    "                        </button>" +
                    "               </div>";
                "";

                insertData += "" +
                    "       </div>" +
                    "";


                dataListID.html(insertData);

            })
            .catch((err) => {
                console.log(err);
            });
    }

    // 뒤로가기 커스텀 이벤트 기능 저장용
    let backControl = null;
    let callbackFunction = null;
    let maskWidth  = window.document.body.clientWidth;

    function story_close(obj){
        let modal_wrap = document.getElementById('story_modal_wrap');
        let modal_obj = document.getElementById(obj);

        modal_wrap.classList.remove('on');
        $('html, body').css({'overflow': '', 'height': ''});
        window.scrollTo(0,checkStoryScroll);

        // 뒤로가기 커스텀 이벤트 제거
        if(maskWidth <= 1140){
            window.removeEventListener('popstate', callbackFunction);
            backControl = null;
            callbackFunction = null;
        }


        setTimeout(function() {
            modal_wrap.style.display = 'none';
            modal_obj.style.display = 'none';
        }, 300);
    }

    function story_modal_open(obj, seq, type = '') {
        let modal_wrap = document.getElementById('story_modal_wrap');
        let modal_close = document.getElementById("story_close");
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

        // 뒤로가기 커스텀 이벤트 제거
        if(maskWidth <= 1140) {
            window.removeEventListener('popstate', callbackFunction);
            backControl = null;
            callbackFunction = null;

            // 뒤로가기 커스텀 이벤트 처리
            callbackFunction = function () {
                story_close(obj);
            }

            // 뒤로가기 커스텀 이벤트 감지
            backControl = function (callbackFunction) {
                // 뒤로가기 기능 중지
                history.pushState({page: "saveURL"}, document.title, location.pathname);

                // 뒤로가기 커스텀 이벤트 추가
                window.addEventListener('popstate', callbackFunction);
            }

            // 실행
            backControl(callbackFunction);
        }

        setTimeout(function() {
            modal_wrap.classList.add('on');
            modal_wrap.classList.add('loading');
            storyLoading(true, type);

        }, 300);

        setTimeout(function() {
            storyView(seq);
        }, 310);


        modal_close.onclick = function() {
            story_close(obj);
        };

        window.onclick = function(event) {
            if (event.target == modal_wrap) {
                story_close(obj);
            }
        }

        // 스크롤 기능 막기
        checkStoryScroll = $(document).scrollTop();
        let modal_wrap_id = $('#story_modal_wrap');
        $('html, body').css({'overflow': 'hidden', 'height': '100%'});
        modal_wrap_id.on('scroll touchmove mousewheel', function(event) {
            if (event.target == modal_wrap) {
                event.preventDefault();
                event.stopPropagation();
                return false;
            }
        });
    }

    function storyLoading(play=true, type=''){
        // 뷰용
        let dataListID = $('#story_view');
        let insertData = "";

        // 초기화
        dataListID.html(insertData);

        // 랜더링
        if(play){
            insertData += "" +
                "<div id=\"wrap_loading\" class=\"wrap_loading\">" +
                "     <div id=\"loading_img\" class=\"loading_img\">" +
                "     </div>" +
                "</div>";
            dataListID.html(insertData);
        }else{
            insertData = "";
            dataListID.html(insertData);
        }
    }

    function story_root_close(obj){
        let modal_wrap = document.getElementById('story_root_modal_wrap');
        let modal_obj = document.getElementById(obj);

        modal_wrap.classList.remove('on');

        setTimeout(function() {
            modal_wrap.style.display = 'none';
            modal_obj.style.display = 'none';
        }, 300);
    }

    function story_root_modal_open(obj, forum_id, type = '') {
        let forumNum = 1;
        if (forum_id === 'notice') {
            forumNum = 2;
        }
        if (forum_id === 'news') {
            forumNum = 3;
        }
        if (forum_id === 'media') {
            forumNum = 4;
        }
        if (forum_id === 'contribution') {
            forumNum = 5;
        }
        location.href='/05/0' + forumNum + '.php';
        /*
        NOTE: 2021/12/28 호의를 통해 책  Modal 을 제거하지만, 아직 대안이 확실하지 않기 때문에 주석처리만 추가 @JaeWang
        let modal_wrap = document.getElementById('story_root_modal_wrap');
        let modal_close = document.getElementById("story_root_close");
        let modal_obj = document.getElementById(obj);


        $('#story_book_view').html('');

        if( modal_wrap.style.display == 'block'){

            modal_wrap.classList.remove('on');
            modal_wrap.style.display = 'none';
            modal_obj.style.display = 'none';

            setTimeout(function() {
                modal_wrap.style.display = 'block';
                modal_obj.style.display = 'block';
            }, 300);

        }else{
            modal_wrap.style.display = 'block';
            modal_obj.style.display = 'block';
        }

        setTimeout(function() {
            modal_wrap.classList.add('on');
            storyBook(forum_id, type);
        }, 300);


        modal_close.onclick = function() {
            story_root_close(obj);
        };

        window.onclick = function(event) {
            if (event.target == modal_wrap) {
                story_root_close(obj);
            }
        }

        // 스크롤 기능 막기
        let modal_wrap_id = $('#story_root_modal_wrap');
        modal_wrap_id.on('scroll touchmove mousewheel', function(event) {
            if (event.target == modal_wrap) {
                event.preventDefault();
                event.stopPropagation();
                return false;
            }
        });
        */
    }

</script>

