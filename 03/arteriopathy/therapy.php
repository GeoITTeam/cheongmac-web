<section class="arteriopathyTherapy anime_maintitle">
    <div class="content">
        <div class="mainTitle">
            <div class="title">
                <h2>Peripheral Arterial Occlusive Disease Therapy</h2>
                <h1>말초동맥폐쇄증 치료</h1>
            </div>
            <p>혈관외과 전문의의 전문성과 숙련된 의료기술로 맞춤형 치료가 가능합니다.</p>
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
    const arteriopathyTherapyData = [
        { id: 4, imgFileName: "arteriopathy_06_01.png", title: "풍선성형술", desc: "좁아진 혈관 내에 카테터를 넣고 연결된 풍선을 부풀려 혈관을 넓히는 시술" },
        { id: 5, imgFileName: "arteriopathy_06_02.png", title: "스텐트 삽입술", desc: "풍선확장술 시술 후  혈관 벽이 좁아지지 않도록 그물망의 스텐트를 삽입하는 시술" },
        { id: 6, imgFileName: "arteriopathy_06_03.png", title: "죽종 제거술", desc: "기계적 방법을 통해 혈관 벽에 있는 죽종 조직을 제거하여 혈관의 내경을 확대하는 시술" },
        { id: 7, imgFileName: "arteriopathy_06_04.png", title: "혈전 제거술", desc: "혈관을 열어서 혈전을 제거하는 수술적 방법과  도관을 통한 용해 및 흡입하는 기계적 시술" },
        { id: 8, imgFileName: "arteriopathy_06_05.png", title: "혈관 우회로 조성술", desc: "다른 부위의 동맥을 이용, 막힌 혈관에 연결하여 혈액 순환이 되도록 하는 수술" },
        { id: 9, imgFileName: "arteriopathy_06_06.png", title: "고압산소치료", desc: "대기보다 높은 고농도의 산소를 전신의 세포에 공급하여 손상된 장기 및 조직세포를 치유" },
    ];
</script>

<script>
    const arteriopathyTherapyNavs = document.querySelector('.arteriopathyTherapy .navs');
    const arteriopathyTherapyItems = document.querySelector('.arteriopathyTherapy .items');

    arteriopathyTherapyData.forEach((item, index) => {
        const itemDiv = document.createElement('div');
        itemDiv.className = 'item swiper-slide';

        const div = document.createElement('div');
        div.className = 'thumbnail';

        const img = document.createElement('img');
        img.src = `https://cheongmac.blob.core.windows.net/medical/${item.imgFileName}`;
        img.alt = `arteriopathy_02_0${item.id}`;

        const h1 = document.createElement('h1');
        h1.textContent = item.title;

        const p = document.createElement('p');
        p.textContent = item.desc;

        div.appendChild(img);
        itemDiv.appendChild(div);
        itemDiv.appendChild(h1);
        itemDiv.appendChild(p);

        arteriopathyTherapyItems.appendChild(itemDiv);

        const navButton = document.createElement('button');
        navButton.textContent = item.title;
        navButton.onclick = function() {
            arteriopathyTherapySwiper.slideTo(index);
        };
        arteriopathyTherapyNavs.appendChild(navButton);

        itemDiv.addEventListener('click', function () {
            const arteriopathyModal = document.querySelector('.arteriopathyModal');
            if (arteriopathyModal) {
                arteriopathyModal.classList.add('open');
                updateArteriopathyModal(item.id);
                document.body.classList.add('anti_scroll');
            }
        });
    });

    if ( window.innerWidth > 1140 ) {
        for (let i = 0; i < 2; i++) {
            const dummyDiv = document.createElement('div');
            dummyDiv.className = 'item swiper-slide';
            dummyDiv.style.visibility = 'hidden';
            arteriopathyTherapyItems.appendChild(dummyDiv);
        }
    }


    const swiperContainer = document.createElement('div');
    swiperContainer.className = 'arteriopathyTherapySwiper swiper';
    const swiperWrapper = document.createElement('div');
    swiperWrapper.className = 'swiper-wrapper';

    while (arteriopathyTherapyItems.firstChild) {
        swiperWrapper.appendChild(arteriopathyTherapyItems.firstChild);
    }
    swiperContainer.appendChild(swiperWrapper);
    arteriopathyTherapyItems.appendChild(swiperContainer);

    const arteriopathyTherapySwiper = new Swiper(".arteriopathyTherapySwiper", {
        slidesPerView: 1.25,
        spaceBetween: 20,
        grabCursor: true,
        breakpoints: {
            1140: {
                slidesPerView: 3.3,
                spaceBetween: 20
            }
        },
        on: {
            init: function() {
                this.slides[0].classList.add('active');
                let firstNavButton = document.querySelector('.arteriopathyTherapy .navs button');
                if (firstNavButton) {
                    firstNavButton.classList.add('active');
                }
            },
            slideChange: function () {
                let activeIndex = this.realIndex;
                let navButtons = document.querySelectorAll('.arteriopathyTherapy .navs button');
                navButtons.forEach((button, index) => {
                    if (index === activeIndex) {
                        button.classList.add('active');
                    } else {
                        button.classList.remove('active');
                    }
                });
            }
        }
    });
</script>
