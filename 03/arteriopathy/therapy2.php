<section class="arteriopathyTherapy2 anime_maintitle">
    <div class="content">
        <div class="mainTitle">
            <div class="title">
                <h2>Abdominal Aortic Aneurysm Disease Diagnosis Therapy</h2>
                <h1>복부대동맥류 치료</h1>
            </div>
            <p>분야별 전문의 협진 시스템 및 선진 의료 기술로 안전한 치료를 우선으로 합니다.</p>
        </div>

        <div class="description">
            <div class="inner">
                <div class="navs"></div>
                <div class="items"></div>
            </div>
        </div>
    </div>
</section>

<script>
    const arteriopathyTherapy2Data = [
        { id: 10, imgFileName: "arteriopathy_10_01.png", title: "스텐트 그라프트 삽입술", desc: "사타구니의 대퇴동맥으로 인조혈관에 직물로 둘러쌓인 금속망을 대동맥류에 삽입하는 시술" },
        { id: 11, imgFileName: "arteriopathy_10_02.png", title: "복부 대동맥류 개복수술", desc: "흉복부를 개복하여 대동맥류를 제거하고 반영구적인 인조혈관으로 대체 연결하는 수술" },
    ];
</script>

<script>
    const arteriopathyTherapy2Navs = document.querySelector('.arteriopathyTherapy2 .navs');
    const arteriopathyTherapy2Items = document.querySelector('.arteriopathyTherapy2 .items');

    arteriopathyTherapy2Data.forEach((item, index) => {
        const itemDiv = document.createElement('div');
        itemDiv.className = 'item swiper-slide';

        const div = document.createElement('div');
        div.className = 'thumbnail';

        const img = document.createElement('img');
        img.src = `https://cheongmac.blob.core.windows.net/medical/${item.imgFileName}`;
        img.alt = `arteriopathy_10_0${item.id}`;

        const h1 = document.createElement('h1');
        h1.textContent = item.title;

        const p = document.createElement('p');
        p.textContent = item.desc;

        div.appendChild(img);
        itemDiv.appendChild(div);
        itemDiv.appendChild(h1);
        itemDiv.appendChild(p);

        arteriopathyTherapy2Items.appendChild(itemDiv);

        const navButton = document.createElement('button');
        navButton.textContent = item.title;
        navButton.onclick = function() {
            swiper.slideTo(index);
        };
        arteriopathyTherapy2Navs.appendChild(navButton);

        itemDiv.addEventListener('click', function () {
            const arteriopathyModal = document.querySelector('.arteriopathyModal');
            if (arteriopathyModal) {
                arteriopathyModal.classList.add('open');
                updateArteriopathyModal(item.id);
                document.body.classList.add('anti_scroll');
            }
        });
    });

    const swiperContainer2 = document.createElement('div');
    swiperContainer2.className = 'arteriopathyTherapy2Swiper swiper';
    const swiperWrapper2 = document.createElement('div');
    swiperWrapper2.className = 'swiper-wrapper';

    while (arteriopathyTherapy2Items.firstChild) {
        swiperWrapper2.appendChild(arteriopathyTherapy2Items.firstChild);
    }
    swiperContainer2.appendChild(swiperWrapper2);
    arteriopathyTherapy2Items.appendChild(swiperContainer2);

    const arteriopathyTherapy2Swiper = new Swiper(".arteriopathyTherapy2Swiper", {
        slidesPerView: 1.2,
        spaceBetween: 20,
        grabCursor: true,
        breakpoints: {
            1140: {
                slidesPerView: 2,
                spaceBetween: 30
            }
        },
        on: {
            init: function() {
                this.slides[0].classList.add('active');
                let firstNavButton = document.querySelector('.arteriopathyTherapy2 .navs button');
                if (firstNavButton) {
                    firstNavButton.classList.add('active');
                }
            },
            slideChange: function () {
                let activeIndex = this.realIndex;
                let navButtons = document.querySelectorAll('.arteriopathyTherapy2 .navs button');
                navButtons.forEach((button, index) => {
                    if (index === activeIndex) {
                        button.classList.add('active');
                    } else {
                        button.classList.remove('active');
                    }
                });

                updateActiveState(this.realIndex);
            },
        }
    });
</script>

<script>
    const items = document.querySelectorAll('.arteriopathyTherapy2 .item');
    const navButtons = document.querySelectorAll('.arteriopathyTherapy2 .navs button');
    let currentSlideIndex = 0;

    if (window.innerWidth >= 1140) {
        items.forEach((item, index) => {
            item.addEventListener('mouseenter', function() {
                updateActiveState(index);
                currentSlideIndex = index;
            });
        });

        navButtons.forEach((button, index) => {
            button.addEventListener('mouseenter', function() {
                updateActiveState(index);
                currentSlideIndex = index;
            });

        });
    } else {
        navButtons.forEach((button, index) => {
            button.addEventListener('click', function() {
                arteriopathyTherapy2Swiper.slideTo(index);
                updateActiveState(index);
            });
        });
    }

    function updateActiveState(activeIndex) {
        items.forEach(i => i.classList.remove('active'));
        navButtons.forEach(button => button.classList.remove('active'));

        items[activeIndex].classList.add('active');
        navButtons[activeIndex].classList.add('active');
    }
</script>

<script></script>
