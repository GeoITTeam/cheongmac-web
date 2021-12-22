<script>

    function diagnosis_close() {
        let $modal_wrap = $('#diagnosis_modal_wrap');
        $modal_wrap.hide();
        $('#header').show();
    }

    function diagnosis_modal_open(obj) {
        // 변수관리
        let $theme_num = obj,
            $test_url = '',
            $modal_wrap = $('#diagnosis_modal_wrap'),
            $modal_close = $('#diagnosis_close');

        // 옵션확인
        if ( $theme_num == 'varicose' ) {
            $test_url = 'https://xn--6j1bm74b.com/';
        } else if ( $theme_num == 'recomendation' ) {
            $test_url = 'https://xn--6j1bm74b.com/recommendation';
        } else if ( $theme_num == 'uterus' ) {
            window.open("https://blog.naver.com/yeshazi/222601589702");
            return;
            // $test_url = 'https://xn--6j1bm74b.com/uterus';
        }

        // 화면관리
        let maskWidth = window.document.body.clientWidth;
        if(maskWidth <= 1140){
            $('#header').hide();
        }else{
            $('#header').show();
        }

        // 랜더링
        $("#diagnosis_view").html('<iframe width="100%" height="100%" src="'+ $test_url
            + '" title="YouTube video player" frameborder="0" scrolling="no"'
            + ' allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"'
            + ' allowfullscreen></iframe>');

        setTimeout(function() {

            $modal_wrap.show();

        }, 500);


        // 이후 옵션
        $modal_wrap.on('click', function (e) {
            if ($modal_wrap.has(e.target).length === 0) {
                diagnosis_close();
            }
        });

        // 닫기 버튼 클릭 시
        $modal_close.on('click', function () {
            diagnosis_close();
        });

    }
</script>