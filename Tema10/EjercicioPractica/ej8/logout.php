<?php

session_start();

if(ini_get('session.use_cookies')){
    $parametros = session_get_cookie_params();
    setcookie(session_name())
}

