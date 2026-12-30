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


	$application_words = Application::GetRandomlyPairedWords();
	$_SESSION['ANORRL$Application$Words'] = $application_words; // prevent tampering with application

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

	body {
		background-image: url('/public/images/backgrounds/account.png');
	}

	.form-asterisk {
		color: red;
		display: inline-block !important;
	}

	.fieldset > * {
		display: block;
		text-align: left;
		width:260px;
	}

	.fieldset input, .fieldset textarea {
		color:beige;
		margin: 5px;
		margin-top: 1px;
	}

	.fieldset input:invalid, .fieldset textarea:invalid {
		border-color: red;
	}

	.fieldset label {
		margin-top:10px;
	}

	.fieldset {
		width: fit-content;
		margin: 0 auto;
	}


	h3 a, h3 a:hover {
		color: #cbc;
		font-size: 13px;
	}


	.spacer {
		margin: 0px 5px;
		display: inline-block;
	}

	body {
		background-image: url('/public/images/backgrounds/application.png');
	}

</style>
<?php if(isset($_SESSION['login_errors'])): ?>
<script>
	window.alert("<?= $_SESSION['login_errors'] ?>");
</script>
<?php endif ?>

<script>
	$(function() {
		$("#ANORRL_APPLICATION_COPY").click(function() {
			copyText($(this).html());

			if(!$("#ANORRL_APPLICATION_COPY_ALERT").is(":visible")) {
				$("#ANORRL_APPLICATION_COPY_ALERT").show()
				setTimeout(function() {
					$("#ANORRL_APPLICATION_COPY_ALERT").hide();
				}, 1000);
			}
		})
	})
</script>
<div id="newfrontpage">
	<div style="display: flex; margin: 0 auto; gap: 10px;">
		<div class="card" style="margin: auto;"> 
			<h2>.application</h2>
			<div id="login" container style="width:300px;">
				<h3 style="margin-top: 0px;">welcome to anorrl!</h3>
				<form method="POST">
					<div class="fieldset">
						<label>.who_are_you? <span class="form-asterisk">*</span></label>
						<textarea
							name="ANORRL$Application$Info"
							class="box input"
							placeholder="how did you find us? what do you do?"
							style="height:60px; resize: vertical;max-height:160px;"
							minlength="100"
							maxlength="1250"
							required
						></textarea>
					</div>
					<div class="fieldset">
						<label>.profile_url <span class="form-asterisk">*</span></label>
						<input 
							name="ANORRL$Application$URL"
							class="box input"
							type="url"
							placeholder="YOUR PROFILE, any social media platform really"
							required
						>
					</div>
					<div class="fieldset" style="margin-bottom: 5px;">
						<label>
							.copy <span class="form-asterisk">*</span>
							<span id="ANORRL_APPLICATION_COPY_ALERT" style="display:none; font-style:italic;color: #ccc; ">(copied!)</span>
						</label>
						<div 
							id="ANORRL_APPLICATION_COPY"
							class="box input"
							style="cursor: pointer; padding: 7px;"
							readonly 
						><?= $application_words ?></div>
						<div style="font-size:11px; font-style: italic;">^ put these words in the bio of your profile!</div>
						<div style="font-size:10px; font-style: italic;color: #bbb;">(psstt you can click on it to copy to clipboard!)</div>
					</div>
					<input name="ANORRL$Application$ApplicationKeywords" value="<?= $application_words ?>" type="hidden">
					<input class="button" type="submit" value="submit" name="ANORRL$Application$Submit">

					<hr>
					<div style="padding: 10px 15px;color: #bbb;font-style: italic;letter-spacing: 1px;font-size: 11px;">
						by submitting your application, you agree to our <a href="/info/terms">Terms of Service</a> and <a href="/info/privacy">Privacy Policy</a>.
					</div>
				</form>
			</div>
		</div>
	</div>
</div>


<?php $page->loadFooter() ?>
<?php unset($_SESSION['login_errors']); ?>