<style>
    .arteriopathyModal { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0, 0, 0, 0.4); display: none; }
    .arteriopathyModal.open { display: flex; flex-direction: column; justify-content: center; align-items: center; z-index: 10001; }
    .arteriopathyModal .container { position: relative; width: 33.3vw; height: 82vh; padding: 100px; background: #FFFFFF; border-radius: 24px; overflow: hidden; font-family: "Noto Sans KR", Sans-serif, serif !important; line-height: 1; }
    .arteriopathyModal .inner { width: 100%; height: 100%; padding-bottom: 80px; overflow-x: hidden; overflow-y: scroll;  }
    .arteriopathyModal .inner .title { display: flex; align-items: flex-end; gap: 12px; }
    .arteriopathyModal .inner .title h1 { font-weight: 600; font-size: 40px; }
    .arteriopathyModal .inner .title h2 { font-weight: 500; font-size: 16px; }
    .arteriopathyModal .inner .desc { margin-top: 24px; }
    .arteriopathyModal .inner .desc p { word-break: break-word; font-size: 24px; }
    .arteriopathyModal .content { margin: 40px auto 0; width: 85%; }
    .arteriopathyModal .content .thumbnail { width: 100%; aspect-ratio: 16 / 9; }
    .arteriopathyModal .content .thumbnail img { width: 100%; height: 100%; object-fit: cover; }
    .arteriopathyModal .content .detail { margin-top: 40px; display: flex; gap: 40px; }
    .arteriopathyModal .content .detail .group { flex: 1; display: flex; flex-direction: column; }
    .arteriopathyModal .content .detail .groupTitle { display: flex; align-items: center; gap: 8px; }
    .arteriopathyModal .content .detail .groupTitle span { display: inline-block; width: 20px; aspect-ratio: 1 / 1; background: #333333; border-radius: 4px; }
    .arteriopathyModal .content .detail .groupTitle h1 {font-weight: bold; font-size: 26px; }
    .arteriopathyModal .content .detail .items { margin-top: 12px; display: flex; flex-direction: column; background: #F1F2F6; border-radius: 10px; }
    .arteriopathyModal .content .detail .item { position: relative; }
    .arteriopathyModal .content .detail .item:not(:last-child)::before { content: ''; position: absolute; bottom: 0; left: 0; width: 100%; height: 2px; background: #FFFFFF; }
    .arteriopathyModal .content .detail .item p { padding: 24px 36px; line-height: 150%; font-size: 24px; display: flex; align-items: center; }
    .arteriopathyModal .closeButton { position: absolute; top: 0; right: 0; width: 160px; aspect-ratio: 1 / 1; display: flex; justify-content: center; align-items: center; background: unset; }
    .arteriopathyModal .closeButton .buttonIcon { width: 66px; aspect-ratio: 1 / 1; display: flex; justify-content: center; align-items: center; border-radius: 50%; background: #7F7F7F; transition: all 0.15s ease; }
    .arteriopathyModal .closeButton:hover .buttonIcon { opacity: 0.7; transform: scale(0.98); }
    .arteriopathyModal .closeButton .buttonIcon svg { width: 17px; aspect-ratio: 1 / 1; fill: none; }
    .arteriopathyModal .closeButton .buttonIcon path { stroke: #FFFFFF; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

    @media screen and (max-width: 1600px) {
        .arteriopathyModal .content .detail .item p { font-size: 22px; }
        .arteriopathyModal .closeButton .buttonIcon { width: 60px; }
    }

    @media screen and (max-width: 1440px) {
        .arteriopathyModal .content .detail .item p { font-size: 20px; }
        .arteriopathyModal .closeButton .buttonIcon { width: 56px; }
    }

    @media screen and (max-width: 1140px) {
        .arteriopathyModal .container { width: calc(100vw - 40px); height: 90vh; padding: 60px 20px 40px; border-radius: 10px; }
        .arteriopathyModal .inner { padding-bottom: 40px; }
        .arteriopathyModal .inner .title { flex-direction: column; align-items: center; gap: 8px; }
        .arteriopathyModal .inner .title h1 { font-size: 28px; }
        .arteriopathyModal .inner .title h2 { font-size: 14px; }
        .arteriopathyModal .inner .desc { margin-top: 18px; }
        .arteriopathyModal .inner .desc p { line-height: 150%; word-break: keep-all; text-align: center; font-size: 16px; }
        .arteriopathyModal .content { margin: 24px auto 0; width: calc(100% - 40px); }
        .arteriopathyModal .content .detail { margin-top: 16px; flex-direction: column; gap: 16px; }
        .arteriopathyModal .content .detail .groupTitle { gap: 6px; }
        .arteriopathyModal .content .detail .groupTitle span { position: relative; top: 1.2px; width: 16px; }
        .arteriopathyModal .content .detail .groupTitle h1 { font-size: 16px; }
        .arteriopathyModal .content .detail .items { border-radius: 6px; }
        .arteriopathyModal .content .detail .item p { padding: 10px 16px; font-size: 13px; }
        .arteriopathyModal .closeButton { width: 72px; }
        .arteriopathyModal .closeButton .buttonIcon { width: 30px; }
        .arteriopathyModal .closeButton .buttonIcon svg { width: 10px; }
    }
</style>

<div class="arteriopathyModal"></div>

<script>
    const arteriopathyModalImgBaseUrl = "https://cheongmaccdn.azureedge.net/medical";
    const arteriopathyModalData = [
        {
            id: 0,
            titleKo: "하지동맥폐쇄증",
            titleEn: "Peripheral Arterial Occlusive Disease",
            desc: "동맥경화에 의한 서혜부와 무릎의 동맥이 좁아지는 경우가 가장 많습니다.",
            imgFileName: "arteriopathy_paod_03.png",
            firstGroup: {
                title: "특징",
                items: ["하지 동맥의 70% 이상 막혀야 증상이 나타남.", "일상적 다리 피로감과 혼돈하기 쉬움.", "척추디스크 증상과 비슷하여 오인하기 쉬움.", "?????"]
            },
            secondGroup: {
                title: "원인",
                items: ["선전척 기형에 의한 좌골 정맥 눌림-1", "선전척 기형에 의한 좌골 정맥 눌림-2", "선전척 기형에 의한 좌골 정맥 눌림-3", "선전척 기형에 의한 좌골 정맥 눌림-4"]
            }
        },
        {
            id: 1,
            titleKo: "동맥색전증",
            titleEn: "Arterial Embolism Disease",
            desc: "혈전이나 동맥경화반이 동맥에 걸려 혈류가 차단되어 발생하는 질환입니다.",
            imgFileName: "arteriopathy_paod_04.png",
            firstGroup: {
                title: "팔 다리에 생긴 경우",
                items: ["특별한 자각증상이 없음.", "팔, 다리의 차가움 및 따끔거림.", "혈색이 없어짐(창백한 피부)", "팔, 다리의 쇠약이나 힘이 없음."]
            },
            secondGroup: {
                title: "예방 및 주의사항",
                items: ["과일, 야채, 통곡물, 기름기 적은 식단.", "금연, 체중, 고혈압, 당뇨병의 관리", "혈전 원인의 근본적인 검사 필요.", "전문의 처방을 받은 아스피린 복용."]
            }
        },
        {
            id: 2,
            titleKo: "당뇨발과 합병증",
            titleEn: "Diabetic Foot Disease",
            desc: "당뇨병으로 신경장애, 혈관장애, 면역기관의 장애로 발생한 모든 합병증 입니다.",
            imgFileName: "arteriopathy_paod_05.png",
            firstGroup: {
                title: "바로 병원에 가야하는 증상",
                items: ["상처가 낫지 않는 발", "발적 동반 염증", "고름있는 상처", "차갑고 검은 상처"]
            },
            secondGroup: {
                title: "예방 및 관리",
                items: ["혈당관리, 금연, 발관리", "미온수로 깨끗이 씻기", "꼼꼼한 보습", "자세한 관찰"]
            }
        },
        {
            id: 3,
            titleKo: "버거씨병",
            titleEn: "Buerger's Disease",
            desc: "폐색성 혈전혈관염으로, 흡연에 의해 염증이 생겨 발생하는 질환입니다.",
            imgFileName: "arteriopathy_paod_06.png",
            firstGroup: {
                title: "주 요 증 상",
                items: ["손, 발 한랭감과 피부의 보라색 변색.", "손, 발 심한 통증 및 극심한 야간 통증.", "피부 표면의 붉은 응어리와 통증.", "피부 조직의 궤양과 괴사 진행."]
            },
            secondGroup: {
                title: "예방 및 관리",
                items: ["반드시 금연이 필요함.", "손, 발의 상처 주의와 보온유지. ", "고른 식단과 혈액 순환의 개선.", "규칙적인 생활과 정기적인 운동."]
            }
        },
        {
            id: 4,
            titleKo: "풍선성형술",
            titleEn: "Balloon Arteriopathy",
            desc: "좁아진 혈관 내에 카테터를 넣고 연결된  풍선을 부풀려 혈관을 넓히는 시술",
            imgFileName: "arteriopathy_06_01.png",
            firstGroup: {
                title: "특징",
                items: ["수술 시간이 짧고 비용이 저렴하다.", "치료 효과가 높고, 회복기간이 짧다.", "혈관벽 손상이 적어 합병증 위험이 낮다.", "다시 좁아지는 재협착의 가능성이 높다."]
            },
            secondGroup: {
                title: "예방 및 관리",
                items: ["1. 협착된 혈관에 가이드 와이어를 삽입.", "2. 풍선 카테터를 가이드 와이어 위로 이동.", "3. 풍선을 협착 부위로 이동시킨 후 팽창.", "4. 협착 부위를 넓혀 혈류 개선후 풍선 제거."]
            }
        },
        {
            id: 5,
            titleKo: "스텐트 삽입술",
            titleEn: "Stent Insertion",
            desc: "풍선확장술 시술 후  혈관 벽이 좁아지지 않도록 그물망의 스텐트를 삽입하는 시술",
            imgFileName: "arteriopathy_06_02.png",
            firstGroup: {
                title: "특징",
                items: ["비용이 저렴하고 조영제가 필요 없습니다.", "비용이 저렴하고 조영제가 필요 없습니다.", "비용이 저렴하고 조영제가 필요 없습니다.", "비용이 저렴하고 조영제가 필요 없습니다."]
            },
            secondGroup: {
                title: "방법",
                items: ["1. 협착된 혈관에 가이드 와이어를 삽입.", "2. 풍선을 용해 스텐트를 펼쳐 확장 ", "3. 스텐트를 협착 부위에 고정시키고 ", "4. 목걸이와 목을 가리는 옷은 피합니다."]
            }
        },
        {
            id: 6,
            titleKo: "혈관내 죽종 제거술",
            titleEn: "Endovascular Atherectomy",
            desc: "기계적 방법을 통해 혈관 벽에 있는 죽종 조직을 제거하여 혈관의 내경을 확대하는 시술",
            imgFileName: "arteriopathy_06_03.png",
            firstGroup: {
                title: "특징",
                items: ["비용이 저렴하고 조영제가 필요 없습니다.", "비용이 저렴하고 조영제가 필요 없습니다.", "비용이 저렴하고 조영제가 필요 없습니다.", "비용이 저렴하고 조영제가 필요 없습니다."]
            },
            secondGroup: {
                title: "방법",
                items: ["1. 목걸이와 목을 가리는 옷은 피합니다.", "2. 목걸이와 목을 가리는 옷은 피합니다.", "3. 목걸이와 목을 가리는 옷은 피합니다.", "4. 목걸이와 목을 가리는 옷은 피합니다."]
            }
        },
        {
            id: 7,
            titleKo: "혈전제거술",
            titleEn: "stent insertion",
            desc: "혈관을 열어서 혈전을 제거하는 수술적 방법과  도관을 통한 용해 및 흡입하는 기계적 시술",
            imgFileName: "arteriopathy_06_04.png",
            firstGroup: {
                title: "특징",
                items: ["비용이 저렴하고 조영제가 필요 없습니다.", "비용이 저렴하고 조영제가 필요 없습니다.", "비용이 저렴하고 조영제가 필요 없습니다.", "비용이 저렴하고 조영제가 필요 없습니다."]
            },
            secondGroup: {
                title: "방법",
                items: ["1. 목걸이와 목을 가리는 옷은 피합니다.", "2. 목걸이와 목을 가리는 옷은 피합니다.", "3. 목걸이와 목을 가리는 옷은 피합니다.", "4. 목걸이와 목을 가리는 옷은 피합니다."]
            }
        },
        {
            id: 8,
            titleKo: "혈관 우회로 조성술",
            titleEn: "Bypass Surgery",
            desc: "다른 부위의 동맥을 이용, 막힌 혈관에 연결하여 혈액 순환이 되도록 하는 수술",
            imgFileName: "arteriopathy_06_05.png",
            firstGroup: {
                title: "특징",
                items: ["비용이 저렴하고 조영제가 필요 없습니다.", "비용이 저렴하고 조영제가 필요 없습니다.", "비용이 저렴하고 조영제가 필요 없습니다.", "비용이 저렴하고 조영제가 필요 없습니다."]
            },
            secondGroup: {
                title: "방법",
                items: ["1. 목걸이와 목을 가리는 옷은 피합니다.", "2. 목걸이와 목을 가리는 옷은 피합니다.", "3. 목걸이와 목을 가리는 옷은 피합니다.", "4. 목걸이와 목을 가리는 옷은 피합니다."]
            }
        },
        {
            id: 9,
            titleKo: "고압산소치료",
            titleEn: "Hyperbaric Oxygen Therapy",
            desc: "대기보다 높은 고농도의 산소를 전신의 세포에 공급하여 손상된 장기 및 조직세포를 치유",
            imgFileName: "arteriopathy_06_06.png",
            firstGroup: {
                title: "특징",
                items: ["비용이 저렴하고 조영제가 필요 없습니다.", "비용이 저렴하고 조영제가 필요 없습니다.", "비용이 저렴하고 조영제가 필요 없습니다.", "비용이 저렴하고 조영제가 필요 없습니다."]
            },
            secondGroup: {
                title: "방법",
                items: ["1. 목걸이와 목을 가리는 옷은 피합니다.", "2. 목걸이와 목을 가리는 옷은 피합니다.", "3. 목걸이와 목을 가리는 옷은 피합니다.", "4. 목걸이와 목을 가리는 옷은 피합니다."]
            }
        },
        {
            id: 10,
            titleKo: "스텐트 그라프트 삽입술",
            titleEn: "Endovascular Aneurysm Repair",
            desc: "사타구니의 대퇴동맥으로 직물로 둘러쌓인 금속망의 지지대를 복부 대동류에 삽입하는 시술",
            imgFileName: "arteriopathy_10_01.png",
            firstGroup: {
                title: "특 징",
                items: ["전신 마취 및 개복 수술의 고위험 환자에게 시행.", "통증이 거의 없고 합병증 발생율이 낮다.", "수술 시간과 수술 후 회복 기간이 빠르다.", "6개월 주기의 장기적인 결과 관찰 필수."]
            },
            secondGroup: {
                title: "방 법",
                items: ["1. 국소마취 후 최소 침습으로 진행.", "2. 사타구니 부근의 혈관으로 유도관 삽입.", "3. 발생한 부위에 스텐트 그라프트를 위치.", "4. 혈관벽에 잘 밀착 되도록 고정 후 혈류 확인."]
            }
        },
        {
            id: 11,
            titleKo: "복부 대동맥류 개복수술",
            titleEn: "Abdominal Aortic Aneurysm",
            desc: "흉복부를 개복하여 대동맥류를 제거하고 반영구적인 인조혈관으로 대체 연결하는 수술",
            imgFileName: "arteriopathy_10_02.png",
            firstGroup: {
                title: "특 징",
                items: ["젊은 환자나 건강 상태가 좋은 환자에게 적용.", "파열 가능성이 크거나 팽창 속도가 빠른 경우 시행.", "수술 중 심장, 폐, 신장에 합병증 위험 있다.", "감염 문제 없을 경우 영구적으로 사용할 수 있다."]
            },
            secondGroup: {
                title: "방 법",
                items: ["1. 전신 마취 후 흉복부 절개에 의한 개복.", "2. 정상 복부 대동맥 부위를 일시적으로 차단.", "3. 늘어난 대동맥류 부위를 절개 및 제거.", "4. 인공혈관을 병변이 없는 부분와 연결 봉합."]
            }
        },
    ]
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const arteriopathyModal = document.querySelector('.arteriopathyModal');

        arteriopathyModal.addEventListener('click', function (event) {
            if (!event.target.closest('.container')) {
                arteriopathyModalClose();
            }
        });
    });

    function updateArteriopathyModal(itemId) {
        const arteriopathyModal = document.querySelector('.arteriopathyModal');
        const data = arteriopathyModalData.find(d => d.id === itemId);

        console.log("itemId: ", itemId)
        console.log("data: ", data);

        if (!data) return;

        arteriopathyModal.innerHTML = `
        <div class="container">
            <div class="inner">
                <div class="title">
                    <h1>${data.titleKo}</h1>
                    <h2>${data.titleEn}</h2>
                </div>
                <div class="desc">
                    <p>${data.desc}</p>
                </div>
                <div class="content">
                    <div class="thumbnail">
                        <img src="${arteriopathyModalImgBaseUrl}/${data.imgFileName}" />
                    </div>
                    <div class="detail">
                        <div class="group firstGroup">
                            <div class="groupTitle">
                                <span></span>
                                <h1>${data.firstGroup.title}</h1>
                            </div>
                            <ul class="items">
                                ${data.firstGroup.items.map(item => `<li class="item"><p>${item}</p></li>`).join('')}
                            </ul>
                        </div>
                        <div class="group secondGroup">
                            <div class="groupTitle">
                                <span></span>
                                <h1>${data.secondGroup.title}</h1>
                            </div>
                            <ul class="items">
                                ${data.secondGroup.items.map(item => `<li class="item"><p>${item}</p></li>`).join('')}
                            </ul>
                        </div>
                    </div>
                </div>
                <button class="closeButton" onclick="arteriopathyModalClose()">
                    <div class="buttonIcon">
                        <svg viewBox="0 0 17 17">
                            <path d="M1 1L16 16M16 1L1 16" />
                        </svg>
                    </div>
                </button>
            </div>
        </div>
        `;


        setTimeout(()=>{
            const deviceWidth = window.innerWidth;
            if ( deviceWidth >= 1140 ) {
                equalizeItemsHeight()
            }
        }, 0);
    }



    function equalizeItemsHeight() {
        const firstGroupItems = document.querySelectorAll('.arteriopathyModal .firstGroup .item p');
        const secondGroupItems = document.querySelectorAll('.arteriopathyModal .secondGroup .item p');

        firstGroupItems.forEach((item, index) => {
            if (secondGroupItems[index]) {
                const maxHeight = Math.max(item.clientHeight, secondGroupItems[index].clientHeight);
                item.style.height = `${maxHeight}px`;
                secondGroupItems[index].style.height = `${maxHeight}px`;
            }
        });
    }

    function arteriopathyModalClose() {
        const arteriopathyModal = document.querySelector('.arteriopathyModal');
        if (arteriopathyModal) {
            arteriopathyModal.classList.remove('open');
            document.body.classList.remove('anti_scroll');
        }
    }
</script>
