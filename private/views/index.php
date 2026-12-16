<?php
	use anorrl\Page;
	use anorrl\Application;
	use anorrl\Session;
	
	if(ARLAUTH)
		redirect("/my/home");

	if(Application::HasApplicationPending())
		redirect("/applications");

	$page = new Page("Welcome to ANORRL!", null, false);

	if(
		isset($_POST['ANORRL$Application$Info']) &&
		isset($_POST['ANORRL$Application$URL']) &&
		isset($_POST['ANORRL$Application$ApplicationKeywords']) &&
		isset($_POST['ANORRL$Application$Submit']) &&
		isset($_SESSION['ANORRL$Application$Words']) //&& !ARLAUTH
	) {
		$input_appwords = trim($_POST['ANORRL$Application$ApplicationKeywords']);
		$sess_appwords  = trim($_SESSION['ANORRL$Application$Words']);

		if(strcmp($input_appwords, $sess_appwords) != 0) {
			$_SESSION['login_errors'] = ["form" => "Something went wrong with your application. Try again!"];
			redirect($_SERVER['REQUEST_URI']);
		}
		
		$app_info = trim($_POST['ANORRL$Application$Info']);
		$app_url  = trim($_POST['ANORRL$Application$URL']);

		$result = Application::Submit($app_info, $app_url, $sess_appwords);
		
		if($result["success"]) {
			// store cookie / session token (both) of the appid to show what the application progress is like
			if(isset($_GET['redirect']))
				redirect($_GET['redirect']);
			else
				redirect("/applications");
		} else {
			$_SESSION['application_error'] = $result["error"];
			redirect($_SERVER['REQUEST_URI']);
		}

	}
	else if(isset($_POST['ANORRL$Login$Username']) &&
	   isset($_POST['ANORRL$Login$Password']) &&
	   isset($_POST['ANORRL$Login$Submit']) && !ARLAUTH) {
		
		$username = trim($_POST['ANORRL$Login$Username']);
		$password = trim($_POST['ANORRL$Login$Password']);

		$result = Session::login($username, $password);

		if($result["success"]) {
			if(isset($_GET['redirect']))
				redirect($_GET['redirect']);
			else
				redirect("/my/home");
		} else {
			$_SESSION['login_errors'] = $result["errors"];
			redirect($_SERVER['REQUEST_URI']);
		}
	}
	else if(count($_POST) > 0)
		redirect($_SERVER['REQUEST_URI']);
	

	$random = rand(0, 100000);
	$deceptacon = $random >= 50000 && $random <= 55000;
	$music = $deceptacon ? "deceptacon" : "sonic2013menu";
	$application_words = Application::GetRandomlyPairedWords();
	$_SESSION['ANORRL$Application$Words'] = $application_words; // prevent tampering with application

	$page->loadHeader();
?>
<div class="card">
	<h2>.notice</h2>
	<div id="container" style="text-align: center">
		page about to be reworked because it was ass.
	</div>
</div>
<?php 
unset($_SESSION['application_error']);
$page->loadFooter() ?>