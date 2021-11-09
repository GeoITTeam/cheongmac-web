<script>
    // 인증 확인
    let authCheck = false;

    // 로그인정보 확인
    let id = '<?=$_SESSION['ss_id']?>';
    let seq = '<?=$_SESSION['ss_seq']?>';
    let name = '<?=$_SESSION['user_name']?>';
    let type = '<?=$_SESSION['user_type']?>';

    // axios data 및 url 확인
    let data;
    let dataURL = '';

</script>