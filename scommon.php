<style type="text/css">
	.uselinks {
		float: left;
		color: #175674;
		width: 100px;
		text-decoration: none;
		height: 25px;
	}
	#sidebar_content {
		height: 50px;
		border: 1px solid #175674;
		width: 940px;
		margin-bottom: 10px;
		padding: 5px;
		margin: 0 auto 20px;
		border-radius: 5px;
	}
	.link_txt {
		font-size: 10px;
		font-weight: normal;
		color: #333333;
	}
	.uselinks img {
		width: 25px;
		height: 25px;
		margin: 0 auto 0 20px;
		padding-top: 5px;
	}
	.uselinks_head {
		color: #175674;
		float: left;
		font-weight: bold;
		margin-right: 20px;
		padding-top: 18px;
	}
	.sidebar_right {
		margin-left: 20px;
	}
	.link_txt_small {
		font-size: 10px;
		font-weight: normal;
		color: #333333;
		margin-left: 15px;
	}
	.sidebar_right {
		background-color: #dddddd;
		border-radius: 5px 5px 5px 5px;
		float: right;
		height: 50px;
		margin-top: -25px;
		padding-left: 10px;
		width: 330px;
	}
</style>
<?php
	if($_SESSION['MISLOG'] == '0')
	{
?>
<div id="site_content">
	<div id="sidebar_content">
		<div class="sidebar_left" style="border:0px solid;">
			<div class="sidebar_links" style="text-align:center;border:0px solid;">
				<!--<span class="uselinks_head"> Useful Links</span>-->

				<a href="" class="uselinks"><img src="img/Contact Us 002.png">
				<div class="link_txt">
					Online Call Login
				</div></a>
				<a href="" class="uselinks"><img src="img/acroread.png">
				<div class="link_txt">
					Online Manual
				</div></a>
				<a href="" class="uselinks"><img src="img/calc.JPG">
				<div class="link_txt">
					EMI Calculator
				</div></a>
				<a href="" class="uselinks"><img src="img/easymoblog.png">
				<div class="link_txt_small">
					Notices
				</div></a>
				<a href="" class="uselinks"><img src="img/download.JPG">
				<div class="link_txt">
					Downloads
				</div></a>
			</div>
		</div>
		<div class="sidebar_right" style="margin-top:0;border:0px solid;">
			<div class="sidebar_search" style="border:0px solid red;text-align:center;">
				<!--<div class="uselinks_head" style="border:0px solid;">
					Search Account
				</div>-->
			
				<input class="search" type="text" name="search_field" value="Search a/c number....." onclick="javascript:this.value='';"/>
				<img name="search" style="border: 0; margin: 0 0 -9px 5px;" src="style/search.png" alt="Search" title="Search" />
				<!--<input name="search" type="image" style="border: 0; margin: 0 0 -9px 5px;" src="style/search.png" alt="Search" title="Search" />-->
				<!--<img src="style/search.png" alt="Search" title="Search" style="border:0;margin:0 0 -9px 5px;" name="search">-->
			</div>
			<div class="clear" style="border:0px solid;"></div>
		</div>
		<div class="clear"></div>
	</div>
	<div class="clear"></div>
<?php		
	}
	else
	{
?>
	<br/>
<?php
	}
?>