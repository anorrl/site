<form style="display:none;padding:15px;color:black;" scroll="no" name="PublishContent" id="PublishContent">
	<input id="DialogResult" type="hidden" />
	<div id="Uploading" style="display: block; font-weight: bold; color: royalblue">uploading. Please wait...</div>
	<div id="Confirmation" style="display: none;">
		<table height="100%" width="100%">
			<tr valign="top" height="100%">
				<td>the upload has completed!</td>
			</tr>
			<tr>
				<td align="right">
					<table cellspacing="5" cellpadding="0" border="0">
						<tr>
							<td><button class="OKCancelButton" onclick="window.close(); return false">close</button></td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
	</div>
	<div id="Failure" style="display: none;">
		<p>the upload has failed.</p>
		<button class="OKCancelButton" onclick="window.close(); return false">close</button>
	</div>
</form>