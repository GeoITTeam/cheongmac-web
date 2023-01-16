<!doctype html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1"/>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0,maximum-scale=1.0,user-scalable=no"/>
    <title>청맥병원</title>
    <link href="https://cheongmaccdn.azureedge.net/main/ic_main_favicon.ico" rel="icon">
    <script src="http://code.jquery.com/jquery-latest.min.js"></script>

    <style>
        /* **************************************** *
         * 01) font
         * **************************************** */
        @import url('https://cdn.jsdelivr.net/gh/orioncactus/pretendard/dist/web/static/pretendard.css');
        @font-face { font-family: 'KIMM_Bold'; src: url('https://cdn.jsdelivr.net/gh/projectnoonnu/noonfonts_2212@1.0/KIMM_Bold.woff2') format('woff2'); font-weight: 700; font-style: normal; }

        /* **************************************** *
         * 02) reset
         * **************************************** */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "KIMM_Bold", serif; -webkit-tap-highlight-color : transparent; -webkit-user-drag: none; }
        html { width: 100%; height: 100%; font-size: 62.5%; }
        body { line-height: 1; color: #333333; }
        h1, h2, h3, h4, h5, p, span, a, button, input, textarea { color: inherit; text-align: inherit; font-weight: inherit; font-size: 100%; }
        a { text-decoration: none; font-weight: unset; }
        button { border: none; outline: none; background-color: unset; cursor: pointer; }
        input { outline: none; background-color: transparent; border: 0.1rem solid #DDDDDD; }
        textarea { resize: none; border: 0.1rem solid #DDDDDD; }
        input:focus, textarea:focus { outline: none; border-color: #333333; }
        ul { list-style: none; }
        img, video, svg { max-width: 100%; }

        /* **************************************** *
         * 03) content
         * **************************************** */
        body { height: 200%; }
        .wrapper { position: fixed; top: 0; left:0; width: 100%; height: 100dvh; background-color: #FFFFFF; }
        .container { width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; background-color: #FFFFFF; }
        .title { padding: 6vh 0; width: 100%; display: flex; flex-direction: column; text-align: center; gap: 1.6rem; }
        .title h2 { font-size: 3rem; font-weight: 500; }
        .title h1 { font-size: 5rem; font-weight: 600; }
        .cards { padding: 0 2rem 2rem; display: grid; width: 100%; height: 100%; grid-template-columns: repeat(5, 1fr); grid-template-rows: repeat(4, 1fr); gap: 2rem; }
        .card { position: relative; width: 100%; height: 100%; display: flex; flex-direction: column; justify-content: center; border-radius: 2rem; align-items: center; border: 0.1rem solid #EEEEEE; box-shadow: 0.2rem 0.2rem 0.2rem rgba(0, 0, 0, .04); transition: all .3s; }
        .card img { position: absolute; width: 36%; top: 50%; left: 50%; transform: translate(-50%, -50%); opacity: 0.15; }
        .card h1 { position: relative; z-index: 1; font-size: 4rem; }
        .card.disabled { background-color: #EEEEEE; filter: grayscale(1); box-shadow: unset; color: #AAAAAA; }

        /* **************************************** *
         * 04) modal
         * **************************************** */
        @keyframes jackInTheBox { 0% { transform: scale(.1) rotate(30deg); transform-origin: center bottom; } 50% { transform: rotate(-10deg); } 70% { transform: rotate(3deg); } to { transform: scale(1); } }
        @keyframes modalCardOuterScaleInUp { 0% { transform: translateY(100%); } 100% { transform: translateY(0); } }
        @keyframes modalCardInnerFlipInUp { 0% { transform: rotateY(0); } 100% { transform: rotateY(180deg); } }
        .modalWrapper { position: fixed; top: 0; left: 0; width: 100%; height: 100dvh; background-color: rgba(0, 0, 0, .4); z-index: -1; transition: background-color .8s; }
        .modalWrapper.on { z-index: 100; }
        .modalContainer { position: relative; width: 100%; height: 100%; display: flex; justify-content: center; }
        .modalCardOuter { width: 86%; height: 100%; border-radius: 2rem; display: flex; align-items: center; }
        .modalCardInner { width: 100%; max-height: 76%; height: 100%; transition: 0.6s; transform-style: preserve-3d; }
        .modalWrapper.on .modalCardOuter { animation: jackInTheBox 1.2s cubic-bezier(.12, .08, .18, 1) forwards; }
        .modalWrapper.on .modalCardInner { animation: modalCardInnerFlipInUp .8s cubic-bezier(.12, .08, .18, 1) forwards; animation-delay: 1.4s; }
        .modalCard { padding: 3.2rem; position: absolute; width: 100%; display: flex; justify-content: center; align-items: center; background-color: #FFFFFF; border-radius: 2rem; }
        .modalCard.front, .modalCard.back { backface-visibility: hidden; position: absolute; top: 0; left: 0; width: 100%; height: 100%; }
        .modalCard.front { display: flex; flex-direction: column; justify-content: center; background-color: #FFFFFF; z-index: 2; }
        .modalCard.front img { position: absolute; width: 24%; top: 50%; left: 50%; transform: translate(-50%, -50%); opacity: 0.15; }
        .modalCard.front h1 { position: relative; z-index: 1; font-size: 8rem; }
        .modalCard.back { transform: rotateY(180deg); }
        .modalCard.back .comment { display: flex; gap: 1.6rem; font-family: "Pretendard", sans-serif; }
        .modalCard.back .comment.isFirst { transform: scale(1.5); }
        .modalCard.back .commentProfile { width: 52px; height: 52px; border-radius: 40px; display: flex; justify-content: center; align-items: center; font-family: inherit; font-size: 2.4rem; color: #FFFFFF; }
        .modalCard.back .commentDetail { flex: 1; display: flex; flex-direction: column; gap: 0.4rem; font-family: inherit; }
        .modalCard.back .commentDetail .modalTitle { font-family: inherit; font-size: 3rem; font-weight: 300; }
        .modalCard.back .commentDetail .modalContent { flex: 1; display: flex; justify-content: center; align-items: center; font-size: 3.2rem; font-family: inherit; line-height: 128%; font-weight: 600; word-break: keep-all; white-space: pre-line; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="container">
        <div class="title">
            <h2>[혈관구조대 댓글 읽기]</h2>
            <h1>궁금하면 다 물어보세요!</h1>
        </div>
        <div class="cards"></div>
    </div>
    <div class="modalWrapper">
        <div class="modalContainer">
            <div class="modalCardOuter" ontouchstart="this.classList.toggle('hover');">
                <div class="modalCardInner">
                    <div class="modalCard front">
                        <img class="modalLogo" src="https://cheongmac.blob.core.windows.net/temp/logo_symbol.svg" alt="logo_symbol" />
                        <h1 id="selectedCardNumber"></h1>
                    </div>
                    <div class="modalCard back">
                        <div class="comment isFirst">
                            <h2 class="commentProfile"></h2>
                            <div class="commentDetail">
                                <h1 id="selectedCardNickname" class="modalTitle"></h1>
                                <p id="selectedCardQuestion" class="modalContent"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const qNaDatas = [
        {
            id: 0,
            nickname: "kja",
            question: "선생님~ 레이저로 수술한 후 얼마만에 회복이 되나요?",
            bgColor: "#3F4987",
            date: "2개월 전"
        },
        {
            id: 1,
            nickname: "victor_oh",
            question: "병원 두 군데를 가보니 한곳은 발거술이 최고라하고 한 곳은 레이저를 추천하더라고요. 헷갈리네요.",
            bgColor: "#4876EF",
            date: "1개월 전"
        },
        {
            id: 2,
            nickname: "초밥계란",
            question: "선생님 혈관 주사 맞은 거 시꺼먼 거 언제까지 가나요…? 너무 심해요..",
            bgColor: "#6A67FE",
            date: "1주 전"
        },
        {
            id: 3,
            nickname: "김연주",
            question: "척추질환하고 너무 비슷해서 헷갈리겠어요. 두가지가 같이 있는 경우도 있나요?",
            bgColor: "#00DDB5",
            date: "2주 전"
        },
        {
            id: 4,
            nickname: "라니",
            question: "영상을 통해 대한정맥학회에서 2021년 4월에 발간한 하지정맥류 임상진료지침서 개정판을 알게 되었고, 다른 영상들도 같이 보면서 궁금한 점이 생겨 질문 청하고자 합니다. 클라리베인 교육센터로 지정되었다는 특별편 영상을 통해 클라리베인을 알게 되었는데요. 클라리베인은 베나실 같이 정맥내 비열치료 방법 중 하나인 경피적 기계화학 정맥폐쇄술이라고 나와있더라고요. 이 치료법도 경화제를 사용하는 것 같은데, 초음파유도 경화요법과 어떤 차이가 있는지 궁금합니다.",
            bgColor: "#00BEEA",
            date: "3일 전"
        },
        {
            id: 5,
            nickname: "경애 이",
            question: "10년 전에 경화요법으로 수술한 사람이 재발하면 어떻게 하나요?",
            bgColor: "#373F57",
            date: "1일 전"
        },
        {
            id: 6,
            nickname: "최지혜",
            question: "얇은 실핏줄에만 경화주사를 놓는다고 하셨는데, 그러면 베나실로 근본 치료 후 얇은 실핏줄이 신경 쓰여 자주 경화주사를 맞았는데, 근본 치료 후 한달에 한 번씩 경화주사 맞는 건 괜찮은 건가요?",
            bgColor: "#3F4987",
            date: "2일 전"
        },
        {
            id: 7,
            nickname: "장그래",
            question: "레이져나 고주파치료는 (수술이 아니고) 시술에 속하나요?",
            bgColor: "#4876EF",
            date: "5일 전"
        },
        {
            id: 8,
            nickname: "Tae Ha",
            question: "화염상모반이나 혈관종은 어떤 치료를 받아야 없어질까요?",
            bgColor: "#6A67FE",
            date: "1주 전"
        },
        {
            id: 9,
            nickname: "정연숙",
            question: "저는 7년 전 하지정맥 2번째 큰 가지 레이저수술 했구요. 요즘 다리가 많이 부어서 하지정맥 초음파결과 젤 큰 가지는 양쪽 다 막혀 치료방법 없답니다. 그러나 아주 작은 미세가지는 치료를 할수있다고 합니다. 12군데(궤양 또는 염증이 없는 하지정맥류라함)이런 경우 몇 번에 해당되나요? 나이는 74세입니다.",
            bgColor: "#00DDB5",
            date: "1년 전"
        },
        {
            id: 10,
            nickname: "푸릇워니",
            question: "고주파 또는 저주파 마사지 기기 수술 후 사용해도 되나요?",
            bgColor: "#00BEEA",
            date: "10초 전"
        },
        {
            id: 11,
            nickname: "테브",
            question: "하지정맥류 생긴상태로 운동하면 왠지 모험하는 느낌일 것 같아요 ㅠㅠ 하체 할 때 마다 잘못되면 어떡하지 걱정도 될 것 같구요… 완치라는 개념이 있나요? 이 병두??",
            bgColor: "#373F57",
            date: "53초 전"
        },
        {
            id: 12,
            nickname: "준민이아빠ㅋ",
            question: "안녕하세여 하지정맥류가 있는 39세 남성인데요 살이 177에 98키로정도 나가서, 원래 산을 좋아해서 살 뺄려고 산을 한달 전부터 1시간30분 정도 5.6키로 왕복코스로 1주일에 2번에서 3번 운동 하고 있는데, 하지정맥류 있는 사람은 등산이 안 좋다고들 하셔서 안 해야 하는 게 맞는지 궁금 합니다. 그리고 등산을 해서 그런 건지 모르겠지만 오른쪽 엄지발가락이 좀 둔탁한 느낌이 나는데 혹시 연관이 있을 수도 있나요?",
            bgColor: "#3F4987",
            date: "1일 전"
        },
        {
            id: 13,
            nickname: "손경애",
            question: "베나실 후 미세정맥 경화요법 12번했어요 이렇게 해도 되는 건지요~ 발목과 발통증이 심한데요. 선생님께 진료받고 싶어도 서울이라서요. 저처럼 다른 병원에서 시술한 환자는 안 받아 주시나요?",
            bgColor: "#4876EF",
            date: "3개월 전"
        },
        {
            id: 14,
            nickname: "강순옥",
            question: "원장님 어느 병원으로 가야할지 몰라서 질문드립니다. 왼쪽다리 종아리에 걷거나 활동할 때는 모르는데 가만히 있으면 저림이 있고 양손에도 쥐가날 때도 있고요. 양쪽 발목 앞 중앙이랑 팔 양쪽 정강이도 피부가 검게 변색이 있네요. 그리고 팔과다리에 빨간 반점이 생기면서 검버섯으로 변하네요. 붓거나 아프지는 않는데 하지정맥류 때문일까요? 아님 제가 지방간이 있는데 간이 안 좋아서일까요? 하지정맥류 전문병원 가야 할지 아님 제가 다니는 내과로 가야 할지 모르겠습니다. 다리만 저린 게 아니고 팔도 저리니까요.",
            bgColor: "#00DDB5",
            date: "1개월 전"
        },
        {
            id: 15,
            nickname: "혅",
            question: "하지정맥 어린이도 걸리나요",
            bgColor: "#00BEEA",
            date: "1주 전"
        },
        {
            id: 16,
            nickname: "Joann park",
            question: "50대 여자입니다. 평소 가끔 쥐가 나는 경우가 있긴 했지만, 다른 특별한 증상 없어서 전혀 모르고 있다가, 며칠 전 쇼핑 갔다 탈의실 거울에서 본 무릎 뒤쪽의 파란혈관이 많이 비쳐보이는게 영 거슬리는데.. (혈관이 튀어나오지는 않았음) 영상에서 말씀하신 1단계로 보이는 거 같아요. 미국거주중이라 병원 방문이 번거롭고 불편한 부분이 많이 있어서.. 여쭤보는데.. 병원에서 하지정맥류 진단을 받는다면 어떤 치료를 (초기 1단계기준) 가장 추천하시나요?",
            bgColor: "#373F57",
            date: "2주 전"
        },
        {
            id: 17,
            nickname: "DaUn 0517 Jung",
            question: "헉 ㅠ 저 15일전에 경화요법 치료 받았는데 선생님이 심하지 않다고 바로 주사치료하셨어요 ㅠ 꼬이진 않았지만ㅠ 실핏줄같은 정도보단 굵은데 선생님 말씀대로라면 근본적인 치료는 아니네요 ㅠ 그렇게 독한 약을 맞았다니 걱정되네요. 저는 약물 부작용에 대해서 설명 듣지도 못했는데 ㅠ시술 한달 후에 죽은 피를 빼준다는데 ㅠ 시술15일 지났는데 지금도 주사 맞은 곳이 아프고 푸른색이 더 튀어나와 있어요. 그럼 저는 다시 다른 치료를 언제쯤 해야 될까요?",
            bgColor: "#3F4987",
            date: "1주 전"
        },
        {
            id: 18,
            nickname: "정효정",
            question: "안녕하세요? 1주일전 양쪽 대복재 레이저와 무릎아래는 초음파 유도하에 경화주사를 여러 곳 맞았어요. 무릎아래는 심하지 않다고 주사로 가능하다고 하셨는데 시술 후 1주일 한달후에 또 가요. 그럼 경화주사는 맞지 않아야 하나요? 주사 맞은 자리인지 발목이 좀 아팠는데 시간이 지나니 괜찮긴했어요. 여러 군데 돌아다니고 고심 끝에 정한 병원인데 저 잘못된 선택한 건가요?",
            bgColor: "#4876EF",
            date: "4일 전"
        },
        {
            id: 19,
            nickname: "핸",
            question: "안녕하세요. 곧 하지정맥시술 받을예정이라서 참고할 겸 찾아보다 이영상을 보게 됐습니다. 저는 왼쪽 무릎아래 대복재정맥은 판막이역류해서 부분 레이저시술을 받기로 했고 나머지는 가지혈관? 망상정맥(제눈에도 보입니다) 이라서 6군데정도는 경화주사치료로 들어간다는데 받아도 되는걸까요... 아님 레이저만 받는게 나을까요.. 아무래도 경화되는 약물을 넣는 거라서 혈전발생가능성때문에 걱정돼서 여쭤봅니다.. 의사선생님은 농도가 짙은거라 걱정말라는데 이게 맞는것인지요;; 만약 레이저시술만한다면 가지혈관은 그대로 냅두는 게 나을까요.. 내년에 결혼계획이 있어 임신 계획이있다면 출산 후 더 심해진다고 결혼전에 치료를 받아 놓는게 좋다고 하셔서요. 해당병원의 의사선생님 말씀도 존중을 합니다만 제가 걱정이 워낙 많아서 이렇게 댓글질문 남깁니다.. 답변해주시면 정말 감사하겠습니다.",
            bgColor: "#3F4987",
            date: "1일 전"
        }
    ];

    const cards = document.querySelector('.cards');
    const modalWrapper = document.querySelector('.modalWrapper');
    const modalCardOuter = document.querySelector('.modalCardOuter');
    const modalContainer = document.querySelector('.modalContainer');
    const modalContent = document.querySelector('.modalContent');
    const modalCardBack = document.querySelector('.modalCard.back');
    const modalComment = document.querySelector('.comment');

    const selectedCardNumber = document.querySelector('#selectedCardNumber');
    const selectedCardNickname = document.querySelector('#selectedCardNickname');
    const selectedCardQuestion = document.querySelector('#selectedCardQuestion');

    let isFirst = true;

    // 댓글창
    const commentProfile = document.querySelector('.commentProfile');

    const cardSelect = (selectedId) => {
        // modal on
        modalWrapper.classList.add('on');

        const selectedCard = document.querySelector('._' + selectedId);
        if ( selectedCard ) {

            if ( isFirst ) {
                selectedCardNumber.innerText = selectedId + 1;
                selectedCardNickname.innerText = "혈관구조대";
                selectedCardQuestion.innerText = "질문에 대한 답변을 부탁드려요 ❤️";

                commentProfile.innerText = "";
                commentProfile.style.background = "url('https://cheongmac.blob.core.windows.net/temp/logo_youtube.jpg') no-repeat center center/cover";

                isFirst = false;
                return;
            }

            selectedCardNumber.innerText = selectedId + 1;
            selectedCardNickname.innerText = qNaDatas[selectedId].nickname;
            selectedCardQuestion.innerText = qNaDatas[selectedId].question;

            commentProfile.innerText = qNaDatas[selectedId].nickname.slice(0, 2);
            commentProfile.style.background = qNaDatas[selectedId].bgColor;

            selectedCard.classList.add('disabled');
        }
    }

    qNaDatas.forEach((data) => {
            const div = document.createElement('div');
            div.setAttribute('class', `card _${data.id}`);
            div.setAttribute('onclick', `cardSelect(${data.id})`);

            const p = document.createElement('h1');
            p.innerText = data.id + 1;

            const img = document.createElement('img');
            img.setAttribute('src', 'https://cheongmac.blob.core.windows.net/temp/logo_symbol.svg')
            img.setAttribute('alt', 'logo_symbol')

            div.appendChild(p)
            div.appendChild(img)

            cards.appendChild(div);
        }
    );

    const modalClose = () => {
        // once
        modalComment.classList.remove('isFirst');

        selectedCardNumber.innerText = "";
        selectedCardNickname.innerText = "";
        selectedCardQuestion.innerText = "";

        // modal off
        modalWrapper.classList.remove('on');
    }

    window.onclick = ( { target } ) => {
        console.log(target);
        if ( target === modalWrapper || target === modalContainer || target === modalCardOuter || target === modalContent || target === modalCardBack ) {
            modalClose();
        }
    }

    setTimeout(()=>{
        document.body.scrollTop = document.body.scrollHeight;
        document.body.style.overflow = "hidden";
    }, 1000)
</script>
</body>
</html>
