function get_upload_url(name, desc, type) {
	return "{scheme}://{gamedomain}/Data/Upload.ashx?assetid=0"
		+"&type="+type
		+"&name="+encodeURI(name)
		+"&description="+encodeURI(desc)
		+"&commentsenabled=True";
}

if(typeof(ANORRL) == "undefined") {
	ANORRL = {}
}

ANORRL.Publish = {
	HandleAction: function(actionparams, typa) {
		if(actionparams != "createnew" && actionparams != 0) {
			// perform publish.
			window.setTimeout(function() {
				$("#container").remove();
				$("#PublishContent").css("display", "block");
				$("body").css("background", "buttonface");
			}, 1000);

			var url = '{scheme}://{gamedomain}/Data/Upload.ashx?assetid='+actionparams;
			
			window.setTimeout(function() {
				try {
					if(typa == "place")
						window.external.SaveUrl(url);
					else {
						var content = window.external.WriteSelection();
						content.Upload(url);
					}
					alert(url);
					document.getElementById("Uploading").style.display='none';
					document.getElementById("Confirmation").style.display='block';
				} catch (ex) {
					try {
						if(typa == "place")
							window.external.SaveUrl(url);
						else {
							var content = window.external.WriteSelection();
							content.Upload(url);
						}
						alert(url);
						document.getElementById("Uploading").style.display='none';
						document.getElementById("Confirmation").style.display='block';
					} catch (ex2) {
						document.getElementById("Uploading").style.display='none';
						document.getElementById("Failure").style.display='block';
					}
				}
			}, 2000);
		} else {
			window.location.href = "/develop/create/new/"+typa;
		}
		//alert(actionparams);
	}
};

$(function() {
	$(".asset").each(function() {
		$(this).click(function() {
			ANORRL.Publish.HandleAction($(this).data("assetid"), $("body").data("type"));
		});
	})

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