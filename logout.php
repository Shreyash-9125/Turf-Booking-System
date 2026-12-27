<?php

session_start();

$_SESSION = [];
session_destroy();

echo "<script>
    alert('Logout successful!');
    window.location.href = 'index.php';
</script>";

exit();

?>