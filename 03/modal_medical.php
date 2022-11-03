<?php
$IMG_BASE_URL = 'https://cheongmac.blob.core.windows.net/medical';

/* 2022.10.31 기준 모달
- 보존적치료: modalConservativeCare
- 발거술: modalExtraction
- 레이저: modalEVLA
- 고주파: modalHighFrequency
- 복합치료: modalCombinationTherapy
- 클라리베인: modalClarivein
- 베나실: modalVenaSeal
- 경화요법: modalSclerotherapy

- 혈관 3D CT: modalBloodVesselCT
- 경동맥초음파: modalCarotidUltrasound
- 안지오시스템: modalAngiolab
- 투석혈관 개통시술: modalOpening
- 투석혈관 조성술: modalAngioplasty
- 교정수술: modalCorrective
- 상완동맥지수검사: modalABI
 */
?>

<style>
    @import url('http://fonts.googleapis.com/earlyaccess/notosanskr.css');
    @keyframes backInUp { 0% { transform: translateY(1200px) scale(.7); } 80% { transform: translateY(0) scale(.7); } to { transform: scale(1); } }
    .modalMedical ::-webkit-scrollbar { display: none !important; }
    .modalMedical { position: fixed; z-index: -10; left: 0; top: 0; width: 100%; height: 100vh; display: flex; justify-content: center; align-items: center; opacity: 0; transition: background-color 1s; }
    .modalMedical .outer { position: relative; max-width: 600px; width: 100%; height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center; transform: translateY(-100%); transition: all .3s; }
    .modalMedical .inner { position: relative; display: flex; flex-direction: column; width: 100%; max-height: 80%; background-color: #FEFEFE; border-radius: 20px; overflow: hidden; }
    .modalMedical .content { /* padding-bottom: 68px; */ position: relative; overflow-y: scroll; }
    .modalMedical .modalClose { padding: 16px 0 20px; position: relative; display: flex; justify-content: center; }
    .modalMedical .modalClose::before { /* content: ''; */ position: absolute; bottom: 100%; left: 50%; transform: translateX(-50%); width: 100%; height: 104px; background: linear-gradient(180deg, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 1) 80%); }
    .modalMedical .modalCloseBtn { padding: 8px 40px; font-size: 18px; border-radius: 108px; background-color: #F8642A; color: #FFFFFF; }
    .modalMedical.open { z-index: 10000; opacity: 1; background-color: rgba(0, 0, 0, 0.35); }
    .modalMedical.open .outer { animation: backInUp .6s cubic-bezier(.52, .08, .18, 1) forwards; }

    @media screen and (max-width: 1140px) {
        .modalMedical .outer { padding: 0 36px; }
        .modalMedical .inner { height: unset; box-shadow: 0 1px 4px rgba(0, 0, 0, .05); border-radius: unset; transform: unset; }
        .modalMedical .inner::after { content: unset; }
        .modalMedical .modalClose { padding: 12px 0 16px; }
        .modalMedical .modalClose::before { /* height: 52px; */ }
        .modalMedical .modalCloseBtn { padding: 6px 24px; font-size: 12px; }
    }
</style>

<div class="modalMedical">
    <div class="outer">
        <div class="inner">
            <div class="content">
                <img class="modalImage" src="" alt="modalImage" />
            </div>
            <div class="modalClose">
                <button class="modalCloseBtn" onclick="medicalModalClose()">닫기</button>
            </div>
        </div>
    </div>
</div>

<script>
    const body = document.querySelector('body');
    const modalMedical = document.querySelector('.modalMedical');
    const modalOuter = document.querySelector('.modalMedical .outer');
    const modalContent = document.querySelector('.modalMedical .content');
    const modalImage = document.querySelector('.modalImage');

    const medicalModalOpen = (target, selectedIndex) => {
        if ( !target ) {
            return;
        }
        const selectedModalImageUrl = '<?=$IMG_BASE_URL?>' + "/" + target + ".png";
        modalImage.src = selectedModalImageUrl;
        modalMedical.classList.add('open');
        body.classList.add('anti_scroll');

        if ( selectedIndex ) {
            const medicalTreatmentSlide = document.querySelector('.medicalTreatmentSlide').swiper;
            medicalTreatmentSlide.slideTo(selectedIndex);
        }

    }

    const medicalModalClose = () => {
        body.classList.remove('anti_scroll');
        modalMedical.classList.remove('open');
        $(modalContent).scrollTop(0);
    }

    window.onclick = ( { target } ) => {
        if ( target === modalMedical || target === modalOuter ) {
            medicalModalClose();
        }
    }
</script>
