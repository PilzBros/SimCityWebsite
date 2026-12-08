		<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
		
		<html>
		<head>
			<title>News & Info - SimCityscape</title>
							<link href="/scape/scripts/main.css" rel="stylesheet" type="text/css">
											<script language="JavaScript" src="/scape/scripts/xbdhtml.js"></script>
				<script language="JavaScript" src="/scape/scripts/mmjs.js"></script>
				<style type="text/css">
					#reg_wing {position: absolute; visibility: visible;}
					#reg_wing_in {position: absolute; visibility: hidden;}
				</style>
				<style type="text/css">
	.menu a {text-decoration:none; }
	.menu_top {background:url(images/all/menu_top.gif); width:227; height:33; margin:0; padding:0; }
	.menu_mid {background:url(images/all/menu_item.gif); width:227; height:25; margin:0; padding:0; }
	.menu_btm {background:url(images/all/menu_btm.gif); width:227; height:31; margin:0; padding:0; }
	.menu_btm_lt {background:url(images/all/menu_btm_lt.gif); width:227; height:13; margin:0; padding:0; }
	.submenu {background:url(images/all/menu_bg_lt.gif); width:227; font: normal 12px; margin:0; padding:0; }
	.top_item {font:bold 14px Arial; color:#339; margin:0 0 4 23; padding:12 0 0 0; text-decoration:none; }
	.mid_item {font:bold 14px Arial; color:#339; margin:0 0 4 23; padding:4 0 0 0; text-decoration:none; }
	.subitem {margin:0 17 0 23; padding:6 0 6 0; text-decoration:none; border-bottom:1px solid #f90; }
	.sub_btm {margin:0 17 0 23; padding:6 0 0 0; text-decoration:none; }
	#subhead_bg {position: absolute; background:url(images/all/subhead.gif); width:397; height:50; visibility = hidden;}
	#subhead {position: absolute; font-size:19px; font-weight:bold; font-style: italic; visibility = hidden;}
	#content_bg {position: absolute; background:url(images/all/content_narrow.gif); width:624; height:390; visibility = hidden;}
	#content {position: absolute; width:351; height:384; overflow:auto;padding-right:5px; visibility = hidden;}
	#news {position: absolute; width:351; height:384; overflow:auto;padding-right:5px; visibility = hidden;}
	#newsarchive {position: absolute; width:351; height:384; overflow:auto;padding-right:5px; visibility = hidden;}
	#about_btm {position: absolute; visibility = hidden;}
	#menuPanel {position: absolute; visibility = hidden;}
	#closedMenu {position: absolute; visibility = hidden;}
	#menu1 {position: absolute; visibility = hidden;}
	#menu2 {position: absolute; visibility = hidden;}
	#menu3 {position: absolute; visibility = hidden;}
	#menu4 {position: absolute; visibility = hidden;}
	#menu5 {position: absolute; visibility = hidden;}
	#headerdiv {visibility = hidden;}
	#footerdiv {visibility = hidden;}
	#reg_wing { visibility : hidden; }
	#reg_wing_in { visibility : hidden; }
</style>
<script language="JavaScript">
	var lastSelectedItem = "news";

	function loadText(item, heading) {
		setEltContent(getElt("subhead"), heading, false);
		setEltVisibility(getElt(lastSelectedItem), "hidden");
		moveEltTo(getElt(item),getAdjX(335),getAdjY(190));
		setEltVisibility(getElt(item), "visible");
		lastSelectedItem = item;
	} 

	// recenters the display, done when browser resized
	function repaint(){
		repaintCommon();
		
		// Page-specific elements
		moveEltTo(getElt("section_title"),getAdjX(89),getAdjY(83));
		moveEltTo(getElt("subhead_bg"),getAdjX(316),getAdjY(140));
		moveEltTo(getElt("subhead"),getAdjX(334),getAdjY(154));
		moveEltTo(getElt("content_bg"),getAdjX(89),getAdjY(190));
		moveEltTo(getElt("about_btm"),getAdjX(89),getAdjY(575));
		moveEltTo(getElt("closedMenu"),getAdjX(89),getAdjY(140));
		moveEltTo(getElt("menu1"),getAdjX(89),getAdjY(140));
		moveEltTo(getElt("menu2"),getAdjX(89),getAdjY(140));

		setEltVisibility(getElt("subhead_bg"), "visible");
		setEltVisibility(getElt("subhead"), "visible");
		setEltVisibility(getElt("content_bg"), "visible");
		setEltVisibility(getElt("about_btm"), "visible");
		setEltVisibility(getElt("menuPanel"), "visible");
		setEltVisibility(getElt("closedMenu"), "visible");
		setEltVisibility(getElt("headerdiv"), "visible");
		setEltVisibility(getElt("footerdiv"), "visible");
		setEltVisibility(getElt("reg_wing"), "visible");
		setEltVisibility(getElt("reg_wing_in"), "visible");
		
		moveEltTo(getElt("footerdiv"),getAdjX(110),getAdjY(630));
		
		loadText('news', 'Current News'); // initialize content window
	}
	
	// current stacked menu being displayed
	var currMenu;
	
	// array of the menu names
	menus = new Array();
	menus[0] = "closedMenu";
	menus[1] = "menu1";
	
	// setup the menu and start with #0 open
	function setCurrMenu(){
		domObj = getElt(menus[0]);
		vis = setEltVisibility(domObj,"visible");
		currMenu = domObj;
	}
	
	// open and close the selected menu
	function toggleMenu(elem){
		domObj = getElt(elem);
		setEltVisibility(currMenu,"hidden");
		setEltVisibility(domObj,"visible");
		currMenu = domObj;
	}
</script>
<div id="headerdiv">
		</head>
		<body onResize="repaint()" onload="repaint();setCurrMenu()">
							<!--begin interior content-->
					<div id="section_title"><img src="/scape/images/news/news_title.gif" width="624" height="57" alt="News & Info"></div>
									<!--common framework-->
				<!--top-->
				<div id="logo"><a href="index.php"><img src="/scape/images/all/logo.gif" width="432" height="73" alt="SimCityscape"></a></div>
				<div id="reg_wing">
									<div id="top_rt"><img src="/scape/images/all/top_rt.gif" width="272" height="13" alt="Username Password"></div>
					<form action="/scape/news.php?" method="post">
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
				<div id="news_info"><a href="/scape/news.php"><img src="/scape/images/all/news_info_hi.jpg" width="78" height="53" alt="News & Info"></a></div>
				<div id="hof_btn"><a href="/scape/hof.php"><img src="/scape/images/all/hof_btn.jpg" width="80" height="52" alt="Hall of Fame"></a></div>
				<div id="bbs_btn"><a href="/scape/bbs/"><img src="/scape/images/all/bbs_btn.jpg" width="78" height="52" alt="BBS"></a></div>
				<div id="help_btn"><a href="/scape/help.php"><img src="/scape/images/all/help_btn.jpg" width="75" height="52" alt="Help"></a></div>
				<div id="simcity4_btn"><a href="/"><img src="/scape/images/all/simcity4_btn.jpg" width="69" height="53" alt="SimCity 4"></a></div>
				<div id="btm_left"><img src="/scape/images/all/btm_left.jpg" width="36" height="23" alt=""></div>
				<!--end button nav-->
				<div id="console_rt"><img src="/scape/images/all/console_rt.gif" width="32" height="385" alt=""></div>
				<!--end framework-->
				</div>
<!--content area-->
<div id="subhead_bg"></div>
<div id="subhead">SimCityScape news</div>
<div id="content_bg"></div>
<div id="content">Welcome to SimCityScape news</div>
<div id="news">						 <!----start news item---->
						  <table width="100%" border="0" cellpadding="0" cellspacing="0">
                            <tr> 
                              <td>&nbsp;</td>
                              <td colspan="2" class="Date">Friday May 9, 2003</td>
                              <td>&nbsp;</td>
                            </tr>
                            <tr> 
                              <td>&nbsp;</td>
                              <td width="17"><img src="../images/news_icon.gif" width="17" height="17" hspace="0" vspace="0" border="0"></td>
                              <td width="100%" class="NewsTitle"><strong>Longer Mayoral Terms Added!</strong></td>
                              <td>&nbsp;</td>
                            </tr>
                            <tr> 
                              <td><img src="../images/spacer.gif" width="5" height="1"></td>
                              <td colspan="2" valign="top"><p>Want to play a city for a longer duration? We hear you!  "Spider Mountains" and "Annarondacks" now support longer mayoral terms. Build a city for five days instead of two in these special areas.</p>
							  </td>
                            </tr>
                            <tr> 
                              <td><img src="../images/spacer.gif" width="5" height="10"></td>
                              <td><img src="../images/spacer.gif" width="5" height="10"></td>
                              <td><img src="../images/spacer.gif" width="5" height="10"></td>
                            </tr>
                          </table>
						<!----end news item---->
						
						 <!----start news item---->
						  <table width="100%" border="0" cellpadding="0" cellspacing="0">
                            <tr> 
                              <td>&nbsp;</td>
                              <td colspan="2" class="Date">Tuesday, May 6, 2003</td>
                              <td>&nbsp;</td>
                            </tr>
                            <tr> 
                              <td>&nbsp;</td>
                              <td width="17"><img src="../images/news_icon.gif" width="17" height="17" hspace="0" vspace="0" border="0"></td>
                              <td width="100%" class="NewsTitle"><strong>SimCityscape™ is here!</strong></td>
                              <td>&nbsp;</td>
                            </tr>
                            <tr> 
                              <td><img src="../images/spacer.gif" width="5" height="1"></td>
                              <td colspan="2" valign="top">Play a city on the region game board or grab cities to fill out your own SimCity&trade; 4 regions in SimCity.com's newest feature: SimCityscape&trade; .<br>
							  </td>
                            </tr>
                            <tr> 
                              <td><img src="../images/spacer.gif" width="5" height="10"></td>
                              <td><img src="../images/spacer.gif" width="5" height="10"></td>
                              <td><img src="../images/spacer.gif" width="5" height="10"></td>
                            </tr>
                          </table>
						<!----end news item---->
<!----start news item---->
<table width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr> 
		<td>&nbsp;</td>
		<td colspan="2" class="Date">Tuesday, May 6, 2003</td>
		<td>&nbsp;</td>
	</tr>
	<tr> 
		<td>&nbsp;</td>
		<td width="17"><img src="../images/news_icon.gif" width="17" height="17" hspace="0" vspace="0" border="0"></td>
		<td width="100%" class="NewsTitle"><strong>Have you updated yet?</strong></td>
		<td>&nbsp;</td>
	</tr>
	<tr> 
		<td><img src="../images/spacer.gif" width="5" height="1"></td>
		<td colspan="2" valign="top">Improve your game's performance with the SimCity™ 4 update!  Update your game by using our automated updating system, or choose to download a self-extracting installer.<br>
		<a href="../patch/index.php" class="Link" target="_blank">Go To Update Page</a></td>
		</td>
	</tr>
	<tr> 
		<td><img src="../images/spacer.gif" width="5" height="10"></td>
		<td><img src="../images/spacer.gif" width="5" height="10"></td>
		<td><img src="../images/spacer.gif" width="5" height="10"></td>
	</tr>
</table>
<!----end news item---->
</div>
<div id="newsarchive">						 <!----start news item---->
						  <table width="100%" border="0" cellpadding="0" cellspacing="0">
                            <tr> 
                              <td>&nbsp;</td>
                              <td colspan="2" class="Date">Friday May 9, 2003</td>
                              <td>&nbsp;</td>
                            </tr>
                            <tr> 
                              <td>&nbsp;</td>
                              <td width="17"><img src="../images/news_icon.gif" width="17" height="17" hspace="0" vspace="0" border="0"></td>
                              <td width="100%" class="NewsTitle"><strong>Longer Mayoral Terms Added!</strong></td>
                              <td>&nbsp;</td>
                            </tr>
                            <tr> 
                              <td><img src="../images/spacer.gif" width="5" height="1"></td>
                              <td colspan="2" valign="top"><p>Want to play a city for a longer duration? We hear you!  "Spider Mountains" and "Annarondacks" now support longer mayoral terms. Build a city for five days instead of two in these special areas.</p>
							  </td>
                            </tr>
                            <tr> 
                              <td><img src="../images/spacer.gif" width="5" height="10"></td>
                              <td><img src="../images/spacer.gif" width="5" height="10"></td>
                              <td><img src="../images/spacer.gif" width="5" height="10"></td>
                            </tr>
                          </table>
						<!----end news item---->


						 <!----start news item---->
						  <table width="100%" border="0" cellpadding="0" cellspacing="0">
                            <tr> 
                              <td>&nbsp;</td>
                              <td colspan="2" class="Date">Tuesday, May 6, 2003</td>
                              <td>&nbsp;</td>
                            </tr>
                            <tr> 
                              <td>&nbsp;</td>
                              <td width="17"><img src="../images/news_icon.gif" width="17" height="17" hspace="0" vspace="0" border="0"></td>
                              <td width="100%" class="NewsTitle"><strong>SimCityscape™ is here!</strong></td>
                              <td>&nbsp;</td>
                            </tr>
                            <tr> 
                              <td><img src="../images/spacer.gif" width="5" height="1"></td>
                              <td colspan="2" valign="top">Play a city on the region game board or grab cities to fill out your own SimCity&trade; 4 regions in SimCity.com's newest feature: SimCityscape&trade; .<br>
							  </td>
                            </tr>
                            <tr> 
                              <td><img src="../images/spacer.gif" width="5" height="10"></td>
                              <td><img src="../images/spacer.gif" width="5" height="10"></td>
                              <td><img src="../images/spacer.gif" width="5" height="10"></td>
                            </tr>
                          </table>
						<!----end news item---->
<!----start news item---->
<table width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr> 
		<td>&nbsp;</td>
		<td colspan="2" class="Date">Tuesday, May 6, 2003</td>
		<td>&nbsp;</td>
	</tr>
	<tr> 
		<td>&nbsp;</td>
		<td width="17"><img src="../images/news_icon.gif" width="17" height="17" hspace="0" vspace="0" border="0"></td>
		<td width="100%" class="NewsTitle"><strong>Have you updated yet?</strong></td>
		<td>&nbsp;</td>
	</tr>
	<tr> 
		<td><img src="../images/spacer.gif" width="5" height="1"></td>
		<td colspan="2" valign="top">Improve your game's performance with the SimCity™ 4 update!  Update your game by using our automated updating system, or choose to download a self-extracting installer.<br>
		<a href="../patch/index.php" class="Link" target="_blank">Go To Update Page</a></td>
		</td>
	</tr>
	<tr> 
		<td><img src="../images/spacer.gif" width="5" height="10"></td>
		<td><img src="../images/spacer.gif" width="5" height="10"></td>
		<td><img src="../images/spacer.gif" width="5" height="10"></td>
	</tr>
</table>
<!----end news item---->
</div>

<div id="about_btm"><script language="JavaScript">png('images/all/btm_narrow.png',624,22,'');</script></div>
<!--end content area-->

<!--expanding menu-->
<div id="menuPanel">
	<!-- closed -->
	<div ID="closedMenu" CLASS="menu" STYLE="visibility: hidden;">
	<div class="menu_top"><a href="javascript:loadText('news', 'Current News');"><div class="top_item">Current News</div></a></div>
	<div class="menu_btm"><a href="javascript:loadText('newsarchive', 'News Archive');"><div class="mid_item">News Archive</div></a></div>
	</div>
	
	<!-- item 1 expanded -->
	<div ID="menu1" CLASS="menu" STYLE="visibility: hidden;">
	<div class="menu_top"><a href="javascript:toggleMenu('closedMenu');"><div class="top_item">Current News</div></a></div>
	<!-- begin dynamic -->
	<div class="submenu">
		<div class="subitem">Headline<br>
			Headline<br>
			Headline<br>
			Headline<br>
			Headline<br>
		</div>
	</div>
	<!-- end dynamic -->
	<div class="menu_btm"><a href="javascript:toggleMenu('menu2');"><div class="mid_item">News Archive</div></a></div>
	</div>
	
	<!-- item 2 expanded -->
	<div ID="menu2" CLASS="menu" STYLE="visibility: hidden;">
	<div class="menu_top"><a href="javascript:toggleMenu('menu1');"><div class="top_item">Current News</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('closedMenu');"><div class="mid_item">News Archive</div></a></div>
	<div class="submenu">
		<div class="sub_btm">
			Headline<br>
			Headline<br>
			Headline<br>
			Headline<br>
			Headline<br>
		</div>
		<img src="images/all/menu_btm_lt.gif" width="227" height="13"></div>
	</div>
</div>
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