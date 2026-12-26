<?php
require "journal.php";
session_start();
session_destroy();
journaliser('LOGOUT');
header("location:login.php");
exit;

?>