<?php generate_generic_template_item() ?>
<div id="panel">
	<div class="box" style="padding: 15px;">
		<?php generate_header("decals") ?>
		<hr>
		<?php generate_statuses() ?>
		<div data-loadtype="13" grid></div>
	</div>
</div>

<script>
	$("input[createbtn]").click(function() {
		window.location.href="/develop/create/decal";
	})
</script>