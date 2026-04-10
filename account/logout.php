<?php
include "../components/core.php";
unset($_SESSION["user"]);
go_to("account/login.php");
?>