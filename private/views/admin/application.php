<?php
	use anorrl\Page;
	use anorrl\Application;
	use anorrl\enums\AssetStatus;

	if(!$id)
		redirect("/admin/applications");

	$application = Application::FromID($id);

	if(!$application)
		redirect("/admin/applications");

	$page = new Page("Viewing application", "admin");
	$page->addValue("app-id", $application->id);
	$page->loadHeader();
?>
<style>
	.box.input {
		width: 895px;
		font-family: monospace;
		*white-space: pre;
		word-break: break-word;
		overflow-wrap: anywhere;
		
	}

	.info-bit {
		margin: 10px 0px;
	}

	#internal-note {
		width: 905px;
	}
</style>
<h2 class="page-title">.application</h2>
<div class="box" style="padding: 15px;font-family: 'Fira Mono';">
	<h2 style="margin-bottom:2px;margin-top:2px;">viewing application: <?= $application->id ?></h2>
	<div style="font-style: italic">submitted on: <?= $application->date->format("d/m/Y H:i:s A") ?></div>
</div>
<div class="box" style="padding: 15px;margin-top:5px;">
	<div class="info-bit">
		<h3 style="margin: 5px 0px;">.info</h3>
		<hr>
		<div class="box input"><?= $application->about ?></div>
	</div>
	<div class="info-bit">
		<h3 style="margin: 5px 0px;">.profile_url</h3>
		<hr>
		<div class="box input"><?= $application->profile_url ?></div>
	</div>
	<div class="info-bit">
		<h3 style="margin: 5px 0px;">.secret_words</h3>
		<hr>
		<div class="box input"><?= $application->secret_words ?></div>
	</div>
</div>
<?php if($application->status == AssetStatus::PENDING): ?>
<div class="box" style="padding: 15px; text-align: center; margin-top: 5px;">
	<h3 style="margin: 5px 0px;">.internal_note</h3>
	<hr>
	<textarea id="internal-note" placeholder="why accept/reject this?"></textarea>
</div>
<div class="box" style="padding: 15px; text-align: center; margin-top: 5px;">
	<button class="button" id="accept-btn">accept</button>
	<button class="button" id="reject-btn">reject</button>
	<button class="button" id="cancel-btn">cancel</button>
</div>
<script>
	$("#accept-btn").click(function() {
		if(!window.confirm("Are you sure you want to accept this application?"))
			return;

		$.post("/api/admin/application/"+$("body").data("app-id")+"/accept", {'ANORRL$Application$Reason': $("#internal-note").val()}, function(data) {
			if(data['success'])
				window.location.href = "/admin/applications";
			else
				window.alert(alert['reason']);
		})
	})

	$("#reject-btn").click(function() {
		if(!window.confirm("Are you sure you want to reject this application?"))
			return;

		$.post("/api/admin/application/"+$("body").data("app-id")+"/reject", {'ANORRL$Application$Reason': $("#internal-note").val()}, function(data) {
			if(data['success'])
				window.location.href = "/admin/applications";
			else
				window.alert(alert['reason']);
		})
	})

	$("#cancel-btn").click(function() {
		window.location.href = "/admin/applications";
	})
</script>
<?php else: ?>
	<?php if($application->status == AssetStatus::PENDING): ?>
<div class="box" style="padding: 15px; text-align: center; margin-top: 5px;">
	<button class="button" id="cancel-btn">cancel</button>
</div>
<script>
	$("#cancel-btn").click(function() {
		window.location.href = "/admin/applications";
	})
</script>
<?php endif ?>
<?php endif ?>

<?php $page->loadFooter(); ?>