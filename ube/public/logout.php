<?php
require_once __DIR__ . '/../src/helpers.php';
start_session();
$_SESSION = [];
session_destroy();
redirect('/index.php');
