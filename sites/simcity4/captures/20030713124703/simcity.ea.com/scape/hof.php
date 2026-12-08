		<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
		
		<html>
		<head>
			<title>Hall of Fame - SimCityscape</title>
							<link href="/scape/scripts/main.css" rel="stylesheet" type="text/css">
											<script language="JavaScript" src="/scape/scripts/xbdhtml.js"></script>
				<script language="JavaScript" src="/scape/scripts/mmjs.js"></script>
				<style type="text/css">
					#reg_wing {position: absolute; visibility: visible;}
					#reg_wing_in {position: absolute; visibility: hidden;}
				</style>
				<style type="text/css">
	@import "scripts/guistyle.css";
</style>

<div id="legaleseBox"">
	<div id="legalese_box"><script language="JavaScript">png("images/gui/update_box.png",400,400,"");</script></div>
	<div id="legalese" style="position:absolute;left:25;top:20; width:360">
<strong>Terms & Conditions of Downloading Materials</strong><p>
The materials provided on this web site are provided "as is" without warranties of any kind. Electronic Arts Inc., its subsidiaries, divisions, affiliates and licensors ("EA") disclaim all warranties, either express of implied, including but not limited to, warranties of merchantability and fitness for a particular purpose. To the extent allowed by applicable law, in no event will EA be liable for damages of any kind to your hardware, peripherals or software programs as a result of your download or use of our materials. You may download one copy of the materials onto a single computer for your personal, non-commercial, home use only, provided you keep intact all copyright, trademark and other proprietary notices. No materials from this web site may be copied, reproduced, modified, republished, uploaded, posted, transmitted, broadcast or distributed in any way without the express written consent of EA. Unauthorized use of the materials is a violation of EA's copyright and constitutes infringement of EA's proprietary rights. By using these materials, you agree to the above terms and conditions.<br>
	</div>
	<div onclick="Accept()" style="cursor:hand;position:absolute;left:85;top:310;" title="Accept">
		<script language="JavaScript">png("images/gui/accept_button.png",62,26,"");</script></div>
	<div onclick="Decline()" style="cursor:hand;position:absolute;left:245;top:310;" title="Decline">
		<script language="JavaScript">png("images/gui/decline_button.png",66,26,"");</script></div>
</div>

<div id="downloadBox">
	<div id="download_box"><script language="JavaScript">png("images/gui/update_box_med.png",400,275,"");</script></div>
	<div style="position:absolute;left:100;top:40;">Progress:</div>
	<div id="downloadProgress" style="position:absolute;left:101;top:60;width:0;height:20;background:#0000ff;"></div>
	<div id="downloadProgressFrame" style="position:absolute;left:100;top:59;width:201;height:21;border:1px solid #000000;">&nbsp;</div>
	<div id="downloadMsg1" style="position:absolute;left:100;top:85;width:300;height:60;"></div>
	<div id="downloadMsg2" style="position:absolute;left:55;top:115;width:300;height:60;"></div>
	<div id="downloadMsg3" style="position:absolute;left:55;top:170;width:300;height:60;"></div>
	<div id="download_close" style="position: absolute; left:180px; top:215px" onClick="CloseDownloadBox()" title="Close"><script language="JavaScript">png("images/gui/ok_button.png",46,31,"");</script></div>
