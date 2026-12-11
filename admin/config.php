<?php

define("ADMIN_USERNAME", "admin");

define("ADMIN_PASSWORD_HASH", "$2y$12$6dDveKCV5hFz1rCa.n5eP.vsCGajxIxMWxW1JNPvoyk.oibnt2zO6");

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        "httponly" => true,
        "secure" => false,
        "samesite" => "Strict"
    ]);

    session_start();
}