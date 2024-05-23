<section class="arteriopathySymptom anime_maintitle">
    <div class="content">
        <div class="mainTitle">
            <div class="title">
                <h2>Peripheral Arterial Occlusive Disease Symptom</h2>
                <h1>말초동맥폐쇄증 증상</h1>
            </div>
            <p>혈액이 말초까지 흐르지 못해 산소와 영양분이 공급되지 않아 나타나는 상태 입니다.</p>
        </div>

        <div class="description">
            <div class="inner">
                <div class="items"></div>

                <div id="arteriopathySelfDiagnosis" class="selfDiagnosis anime_maintitle">
                    <div class="mainTitle">
                        <p>말초동맥폐쇄증이 의심 된다면 자가진단 해보세요.</p>
                    </div>

                    <div class="addition">
                        <img src="<?=$IMG_BASE_URL?>/arteriopathy_01_ico_check.png" alt="icon_checkCircle">
                        <h1>2가지 이상 해당되면 전문의 진료가 필요합니다.</h1>
                    </div>

                    <div class="description">
                        <div class="inner">
                            <div class="detail">
                                <div class="column">
                                    <button>걷거나 달릴 때 다리에 통증‧경련이 있다.</button>
                                    <button>휴식을 취하면, 증상이 금방 사라진다.</button>
                                    <button>다리의 근육 경련이 있고 절뚝거린다.</button>
                                    <button>팔과 다리에 생긴 상처가 잘 낫지 않는다.</button>
                                    <button>팔과 다리가 차갑고, 시리고 저린다.</button>
                                    <button>손, 발이 창백해지면서 푸르스름하게 변했다.</button>
                                    <button>사지의 감각이 다른 부위보다 저하된 경우</button>
                                </div>
                                <div class="column">
                                    <img src="<?=$IMG_BASE_URL?>/02_selfDiagnosisSun.png" class="weatherSun" alt="02_selfDiagnosisSun">
                                    <img src="<?=$IMG_BASE_URL?>/02_selfDiagnosisCloud.png" class="weatherCloud" alt="02_selfDiagnosisCloud">
                                    <img src="<?=$IMG_BASE_URL?>/02_selfDiagnosisRain.png" class="weatherRain" alt="02_selfDiagnosisRain">
                                    <img src="<?=$IMG_BASE_URL?>/02_selfDiagnosisThunder.png" class="weatherThunder" alt="02_selfDiagnosisThunder">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



            </div>
        </div>
    </div>
</section>

<script>
    const diseaseData = [
        { id: 1, imgFileName: "arteriopathy_04_01.png", title: "다리의 경련과 통증" },
        { id: 2, imgFileName: "arteriopathy_04_02.png", title: "팔, 다리의 상처 지연" },
        { id: 3, imgFileName: "arteriopathy_04_03.png", title: "수족 냉증과 저림" },
        { id: 4, imgFileName: "arteriopathy_04_04.png", title: "피부 변색 및 무감각" },
    ];
</script>

