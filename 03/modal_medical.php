<style>
    @keyframes backInUp { 0% { transform: translateY(1200px) scale(.7); } 80% { transform: translateY(0) scale(.7); } to { transform: scale(1); } }
    .modalMedical { position: fixed; z-index: -10; left: 0; top: 0; width: 100%; height: 100vh; display: flex; justify-content: center; align-items: center; opacity: 0; transition: background-color 1s; }
    .modalMedical .outer { position: relative; max-width: 1320px; width: 100%; height: 100%; display: flex; justify-content: center; align-items: center; transform: translateY(-100%); transition: all .3s; }
    .modalMedical .inner { position: relative; padding: 48px; width: 100%; height: 80%; background-color: #FEFEFE; border-radius: 12px; overflow-y: scroll; }
    .modalMedical .modalCloseBtn { position: fixed; top: 10%; right: 0; width: 100px; height: 100px; border-radius: 12px; background-color: transparent; font-size: 44px; }
    .modalMedical .item { display: none; height: 100vh; }
    .modalMedical .item.view { display: flex; }
    .modalMedical.open { z-index: 10000; opacity: 1; background-color: rgba(0, 0, 0, 0.35); }
    .modalMedical.open .outer { animation: backInUp .6s cubic-bezier(.52, .08, .18, 1) forwards; }
</style>

<!--
<div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 9999; width: 100%; height: 100vh; display: flex; justify-content: center; align-items: center;">
    <button onclick="modalOpen('.item._1')" style="padding: 12px 24px; background-color: rgba(0, 0, 0, .7); color: #FFFFFF; font-size: 24px; border-radius: 8px;">모달 열기</button>
</div>
-->

<div class="modalMedical">
    <div class="outer">
        <div class="inner">
            <div class="item _1">MODAL 1</div>
            <div class="item _2">MODAL 2</div>
            <div class="item _3">MODAL 3</div>
            <div class="item _4">MODAL 4</div>
            <div class="item _5">MODAL 5</div>
            <button class="modalCloseBtn" onclick="modalClose()">&times;</button>
        </div>
    </div>
</div>

<script>
    const body = document.querySelector('body');
    const modalMedical = document.querySelector('.modalMedical');
    const modals = document.querySelectorAll('.modalMedical .item');

    const modalOpen = (target) => {
        const modalTarget = document.querySelector(target);
        modalTarget.classList.add('view');
        modalMedical.classList.add('open');
        body.classList.add('anti_scroll');
    }

    const modalClose = () => {
        modals.forEach((modal) => {
            modal.classList.remove('view');
        });

        body.classList.remove('anti_scroll');
        modalMedical.classList.remove('open');
    }

    window.onclick = function ( { target } ) {
        if (target === modalMedical) {
            modalClose();
        }
    }
</script>
