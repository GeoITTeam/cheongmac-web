<style>
    .arteriopathyModal { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0, 0, 0, 0.4); display: none; }
    .arteriopathyModal.open { display: flex; flex-direction: column; justify-content: center; align-items: center; z-index: 10001; }
    .arteriopathyModal .container { position: relative; max-width: 600px; width: 100%; max-height: 80%; background: #FFFFFF; border-radius: 20px; overflow: hidden; animation: backInUp .6s cubic-bezier(.52, .08, .18, 1) forwards; }
    .arteriopathyModal .inner { height: 100%; display: flex; flex-direction: column; }
    .arteriopathyModal .content { overflow-y: scroll; }
    .arteriopathyModal .content::-webkit-scrollbar { display: none !important; } { overflow-y: scroll; }
    .arteriopathyModal .closeButton { padding-top: 20px; padding-bottom: 36px; display: flex; justify-content: center; }
    .arteriopathyModal .closeButton button { padding: 13px 0; width: 86%; border-radius: 8px; background: #F9642A; font-weight: bold; font-size: 18px; color: #FFFFFF; transition: all 0.15s ease;  }
    .arteriopathyModal .closeButton button:hover { transform: scale(0.985); opacity: 0.85; }

    @media screen and (max-width: 1140px) {
        .arteriopathyModal .container { width: calc(100% - 36px); border-radius: 12px; }
        .arteriopathyModal .closeButton button { padding: 11px 0; width: 89%; font-size: 12px;  }
    }
</style>

<div class="arteriopathyModal"></div>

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

        const isWhiteBackground = itemId === 0 || itemId === 1 || itemId === 2 || itemId === 3;


        arteriopathyModal.innerHTML = `
<div class="container">
    <div class="inner">
        <div class="content">
            <img src="https://cheongmaccdn.azureedge.net/medical/arteriopathy_popup_${itemId}.png" />
        </div>

        <div class="closeButton">
            <button onclick="arteriopathyModalClose()">닫기</button>
        </div>
    </div>
</div>
`;


        setTimeout(() => {
            const closeButton = document.querySelector('.arteriopathyModal .closeButton');

            if (isWhiteBackground) {
                closeButton.style.background = "#FFFFFF";
            } else {
                closeButton.style.background = "#F1F2F6";
            }
        }, 0)
    }

    function arteriopathyModalClose() {
        const arteriopathyModal = document.querySelector('.arteriopathyModal');
        if (arteriopathyModal) {
            arteriopathyModal.classList.remove('open');
            document.body.classList.remove('anti_scroll');
        }
    }
</script>
