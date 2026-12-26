<?php
	use anorrl\Session;
	Session::setCookies(base64_decode($_GET['suggest'] ?? base64_encode("what the deuce?")));
?>