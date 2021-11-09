<?php
// 로그아웃
session_start();
session_unset();
session_destroy();
session_write_close();

echo "
    <script>
        window.location.href='../index.php';
    </script>    
";
?>