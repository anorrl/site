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

			var domain = $("body").data("domain");
			var url = 'https://'+domain+'/Data/Upload.ashx?assetid='+actionparams;
			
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
})