<?php
	use anorrl\Page;
	use anorrl\Application;
	use anorrl\Session;

	//if(ARLAUTH)
		//redirect("/my/home");

	//if(Application::HasApplicationPending())
	//	redirect("/applications");

	$page = new Page("Welcome to ANORRL!", null, false);

	if(isset($_POST['ANORRL$Login$Username']) &&
	   isset($_POST['ANORRL$Login$Password']) &&
	   isset($_POST['ANORRL$Login$Submit'])) {
		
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
		width: fit-content;
		margin: 0 auto;
	}

</style>
<?php if(isset($_SESSION['login_errors'])): ?>
	<div style="color: red; font-weight: bold; font-size: 20px;">there's errors with the login</div>
	<pre>
		<?= print_r($_SESSION['login_errors']) ?>
	</pre>
<?php endif ?>
<div id="newfrontpage">
	<img src="/public/images/logos/main.png" height="200">
	<br>
	<img src="/public/images/slogan.gif" width="440" style="margin-top: -55px">
	<div style="display: flex; margin: 0 auto; gap: 10px;">
		<div class="box" id="auth" style="margin: auto;max-width: 207px;padding: 15px;">
			<h3>.login</h3>
			<div id="login" class="panel">
				<h3 style="margin-top: 0px;">welcome back!</h3>
				<form method="POST">
					<div class="fieldset">
						<label>.username <span class="form-asterisk">*</span></label>
						<input type="text" placeholder="your character's name!" name="ANORRL$Login$Username">
					</div>
					<div class="fieldset">
						<label>.password <span class="form-asterisk">*</span></label>
						<input type="password" placeholder="don't tell me you forgot it..." name="ANORRL$Login$Password">
					</div>
					<input class="button" type="submit" value="login" name="ANORRL$Login$Submit">
				</form>
			</div>
		</div>
	</div>

</div>
<?php $page->loadFooter() ?>
<?php
	unset($_SESSION['signup_errors']);
	unset($_SESSION['login_errors']);
?>