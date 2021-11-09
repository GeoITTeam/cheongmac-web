<?php

// 1. 세션 정보 에러시 문제점 설정
$ss_id = $_SESSION['ss_id'];
if(empty($ss_id)){

    echo "
            <script>
            location.href = '/10/02.php?error=loginfail';
            </script>
        ";
}

?>