<?php
require "session.php";

session_destroy();
session_unset();

header('Location: login.php');
exit;
?>