<script>
    $('document').ready(function(){

        // 회사 정보 불러오기
        dataURL = 'https://cheongmacbackend.azurewebsites.net/Companies/first';

        // 백앤드 처리
        axios
            .get(dataURL, {
                headers: {
                    accept: 'application/json',
                }
            })
            .then((res) => {
                let dataActive = res.data;
                $('#SetCompanyVO_company').html(dataActive.company);
                $('#SetCompanyVO_president').html(dataActive.president);
                $('#SetCompanyVO_company_no').html(dataActive.companyNo);
                $('#SetCompanyVO_addr1').html(dataActive.addr1);
                $('#SetCompanyVO_addr2').html(dataActive.addr2);
                $('#SetCompanyVO_tel1').html(dataActive.tel1);
                $('#SetCompanyVO_fax').html(dataActive.fax);
            })
            .catch((err) => {
                console.log(err);
                alt_title.innerText = "회사정보 불러오기 실패";
                switch (err.response.status) {
                    default:
                        alt_msg[1].innerHTML = "서버에 문제가 있습니다.<br> 서버팀에 문의후 확인해주세요";
                }

                alt_modal.style.display = 'block';

                alt_check.onclick = function () {
                    alt_modal.style.display = 'none';
                };
                alt_close.onclick = function () {
                    alt_modal.style.display = 'none';
                };
            });

    });
</script>