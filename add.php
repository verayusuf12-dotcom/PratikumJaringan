<?php
    // password
    $password = "161205";

    // mengenkripsi password
    $hash = password_hash($password, PASSWORD_DEFAULT);

    echo "$hash";

?>