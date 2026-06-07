<?php
session_start();
session_destroy();
session_start();
include("comunes/loginfunciones.php");
include("login_form.php");