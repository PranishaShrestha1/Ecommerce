<?php
function isAuthenticated() {
    return isset($_SESSION['admin_username']);
}

function redirectIfNotAuthenticated($redirectTo = 'admin_login.php') {
    if (!isAuthenticated()) {
        if (!headers_sent()) { 
            header("Location: $redirectTo");
            exit();
        } else {
            echo "<script>window.location.href='$redirectTo';</script>";
            exit();
        }
    }
}
?>
