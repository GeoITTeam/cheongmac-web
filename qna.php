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
        .modalCardOuter { min-width: 86%; height: 100%; border-radius: 2rem; display: flex; align-items: center; }
        .modalCardInner { width: 100%; max-height: 76%; height: 100%; }
        .modalWrapper.on .modalCardOuter { animation: jackInTheBox 1.2s cubic-bezier(.12, .08, .18, 1) forwards; }
        .modalWrapper.on .modalCardInner { animation: modalCardInnerFlipInUp .8s cubic-bezier(.12, .08, .18, 1) forwards; animation-delay: 1.4s; }
        .modalCardInner, .modalCard.front, .modalCard.back { width: 100%; }
        .modalCardInner { transition: 0.6s; transform-style: preserve-3d; }
        .modalCard.front, .modalCard.back { backface-visibility: hidden; position: absolute; top: 0; left: 0; width: 100%; height: 100%; }
        .modalCard.front { background-color: #FFFFFF; z-index: 2; }
        .modalCard.back { transform: rotateY(180deg); display: flex; flex-direction: column; font-family: "Pretendard", sans-serif; color: #000000; }
        .modalCard { padding: 3.2rem; position: absolute; width: 100%; height: 100%; display: flex; flex-direction: column; justify-content: space-between; align-items: center; background-color: #FFFFFF; border-radius: 2rem; }
        .modalCard.front { display: flex; flex-direction: column; justify-content: center; }
        .modalCard.front img { position: absolute; width: 24%; top: 50%; left: 50%; transform: translate(-50%, -50%); opacity: 0.15; }
        .modalCard.front h1 { position: relative; z-index: 1; font-size: 8rem; }
        .modalCard.back .modalTitle { font-size: 2rem; font-family: inherit; color: inherit; }
        .modalCard.back .modalContent { flex: 1; display: flex; justify-content: center; align-items: center; font-size: 2.5rem; font-family: inherit; line-height: 140%; font-weight: bold; word-break: keep-all; white-space: pre-line; color: inherit; }
        .modalCard.back .modalLogo { width: 3.2rem; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="container">
        <div class="title">
            <h2>[혈관구조대 댓글 읽기]</h2>
            <h1 onclick="fullscreenOn()">궁금하면 다 물어보세요!</h1>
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
                        <h1 id="selectedCardNickname" class="modalTitle"></h1>
                        <p id="selectedCardQuestion" class="modalContent"></p>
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
            bgColor: "#3F4987"
        },
        {
            id: 1,
            nickname: "victor_oh",
            question: "병원 두 군데를 가보니 한곳은 발거술이 최고라하고 한 곳은 레이저를 추천하더라고요. 헷갈리네요.",
            bgColor: "#4876EF"
        },
        {
            id: 2,
            nickname: "초밥계란",
            question: "선생님 혈관 주사 맞은 거 시꺼먼 거 언제까지 가나요…? 너무 심해요..",
            bgColor: "#6A67FE"
        },
        {
            id: 3,
            nickname: "숟가락",
            question: "스쿼트 운동은 수술 후 언제부터 가능할까요?",
            bgColor: "#00DDB5"
        },
        {
            id: 4,
            nickname: "김연주",
            question: "척추질환하고 너무 비슷해서 헷갈리겠어요. 두가지가 같이 있는 경우도 있나요?",
            bgColor: "#00BEEA"
        },
        {
            id: 5,
            nickname: "백마탄 환자",
            question: "다리가 무겁고 발목 위가 붓는 것도 혈관 문제인가요?",
            bgColor: "#373F57"
        },
        {
            id: 6,
            nickname: "라니",
            question: "영상을 통해 대한정맥학회에서 2021년 4월에 발간한 하지정맥류 임상진료지침서 개정판을 알게 되었고, 다른 영상들도 같이 보면서 궁금한 점이 생겨 질문 청하고자 합니다. 클라리베인 교육센터로 지정되었다는 특별편 영상을 통해 클라리베인을 알게 되었는데요. 클라리베인은 베나실 같이 정맥내 비열치료 방법 중 하나인 경피적 기계화학 정맥폐쇄술이라고 나와있더라고요. 이 치료법도 경화제를 사용하는 것 같은데, 초음파유도 경화요법과 어떤 차이가 있는지 궁금합니다.",
            bgColor: "#3F4987"
        },
        {
            id: 7,
            nickname: "경애 이",
            question: "10년 전에 경화요법으로 수술한 사람이 재발하면 어떻게 하나요?",
            bgColor: "#4876EF"
        },
        {
            id: 8,
            nickname: "최지혜",
            question: "얇은 실핏줄에만 경화주사를 놓는다고 하셨는데, 그러면 베나실로 근본 치료 후 얇은 실핏줄이 신경 쓰여 자주 경화주사를 맞았는데, 근본 치료 후 한달에 한 번씩 경화주사 맞는 건 괜찮은 건가요?",
            bgColor: "#6A67FE"
        },
        {
            id: 9,
            nickname: "장그래",
            question: "레이져나 고주파치료는 (수술이 아니고) 시술에 속하나요?",
            bgColor: "#00DDB5"
        },
        {
            id: 10,
            nickname: "울랄라",
            question: "경동맥 플라크에 킬레이션 주사 별로인가요?",
            bgColor: "#00BEEA"
        },
        {
            id: 11,
            nickname: "Tae Ha",
            question: "화염상모반이나 혈관종은 어떤 치료를 받아야 없어질까요?",
            bgColor: "#373F57"
        },
        {
            id: 12,
            nickname: "정연숙",
            question: "저는 7년 전 하지정맥 2번째 큰 가지 레이저수술 했구요. 요즘 다리가 많이 부어서 하지정맥 초음파결과 젤 큰 가지는 양쪽 다 막혀 치료방법 없답니다. 그러나 아주 작은 미세가지는 치료를 할수있다고 합니다. 12군데(궤양 또는 염증이 없는 하지정맥류라함)이런 경우 몇 번에 해당되나요? 나이는 74세입니다.",
            bgColor: "#3F4987"
        },
        {
            id: 13,
            nickname: "백마탄 환자",
            question: "저온화상 증상이 나타날 경우, 어떻게 해야 할까요?",
            bgColor: "#4876EF"
        },
        {
            id: 14,
            nickname: "푸릇워니",
            question: "고주파 또는 저주파 마사지 기기 수술 후 사용해도 되나요?",
            bgColor: "#00DDB5"
        },
        {
            id: 15,
            nickname: "원더우먼",
            question: "안녕하세요 선생님 감사하게 잘 배웠습니다 한 기지 너무 궁금한 게 있어 여쭈어 봅니다. 하지정맥에 스쿼트나 럿지 같은 운동 될까요 헬스장서 운동하는데 괜찮을 지 궁금합니다 ^^",
            bgColor: "#00BEEA"
        },
        {
            id: 16,
            nickname: "테브",
            question: "하지정맥류 생긴상태로 운동하면 왠지 모험하는 느낌일 것 같아요 ㅠㅠ 하체 할 때 마다 잘못되면 어떡하지 걱정도 될 것 같구요… 완치라는 개념이 있나요? 이 병두??",
            bgColor: "#373F57"
        },
        {
            id: 17,
            nickname: "준민이아빠ㅋ",
            question: "안녕하세여 하지정맥류가 있는 39세 남성인데요 살이 177에 98키로정도 나가서, 원래 산을 좋아해서 살 뺄려고 산을 한달 전부터 1시간30분 정도 5.6키로 왕복코스로 1주일에 2번에서 3번 운동 하고 있는데, 하지정맥류 있는 사람은 등산이 안 좋다고들 하셔서 안 해야 하는 게 맞는지 궁금 합니다. 그리고 등산을 해서 그런 건지 모르겠지만 오른쪽 엄지발가락이 좀 둔탁한 느낌이 나는데 혹시 연관이 있을 수도 있나요",
            bgColor: "#3F4987"
        },
        {
            id: 18,
            nickname: "드론",
            question: "저는 나이 59세 남자입니다. 어릴 적부터 팔을 보면 혈관이 거의 안보이더군요 특히 팔꿈치 안쪽에서 간호사가 체혈을 할 때, 핏줄이 안보여서 굉장히 애를 먹습니다. 그렇다고 내가 운동을 안 하는것도 아니고 팔굽혀펴기 부터 아령 알력기 등 상당히 운동도 하는데요. 지병으로는 당뇨가 있습니다. 팔에 혈관이 안보이는 이유를 알고 싶습니다. 물론 다리에도 혈관이 잘 안보입니다.",
            bgColor: "#4876EF"
        },
        {
            id: 19,
            nickname: "Paul Kim",
            question: "그런데 심부정맥 자체가 약한 경우는 어떻게 하나요?",
            bgColor: "#3F4987"
        }
    ];

    const cards = document.querySelector('.cards');
    const modalWrapper = document.querySelector('.modalWrapper');
    const modalCardOuter = document.querySelector('.modalCardOuter');
    const modalContainer = document.querySelector('.modalContainer');
    const modalContent = document.querySelector('.modalContent');

    const selectedCardNumber = document.querySelector('#selectedCardNumber');
    const selectedCardNickname = document.querySelector('#selectedCardNickname');
    const selectedCardQuestion = document.querySelector('#selectedCardQuestion');

    const cardSelect = (selectedId) => {
        // modal on
        modalWrapper.classList.add('on');

        const selectedCard = document.querySelector('._' + selectedId);
        if ( selectedCard ) {
            selectedCardNumber.innerText = selectedId + 1;
            selectedCardNickname.innerText = qNaDatas[selectedId].nickname;
            selectedCardQuestion.innerText = qNaDatas[selectedId].question;
            selectedCard.classList.add('disabled');
            selectedCard.removeAttribute('onclick');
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
        // modal off
        modalWrapper.classList.remove('on');

        selectedCardNumber.innerText = "";
        selectedCardNickname.innerText = "";
        selectedCardQuestion.innerText = "";
    }

    window.onclick = ( { target } ) => {
        if ( target === modalWrapper || target === modalContainer || target === modalCardOuter || target === modalContent ) {
            modalClose();
        }
    }

    const fullscreenOn = () => {
        document.documentElement.requestFullscreen();
    }
</script>
</body>
</html>
