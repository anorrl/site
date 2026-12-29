<?php
	use anorrl\enums\AssetStatus;
	use anorrl\Page;
	use anorrl\Application;
	use anorrl\Session;

	if(ARLAUTH)
		redirect("/my/home");
	
	if(!Application::HasApplicationPending())
		redirect("/");

	$application = Application::GetPendingApplication();

	if($application->id != $id)
		redirect("/register/{$application->id}/");

	if(!$application || $application->status != AssetStatus::ACCEPTED)
		redirect("/");

	$page = new Page("Welcome to ANORRL!", null, false);

	if(isset($_POST['ANORRL$Register$Username']) &&
	   isset($_POST['ANORRL$Register$Password']) &&
	   isset($_POST['ANORRL$Register$ConfirmPassword']) &&
	   isset($_POST['ANORRL$Register$Submit'])) {
		
		$username = trim($_POST['ANORRL$Register$Username']);
		$password = trim($_POST['ANORRL$Register$Password']);
		$confirm_password = trim($_POST['ANORRL$Register$ConfirmPassword']);

		$result = Session::register($username, $password, $confirm_password, $application->id);

		if($result["success"]) {
			Application::GetRidOfApplication(true);
			if(isset($_GET['redirect']))
				redirect($_GET['redirect']);
			else
				redirect("/my/home");

		} else {
			$_SESSION['signup_errors'] = array_pop($result["errors"]);
			redirect($_SERVER['REQUEST_URI']);
		}
	}

	$page->loadHeader();
?>
<style>
	#newfrontpage {
		text-align: center;
	}

	.form-asterisk {
		color: red;
		display: inline-block !important;
	}

	#newfrontpage .fieldset * {
		display: block;
		text-align: left;
	}

	#newfrontpage form {
		text-align: center;
	}

	.fieldset input, .fieldset textarea {
		border: 2px solid #8d1dd7;
		background: #482b5a;
		color:beige;
		margin: 5px;
		padding: 2px 5px;
		width: 180px;
	}

	.fieldset input:invalid {
		*border-color: red;
	}

	.panel {
		padding: 5px;
		
	}

	.helperfield {
		font-style:italic;
		font-size: 10px;
		color: #bbb;
	}

	h3 a, h3 a:hover {
		color: #cbc;
		font-size: 13px;
	}

	#auth {
		font-family: arial-rounded;
	}

	.spacer {
		margin: 0px 5px;
		display: inline-block;
	}

	.fieldset {
		width: 200px;
		margin: 0 auto;
	}

</style>
<?php if(isset($_SESSION['signup_errors'])): ?>
<script>
	window.alert("<?= $_SESSION['signup_errors'] ?>");
</script>
<?php endif ?>
<div id="newfrontpage">
	<img src="/public/images/logos/main.png" height="200">
	<br>
	<img src="/public/images/slogan.gif" width="440" style="margin-top: -55px">
	<div style="display: flex; margin: 0 auto; gap: 10px;">
		<div class="box" id="auth" style="margin: auto;padding: 15px;width: 300px;">
			<h3>.register</h3>
			<div id="register" class="panel">
				<form method="POST">
					<h3 style="margin-top: 0px;">are you new around here?</h3>
					<div class="fieldset">
						<label>.username <span class="form-asterisk">*</span></label>
						<input style="margin-bottom: 0px;" type="text" placeholder="thats your name right?" minlength="3" maxlength="20" required="" name="ANORRL$Register$Username">
						<label class="helperfield"> 3-20 alphanumeric characters, no spaces </label>
					</div>
					<div class="fieldset">
						<label>.password <span class="form-asterisk">*</span></label>
						<input style="margin-bottom: 0px;" type="password" placeholder="thats your password right?" minlength="6" maxlength="20" required="" name="ANORRL$Register$Password">
						<label class="helperfield"> 6-20 characters, min 4 letters &amp; 2 numbers </label>
					</div>
					<div class="fieldset">
						<label>.confirm_password <span class="form-asterisk">*</span></label>
						<input type="password" placeholder="just in case... do it again..." minlength="6" maxlength="20" required="" name="ANORRL$Register$ConfirmPassword">
					</div>
					
					<input class="button" type="submit" value="register" name="ANORRL$Register$Submit">
				</form>
			</div>
		</div>
	</div>
</div>
<?php $page->loadFooter() ?>
<?php unset($_SESSION['signup_errors']); ?>