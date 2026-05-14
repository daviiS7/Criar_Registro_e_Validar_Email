<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'app/Controller/RegisterController.php';
}

require_once 'app/views/register.php';