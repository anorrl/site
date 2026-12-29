<?php if(ARLAUTH): ?>
<div class="card">
	<h4>.commentary</h4>
	<div container style="padding: 10px 20px" id="comment-post-container">
		<h3 class="page-slogan">.post_something_cool!</h3>
		<textarea maxlength="256" minlength="4" style="width: 892px;" placeholder="hurr durr i love this!!!"></textarea>
		<div class="comment-error">you did something bad: <span></span></div>
		<button class="button" style="margin-top: 5px" submit>submit</button>
		<button class="button" style="margin-top: 5px;float: right;" refresh>refresh</button>
	</div>
</div>
<?php else: ?>
<h4 class="page-title">.commentary</h4>
<hr>
<?php endif ?>
<div style="padding: 5px">
	<div id="statuses">
		<div class="status" id="comments-loading-status">
			<img src="/public/images/ProgressIndicator4White.gif" width="90">
			<br>
			<b>loading comments...</b>
		</div>
		<div class="status" id="comments-nothing-status">
			<img src="/public/images/noassets.png" width="110">
			<br>
			<b>there's no discussion here!</b>
		</div>
	</div>
	<div id="comments-container"></div>
	<div id="comments-pager" style="margin: 0 auto;text-align: center">
		<hr>
		<a href="javascript:ANORRL.Comments.PrevPage()" id="back-pager">&lt;&lt; back</a>
		<input type="text" maxlength="3" value="1" style="width: 25px;text-align: center;padding: 2px 4px;"> of <span id="page-counter">1</span>
		<a href="javascript:ANORRL.Comments.NextPage()" id="next-pager">next &gt;&gt;</a>
	</div>
</div>