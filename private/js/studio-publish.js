function get_upload_url(name, desc, type) {
	return "{scheme}://{gamedomain}/Data/Upload.ashx?assetid=0"
		+"&type="+type
		+"&name="+encodeURI(name)
		+"&description="+encodeURI(desc)
		+"&commentsenabled=True";
}

$(function() {
	$("form").submit(function(event) {
		event.preventDefault();

		var name = $(this).find("input[type='text']").val();
		var desc = $(this).find("textarea").val();

		if(name.trim().length <= 0) {
			window.alert("You need to provide a name for this item!");
			return;
		}
		var url = generate_url(name, desc);
		
		window.setTimeout(function() {
			$("#container").remove();
			$("#PublishContent").css("display", "block");
			$("body").css("background", "buttonface");
		}, 1000);
		try {
			var content = window.external.WriteSelection();
			content.Upload(url);
			document.getElementById("Uploading").style.display='none';
			document.getElementById("Confirmation").style.display='block';
		} catch (ex) {
			try {
				var content = window.external.WriteSelection();
				content.Upload(url);
				document.getElementById("Uploading").style.display='none';
				document.getElementById("Confirmation").style.display='block';
			} catch (ex2) {
				document.getElementById("Uploading").style.display='none';
				document.getElementById("Failure").style.display='block';
			}
		}
	})
})