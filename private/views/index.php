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
				redirect("/applications"); // todo: application page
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
<style>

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

	#body #container {
		width: unset !important;
		padding: 0px !important;
	}

	#newfrontpagev2 section .container {
		width: 970px;
		padding: 15px 0px;
		margin: 0 auto;
		height: 100%;
	}

	#newfrontpagev2 section {
		width: 100vw;
		background-size: 100%;
	}

	#autoplay-warning, #warning {
		position: fixed;
		background: black;
		padding: 10px;
	}

	#sec1-flex {
		display: flex;
		text-align: center;
		height: 100%;
	}

	#sec1-flex > div {
		align-content: center;
	}

</style>
<script>
	$(function() {
		$("audio").each(function() {
			if($(this).attr("volume")) {
				$(this)[0].volume = Number($(this).attr("volume"));
			}
		})
	})

	$(function titleScroller(text) {
		document.title = text;
		setTimeout(function () {
			titleScroller(text.substr(1) + text.substr(0, 1));
		}, 500);
	}("Welcome to ANORRL! "));

	$(function() {
		if(navigator.getAutoplayPolicy("mediaelement") !== "allowed")
			$("#autoplay-warning").css("display", "block");

		$("#ANORRL_APPLICATION_COPY").click(function() {
			copyText($(this).val());

			if(!$("#ANORRL_APPLICATION_COPY_ALERT").is(":visible")) {
				$("#ANORRL_APPLICATION_COPY_ALERT").show()
				setTimeout(function() {
					$("#ANORRL_APPLICATION_COPY_ALERT").hide();
				}, 1000);
			}
		})
	})

	console.log("chance: <?= $random ?>, <?= $deceptacon ? "true": "false" ?>");
	<?php if(isset($_SESSION['application_error'])): ?>
	window.alert("<?= $_SESSION['application_error'] ?>");
	<?php endif ?>
</script>
<audio src="/public/sounds/<?= $music ?>.mp3" autoplay volume="<?= $deceptacon ? "0.1" : "0.2" ?>" loop></audio>

<div id="newfrontpagev2">
	<section style="background-image:url('/public/images/frontpage/operator.gif');height: 820px;">
		<div id="warning">
			<h2>images are placeholders.</h2>
		</div>
		<div class="container">
			<div style="display:none" id="autoplay-warning">
				Hey did you know there's music playing right now?
				<br>
				No? Well seems like you have AUTOPLAY off!
			</div>

			<div id="sec1-flex">
				<div style="flex: 1">
					<img src="/public/images/logos/main.png" height="300">
					<br>
					<img src="/public/images/slogan.gif" width="540" style="margin-top: -55px">
				</div>
				<div style="flex: 0.5;">
					<div class="box">
						<div data-tab="application">
							<h2 style="margin-bottom: 5px;">.application</h2>
							<div id="login" class="panel">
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
										<label>.copy <span class="form-asterisk">*</span> <span id="ANORRL_APPLICATION_COPY_ALERT" style="display:none; font-style:italic;color: #ccc; ">(copied!)</span></label>
										<div 
											id="ANORRL_APPLICATION_COPY"
											class="box input"
											style="cursor: pointer;"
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
			</div>
		</div>
	</section>
	<section style="background-image:url('/public/images/frontpage/pest.jpg');height: 450px;background-position-y: -365px;border-top:2px solid var(--border-color);">
		<div class="container" style="width:100vw;">
			<div style="float:right;height: 100%;justify-content: right;display: flex;align-content: center;margin-right:50px">
				<div class="box" style="margin: auto;font-family: 'Fira Mono';padding: 15px;width: 45vw;text-align: center;max-height: 350px;overflow:auto">
					<h2 style="margin-bottom: 0px">.what_is_anorrl</h2>
					<hr>
					<p style="font-size: 14px;line-height: 30px;">
						ANORRL (ANOther Roblox Retake Lol) aims to provide a viable alternative creative outlet for Roblox.
						We are constantly trying to innovate the client and site as to make sure everything is just right!
						Some would call this a revival but it's not our intention. We want to provide an alternative, not a gimmick!
						We want to allow as much creativity as possible, and not the same reuploaded garbage seen elsewhere...
					</p>
				</div>
			</div>
		</div>
	</section>
	<section style="background:white;height: 450px;border-top:2px solid var(--border-color);">
		<div class="container" style="width:100vw;">
			<style>
				#grid-games {
					display: grid;
					grid-template-columns: repeat(3, 1fr);
					gap: 5px;
					margin: 0px 10px;
				}

				#grid-games > div {
					background: black; aspect-ratio: 16/9;
				}
			</style>
			<div id="grid-games">
				<div></div>
				<div></div>
				<div></div>
			</div>
		</div>
	</section>
</div>

<?php 
unset($_SESSION['application_error']);
$page->loadFooter() ?>