<script>
    const arteriopathySymptomItems = document.querySelector('.arteriopathySymptom .items');

    if ( arteriopathySymptomItems ) {
        diseaseData.forEach(item => {
            const itemDiv = document.createElement('div');
            itemDiv.className = 'item';

            const img = document.createElement('img');
            img.src = `https://cheongmac.blob.core.windows.net/medical/${item.imgFileName}`;
            img.alt = `arteriopathy_02_0${item.id}`;

            const span = document.createElement('span');
            span.textContent = item.title;

            itemDiv.appendChild(img);
            itemDiv.appendChild(span);

            arteriopathySymptomItems.appendChild(itemDiv);
        });
    }



    // 자가진단
    const arteriopathyWeatherSun = document.querySelector('#arteriopathySelfDiagnosis .weatherSun');
    const arteriopathyWeatherCloud = document.querySelector('#arteriopathySelfDiagnosis .weatherCloud');
    const arteriopathyWeatherRain = document.querySelector('#arteriopathySelfDiagnosis .weatherRain');
    const arteriopathyWeatherThunder = document.querySelector('#arteriopathySelfDiagnosis .weatherThunder');
    const arteriopathyQuestion = document.querySelectorAll('#arteriopathySelfDiagnosis button');

    const arteriopathyWeatherXVariable = 7;
    const arteriopathyWeatherYVariable = 6.2;
    const arteriopathyWeatherScaleVariable = 0.132;

    const arteriopathyWeatherSunStyle = [
        { "id": 0, "x": `0%`, "y": `0%`, "scale": 1, opacity: 1 },
        { "id": 1, "x": `${arteriopathyWeatherXVariable * 4}%`, "y": `${arteriopathyWeatherYVariable * 4}%`, "scale": `${1 - arteriopathyWeatherScaleVariable * 3}`, opacity: 1 },
        { "id": 2, "x": `${arteriopathyWeatherXVariable}%`, "y": `${arteriopathyWeatherYVariable * 2}%`, "scale": `${1 - arteriopathyWeatherScaleVariable * 6}`, opacity: 1 },
        { "id": 3, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        { "id": 4, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
    ]

    const arteriopathyWeatherCloudStyle = [
        { "id": 0, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        { "id": 1, "x": `0%`, "y": `0%`, "scale": 1, opacity: 1 }, /* appear */
        { "id": 2, "x": `0%`, "y": `0%`, "scale": 1, opacity: 1 }, /* moveUp */
        { "id": 3, "x": `0%`, "y": `${arteriopathyWeatherYVariable * 4}%`, "scale": 1, opacity: 1 },
        { "id": 4, "x": `0%`, "y": `${arteriopathyWeatherYVariable * 4}%`, "scale": 1, opacity: 1 },
    ]

    const arteriopathyWeatherRainStyle = [
        { "id": 0, "x": `0%`, "y": `31%`, opacity: 0 },
        { "id": 1, "x": `0%`, "y": `31%`, opacity: 0 },
        { "id": 2, "x": `0%`, "y": `31%`, opacity: 0 },
        { "id": 3, "x": `0%`, "y": `-60%`, opacity: 1 }, /* appear */
        { "id": 4, "x": `0%`, "y": `-60%`, opacity: 0 },
    ]

    const arteriopathyWeatherThunderStyle = [
        { "id": 0, "x": `0%`, "y": `24.8%`, opacity: 0 },
        { "id": 1, "x": `0%`, "y": `24.8%`, opacity: 0 },
        { "id": 2, "x": `0%`, "y": `24.8%`, opacity: 0 },
        { "id": 3, "x": `0%`, "y": `24.8%`, opacity: 0 },
        { "id": 4, "x": `0%`, "y": `-60%`, opacity: 1 }, /* moveDown */
    ]

    if ( arteriopathyQuestion ) {
        arteriopathyQuestion.forEach((ele) => {
            ele.addEventListener('click', (e) => {
                ele.classList.toggle('selfCheck');

                const selfCheckLength = document.querySelectorAll('.selfCheck').length;

                if ( selfCheckLength === 3 ) {
                    arteriopathyWeatherRain.classList.add('active');
                } else if ( selfCheckLength >= 4 ) {
                    arteriopathyWeatherThunder.classList.add('active');
                } else {
                    arteriopathyWeatherRain.classList.remove('active');
                    arteriopathyWeatherThunder.classList.remove('active');
                }

                /* sun */
                arteriopathyWeatherSun.style.transform = `translate(calc(-50% - ${arteriopathyWeatherSunStyle[selfCheckLength].x}), calc(-50% - ${arteriopathyWeatherSunStyle[selfCheckLength].y})) scale(${arteriopathyWeatherSunStyle[selfCheckLength].scale})`;
                arteriopathyWeatherSun.style.opacity = `${arteriopathyWeatherSunStyle[selfCheckLength].opacity}`;
                /* cloud */
                arteriopathyWeatherCloud.style.transform = `translate(calc(-50% - ${arteriopathyWeatherCloudStyle[selfCheckLength].x}), calc(-50% - ${arteriopathyWeatherCloudStyle[selfCheckLength].y})) scale(${arteriopathyWeatherCloudStyle[selfCheckLength].scale})`;
                arteriopathyWeatherCloud.style.opacity = `${arteriopathyWeatherCloudStyle[selfCheckLength].opacity}`;
                /* rain */
                arteriopathyWeatherRain.style.transform = `translate(calc(-50% - ${arteriopathyWeatherRainStyle[selfCheckLength].x}), calc(-50% - ${arteriopathyWeatherRainStyle[selfCheckLength].y}))`;
                arteriopathyWeatherRain.style.opacity = `${arteriopathyWeatherRainStyle[selfCheckLength].opacity}`;
                /* thunder */
                arteriopathyWeatherThunder.style.transform = `translate(calc(-50% - ${arteriopathyWeatherThunderStyle[selfCheckLength].x}), calc(-50% - ${arteriopathyWeatherThunderStyle[selfCheckLength].y}))`;
                arteriopathyWeatherThunder.style.opacity = `${arteriopathyWeatherThunderStyle[selfCheckLength].opacity}`;
            });
        });
    }
</script>