</div>

	<script language="JavaScript" src="scripts/xbdhtml.js"></script>
	<script language="JavaScript" src="scripts/mmjs.js"></script>
	<script language="JavaScript" src="scripts/download.js"></script>
	<style type="text/css">
		.log_mid {background:url(images/mayorslog/log_mid.gif);width:624; }
		.divider {width:1;height:157;background:#3f4967;float:right;}
		.mid_box {float:right;width:154;height:157;margin:0 10 0 4;}
		.mid_btns {margin:10 21 0 55; cursor:pointer;}
		.textbox {margin:0 25; }
		.bluedivider {margin:10 0 0 25;}
		.whitedivider {height:11;}
		.subhd {font-size:19px; font-weight:bold; font-style: italic; border-bottom:1px #336 solid; padding-bottom:3px; width:576px;}
		.textbox ol li {margin-bottom:4px;}
		.textbox ol li img {vertical-align:bottom;}
		#search_btn {position: absolute; visibility : hidden;}
		#search_results {position: relative; font-size:10px; }
		#drop_down_bg {position: absolute; background: url(images/all/content_bg.gif); width:624; height:2; visibility : hidden;}
		#subhead_bg {position: absolute; visibility : hidden;}
		#subhead {position: absolute; font-size:19px; font-weight:bold; font-style: italic; visibility : hidden;}
		#content_bg {position: absolute; background:url(images/hof/content_bg.gif); width:624; height:390; visibility : hidden;}
		#content {position: absolute; width:575; height:384; overflow:auto; padding-right:5px; visibility : hidden; }
		#btm {position: absolute; visibility : hidden;}
		#headerdiv {visibility:hidden; }
		#footerdiv {visibility: hidden; }
		#reg_wing { visibility : hidden; }
		#reg_wing_in { visibility : hidden; }
		#legaleseBox {top:250;}
		#downloadBox {top:290;}
		#mayorMsgBox {position:absolute; visibility:hidden;z-index:10;}
		#mayorAlert_box {position:absolute; left:228; top:141; }
		#mayorMsgBoxText {position:absolute;left:347;top:171;width:202;height:95;overflow:auto;color:#3f4967;font-size:14px; }
		#mayor_ok_button {position:absolute;left:385;top:265;z-index:11; }
	</style>
	<script language="JavaScript">
		function SetUp()
		{
			if ( !document.Teleporter.Initialize( "simcity.ea.com" ))
				{ showErrorMsg( "Teleporter initialization failed" ) }
			
			repaint()
		}
		// recenters the display, done when browser resized
		function repaint(){
			repaintCommon();
			
			// Page-specific elements
			moveEltTo(getElt("search_btn"),getAdjX(569),getAdjY(107));
			moveEltTo(getElt("section_title"),getAdjX(89),getAdjY(83));
			moveEltTo(getElt("drop_down_bg"),getAdjX(89),getAdjY(138));
			moveEltTo(getElt("subhead_bg"),getAdjX(89),getAdjY(144));
			moveEltTo(getElt("subhead"),getAdjX(114),getAdjY(156));
			moveEltTo(getElt("content_bg"),getAdjX(89),getAdjY(191));
			moveEltTo(getElt("content"),getAdjX(114),getAdjY(191));
			moveEltTo(getElt("btm"),getAdjX(89),getAdjY(575));
			moveEltTo(getElt("footerdiv"),getAdjX(110),getAdjY(630));
				
			setEltVisibility(getElt("drop_down_bg"), "visible");
			setEltVisibility(getElt("subhead_bg"), "visible");
			setEltVisibility(getElt("subhead"), "visible");
			setEltVisibility(getElt("content_bg"), "visible");
			setEltVisibility(getElt("content"), "visible");
			setEltVisibility(getElt("btm"), "visible");
			setEltVisibility(getElt("headerdiv"), "visible");
			setEltVisibility(getElt("footerdiv"), "visible");
			setEltVisibility(getElt("reg_wing"), "visible");
			setEltVisibility(getElt("reg_wing_in"), "visible");
		}
	</script>
	<div id="headerdiv">
			</head>
		<body onResize="repaint()" onload="SetUp()">
							<!--begin interior content-->
					<div id="section_title"><img src="/scape/images/hof/hof_title.gif" width="624" height="57" alt="Hall of Fame"></div>
									<!--common framework-->
				<!--top-->
				<div id="logo"><a href="index.php"><img src="/scape/images/all/logo.gif" width="432" height="73" alt="SimCityscape"></a></div>
				<div id="reg_wing">
									<div id="top_rt"><img src="/scape/images/all/top_rt.gif" width="272" height="13" alt="Username Password"></div>
					<form action="/scape/hof.php?" method="post">
					<div id="textfld">
						<div style="padding: 2 2 0 11;"><input type="text" name="username" value="" size="15" class="LoginBox"> &nbsp;  &nbsp;  &nbsp;<input type="password" name="password" size="15" class="LoginBox"></div>
					</div>
					<div id="go_btn"><input type="image" src="images/all/go_btn.gif" width="28" height="26" alt="Login"></div>
					<input type="hidden" name="login" value="process">
										<div id="register_pnl">
						<div style="padding: 6 0 0 165;"><a href="/registration/start.php"><img src="/scape/images/all/register_btn.gif" width="59" height="21" alt="Register"></a></div>
					</div>
					</form>
									</div>
				<div id="reg_wing_in">
								</div>
				<!--button nav-->
				<div id="home_btn"><a href="/scape/index.php"><img src="/scape/images/all/home_btn.jpg" width="69" height="48" alt="Home"></a></div>
				<div id="about_btn"><a href="/scape/about.php"><img src="/scape/images/all/about_btn.jpg" width="75" height="54" alt="About"></a></div>
				<div id="news_info"><a href="/scape/news.php"><img src="/scape/images/all/news_info.jpg" width="78" height="53" alt="News & Info"></a></div>
				<div id="hof_btn"><a href="/scape/hof.php"><img src="/scape/images/all/hof_btn_hi.jpg" width="80" height="52" alt="Hall of Fame"></a></div>
				<div id="bbs_btn"><a href="/scape/bbs/"><img src="/scape/images/all/bbs_btn.jpg" width="78" height="52" alt="BBS"></a></div>
				<div id="help_btn"><a href="/scape/help.php"><img src="/scape/images/all/help_btn.jpg" width="75" height="52" alt="Help"></a></div>
				<div id="simcity4_btn"><a href="/"><img src="/scape/images/all/simcity4_btn.jpg" width="69" height="53" alt="SimCity 4"></a></div>
				<div id="btm_left"><img src="/scape/images/all/btm_left.jpg" width="36" height="23" alt=""></div>
				<!--end button nav-->
				<div id="console_rt"><img src="/scape/images/all/console_rt.gif" width="32" height="385" alt=""></div>
				<!--end framework-->
					</div>
	
	<div id="mayorMsgBox">
		<div id="mayorAlert_box"><script language="JavaScript">png("images/gui/alert_box.png",347,185,"");</script></div>
		<div id="mayorMsgBoxText">Undefined Error</div>
		<div id="mayor_ok_button" onClick="hideErrorMsg()" title="OK">
			<script language="JavaScript">png("images/gui/ok_button.png",46,31,"");</script></div>
	</div>
	
	<div id="search_btn" title="Back"><a href="hof.php?"><img src="images/hof/tosearchform_btn.gif" width="122" height="24" alt="Back" border="0"></a></div>
	<div id="drop_down_bg"></div>
	<div id="subhead_bg"><img src="images/hof/category.gif" width="624" height="50" alt=""></div>
	<div id="subhead">
	Search Hall of Fame	</div>
	<div id="content_bg"></div>
	<div id="content">
			View the cities with the most downloads, or the top rated cities and mayors, throughout all regions or just one in particular.  To get started use the appropriate search form below and then press Go!
		
		<p>
		<form action="hof.php" method="get">
		<b>Define search</b><br>
			View the
			<select name="searchType" style="font-size:11px;vertical-align:middle">
				<option value="TURNS" >top rated cities</option>
				<option value="MAYORS">top rated mayors</option>
				<option value="DOWNLOADS">most downloaded cities</option>
			</select>
			in
			<select name="regionID" style="font-size:11px;vertical-align:middle">
				<option value="">all regions</option>
						<option value="122" >Kitty Creek</option>
							<option value="81" >Annarondacks</option>
							<option value="41" >Cook County</option>
							<option value="12" >Amarica</option>
							<option value="11" >Griffinland</option>
							<option value="83" >Spider Mountains</option>
							<option value="42" >Templinton</option>
							<option value="22" >Big Ben Basin</option>
							<option value="21" >Lake Lucky</option>
							<option value="17" >Sea Shaw</option>
							<option value="14" >Emlee Valley</option>
							<option value="23" >Wee Burg</option>
							<option value="16" >Molon Islands</option>
							<option value="13" >Dan's Grove</option>
						</select>
			<input type="image" name="search" src="images/hof/go_btn.gif" alt="Go" style="vertical-align:middle">
			<input type="hidden" name="search" value="true">
		</form>
		
		<form action="hof.php" method="get">
		<b>Search by keywords</b><br>
		Searches for creator name or city name<br>
		Enter keywords: <input type="text" name="keywords" value="" size="25" maxlength="255" style="font-size:11px;vertical-align:middle"> <input type="image" name="search" src="images/hof/go_btn.gif" alt="Go" style="vertical-align:middle"><br>
		<input type="checkbox" name="keywords_exact" value="true" style="vertical-align:middle">Exact match
		<input type="hidden" name="searchType" value="KEYWORD">
		<input type="hidden" name="search" value="true">
		</form>
			</div>
	<object
		classid="CLSID:D3D83E08-54D1-4E9D-8EAF-9F979D139294"
		codebase="teleport/MaxisSimCityScapeTeleX.cab#version=1,0,0,7"
		width="1"
		height="1"
		name="Teleporter"
		id="MaxisSimCityScapeTeleX Control">
		<param name="_Version" value="65536">
		<param name="_ExtentX" value="1323">
		<param name="_ExtentY" value="1323">
		<param name="_StockProps" value="0">
	</object>
	
	<div id="btm"><script language="JavaScript">png('images/all/btm_full.png',624,22,'');</script></div>
	<!--end content area-->
	<div id="footerdiv">
					<table width="577" border="0" cellspacing="0" cellpadding="0">
					<tr>
						<td align="center"><img src="/images/footers/maxislogo.gif" width="86" height="50" hspace="15" alt="Maxis"><a href="http://www.thesims.com" target="_new"><img src="/images/footers/simsdeluxe_logo.gif" width="72" height="50" hspace="5" vspace="5" border="0" alt="The Sims Deluxe Edition"></a><a href="http://simcity3000unlimited.ea.com" target="_new"><img src="/images/footers/sc3logo.gif" width="120" height="50" hspace="5" vspace="5" border="0" alt="SimCity 3000 Unlimited"></a><a href="http://www.thesimsonline.com" target="_new"><img src="/images/footers/tsologo.gif" width="67" height="50" hspace="5" vspace="5" border="0" alt="The Sims Online"></a><a href="http://www.thesimsconsole.com" target="_new"><img src="/images/footers/ps2_logo2.gif" width="70" height="50" hspace="5" vspace="5" border="0" alt="The Sims For PlayStation&trade;2"></a><a href="http://www.ea.com" target="_new"><img src="/images/footers/eagames_logo.gif" width="50" height="50" hspace="15" border="0" alt="EA"></a></td>
					</tr>
					<tr>
						<td align="center"><a href="http://www.esrb.com" target="_new"><img src="/images/footers/esrbe.gif" width="48" height="68" hspace="35" vspace="10" border="0" alt="Everyone"></a><a href="http://www.ea.com/global/legal/privacy.jsp" target="_new"><img src="/images/footers/Priv.jpg" width="116" height="43" hspace="35" vspace="10" border="0" alt="Privacy Policy"></a></td>
					</tr>
					<tr>
						<td align="center" class="LegalFooter">
							<p>&copy;2003 Electronic Arts Inc. All rights reserved.<br>
							<a href="http://www.ea.com/global/legal/legalnotice.jsp" target="_blank" style="color: #FFFFFF">Legal Notices</a> | <a href="http://www.ea.com/global/legal/tos.jsp" target="_blank" style="color: #FFFFFF">Terms of Service</a> | <a href="http://www.ea.com/global/legal/privacy.jsp" target="_blank" style="color: #FFFFFF">Privacy Policy</a></p>
						</td>
					</tr>
				</table>
						</body>
		</html>
			</div>
	