<?php generate_generic_template_item(true) ?>
<div id="panel">
	<div class="box" style="padding: 15px;">
		<?php generate_header("shirts") ?>
		<hr>
		<?php generate_statuses() ?>
		<div data-loadtype="11" grid></div>
	</div>
</div>
<script>
	$("input[createbtn]").click(function() {
		window.location.href="/develop/create/shirt";
	})
</script>