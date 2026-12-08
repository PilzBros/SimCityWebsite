		<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
		
		<html>
		<head>
			<title>Help - SimCityscape</title>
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
	#rulesandregulations {position: absolute; width:351; height:384; overflow:auto;padding-right:5px; visibility = hidden;}
	#tipsandtricks {position: absolute; width:351; height:384; overflow:auto;padding-right:5px; visibility = hidden;}
	#faq {position: absolute; width:351; height:384; overflow:auto;padding-right:5px; visibility = hidden;}
	#howtoplay {position: absolute; width:351; height:384; overflow:auto;padding-right:5px; visibility = hidden;}
	#troubleshooting {position: absolute; width:351; height:384; overflow:auto;padding-right:5px; visibility = hidden;}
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
	var lastSelectedItem = "faq";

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
		moveEltTo(getElt("menu3"),getAdjX(89),getAdjY(140));
		moveEltTo(getElt("menu4"),getAdjX(89),getAdjY(140));
		moveEltTo(getElt("menu5"),getAdjX(89),getAdjY(140));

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

		loadText('faq', 'FAQ'); // initialize content window
	}
	
	// current stacked menu being displayed
	var currMenu;
	
	// array of the menu names
	menus = new Array();
	menus0 = "closedMenu";
	menus1 = "menu1";
	menus2 = "menu2";
	menus3 = "menu3";
	menus4 = "menu4";
	menus5 = "menu5";
	
	// setup the menu and start with #1 open
	function setCurrMenu(){
		domObj = getElt(menus0);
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
					<div id="section_title"><img src="/scape/images/help/help_title.gif" width="624" height="57" alt="Help"></div>
									<!--common framework-->
				<!--top-->
				<div id="logo"><a href="index.php"><img src="/scape/images/all/logo.gif" width="432" height="73" alt="SimCityscape"></a></div>
				<div id="reg_wing">
									<div id="top_rt"><img src="/scape/images/all/top_rt.gif" width="272" height="13" alt="Username Password"></div>
					<form action="/scape/help.php?" method="post">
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
				<div id="hof_btn"><!--a href="/scape/hof.php"--><img src="/scape/images/all/hof_btn_gray.jpg" width="80" height="52" alt="Hall of Fame"><!--/a--></div>
				<div id="bbs_btn"><a href="/scape/bbs/"><img src="/scape/images/all/bbs_btn.jpg" width="78" height="52" alt="BBS"></a></div>
				<div id="help_btn"><a href="/scape/help.php"><img src="/scape/images/all/help_btn_hi.jpg" width="75" height="52" alt="Help"></a></div>
				<div id="simcity4_btn"><a href="/"><img src="/scape/images/all/simcity4_btn.jpg" width="69" height="53" alt="SimCity 4"></a></div>
				<div id="btm_left"><img src="/scape/images/all/btm_left.jpg" width="36" height="23" alt=""></div>
				<!--end button nav-->
				<div id="console_rt"><img src="/scape/images/all/console_rt.gif" width="32" height="385" alt=""></div>
				<!--end framework-->
				</div>
<!--content area-->
<div id="subhead_bg"></div>
<div id="subhead">SimCityScape Help</div>
<div id="content_bg"></div>
<div id="content">Welcome to SimCityScape help.</div>
<div id="rulesandregulations"><ul>
	<li>Be polite to your fellow mayors. Do not grief play, use inappropriate language or be generally unpleasant to others.</li>
	<li>Do not spam your city all over the region.</li>
	<li>Do not post inappropriate or adult content in your city, Mayor’s Log or upon the BBS. Maxis reserves the right to delete content at anytime.</li>
	<li>Do not post in the Mayors Log or the BBS in ALL CAPS. This is considered shouting. Find a less “noisy” way to emphasize your ideas.</li>
	<li>A city can only be under your possession for up to 48 hours. If you are finished with your city in an earlier time frame or decide you no longer want to be mayor of a the city, please end your turn early by clicking the “end turn” button. This will allow others to join the city sooner.</li>
	<li>Once your turn has been ended, you will not be able to join that city again until someone else has had a chance to join it.</li>
	<li>SimCityscape™ is a multiplayer experience. Other mayors will alter your city and it will evolve into a different city then you initially designed. You can always download your original version of a city from the Mayor’s Log through the life of the region.</li>
	<li>When you are designing your city, try to take the neighboring cities and its borders under consideration.</li>
	<li>Maxis and EA reserve the right to delete any content at any time for any reason.</li>
</ul></div>
<div id="faq"><p><strong>How long is my city available?</strong><br>
Once you are in possession of a city slot on the grid, you can make unlimited updates to it for the next 48 hours, or you have manually ended your turn.  After the time has expired, you will be unable to make updates.  The city you last uploaded prior to your turn expiring is the one that will remain in the Mayors Log entry. It will be available for download until Maxis&trade; removes it.</p>

<p><strong>How many cities can I play at a time?</strong><br>
You may only play one city slot at a time on any given region.</p>

<p><strong>Can I play a city slot twice?</strong><br>
You may play a city slot twice, but not consecutively.</p>

<p><strong>Can I end my turn early?</strong><br>
Yes.  Simply click on the X button to end your turn.</p>

<p><strong>What if I forget to upload my city before my turn is up?</strong><br>
Unfortunately, when your turn has expired you may not upload to that city slot.  However, it is possible for you to wait until someone else has possessed that city slot and then reclaim it.  Or you can grab another city slot and upload it from there.</p>

<p><strong>Can I create my own region?</strong><br>
No.  You must play the regions that have been previously played.  However, we strongly encourage a group of players to land grab sections of a region and essentially build that region out.</p>

<p><strong>When I looked at City X's Mayor's Log, I noticed that there was a Turn 4 and a Turn 6, but no Turn 5.  Where's Turn 5?</strong><br>
Turn 5 (or whatever sequential turn that is missing) has been deleted due to offensive or inappropriate content.  <a href="http://www.ea.com/global/legal/tos.jsp" target="blank">Read more</a> about what constitutes inappropriate or offensive content.</p>

<p><strong>Will people from other countries be able to participate in SimCityscape™ ?</strong><br>
Yes!  However, we cannot support any language other than English.  Therefore, cities created in non-English language games are likely to display garbled text in Mayor's Logs here at the SimCityscape&trade; site and when cities are loaded into their SimCity&trade; 4 game.  This will not adversely affect your game.</p>

<p><strong>How long will a region live?</strong><br>
The life expectancy of a region is determined by Maxis, we will initially open our rounds for 10 plays per city slot, after which the city slot will close.  The region will close once all cities on the game board have been played through.</p>

<p><strong>What happens to my cities and Mayor's Logs when the region goes away?</strong><br>
When regions close, content that has surfaced as Hall of Fame material will be saved and accessible through the Hall of Fame. All other content will be deleted from our servers.  If you find material that you'd like to keep, please save this to your hard drives.</p>

<p><strong>I want to replicate a SimCityscape&trade; region in my game.  How do I do this?</strong><br>
By downloading our <a href="/downloads/getfile_pri.php?filename=scaperegions.zip" class="link">premade region configuration folders</a> into your C:\...\My Documents\SimCity 4\Regions\ folder, extracting the regions, and loading the region in your SimCity&trade; 4 game, you can create a region resembling the SimCityscape&trade; board.  The region config files are entitled LargeCitiesRegion, MediumCitiesRegion, and SmallCitiesRegion.</p>

</div>
<div id="howtoplay">Want to know how to play?  It's easy, just go to <a href="about.php">About</a> and click on 'How to Play'.</div>
<div id="troubleshooting"><p><strong>When updating a city, the city thumbnail image doesn't change.</strong><br>
When a game is saved, it goes through an intensive process of generating an updated 'thumbnail' view of the city for use in the region view. The generation of this thumbnail is CPU-intensive because the game must switch to a low zoom level, take a snapshot of the city, and then return to the zoom level the user was originally playing. We have added the feature where by using the keyboard Alt key during game saves bypasses the thumbnail generation phase (and uses the old thumbnail), resulting in a faster game save.</p> 

<p><strong>When entering the game board, I receive an error message stating that Java Virtual Machine is not loaded.</strong><br>
  SimCityscape requires that you have Java Virtual Machine installed in your browser. 
  <a href="http://java.sun.com/getjava/download_issues.html#options" target="_blank">Get 
  Java</a>.</p> 

<p><strong>I try to view a region from the main page but the region window comes up w/ a different region inside.</strong><br>
The servers compile the region image every 15 minutes.  Wait for it to update. </p>

<p><strong>When I attempt to upload my city, the progress bar shows up but doesn't update, and the uploading process hangs.</strong><br>
You can try a couple things:
<ol>
<li>
Make sure you are giving it sufficient time (could be several minutes on a slow connection) and that you are not clicking "OK" before getting a success or failure message.
</li>
<li>
Open your city in SimCity&trade; 4 and play it a little (i.e. make some changes).  Save the city and exit the game.  Upload the city again.
</li>
</ol></p>

<p><strong>When I upload my city, it shows up as flat terrain inside a black square.</strong><br>
Open the city in SimCity4 and save it.  Exit to region and make sure the thumbnail looks correct.  Close the game and upload the city again.</p></div>
<div id="tipsandtricks"><p>
<strong>You can choose your friends and your neighbors!</strong><br>
Want to make sure your cities borders match to its neighbors? Grab a few friends and embark on a land grab. Choose a few plots of neighboring empty land in a region and stake your claim
</p>
 
<p>
<strong>Make sure to log your entries in the Mayor’s Log.</strong><br>
The Mayor’s Log is a great way to express the direction you envision the city growing. Have you made neighbor deals or does your city have special needs?  Provide care instructions and additional information that would be useful for future mayors of your city. Detailed Mayor's Logs complete with snapshots are highly encouraged.
</p>
 
<p>
<strong>Meet other players on the SimCityscape™ BBS.</strong><br>
The BBS is a great place to discuss issues about a certain region, meet Mayors to help you build your city or the neighboring cities, get help with a problem you have been having or brainstorm ideas.
</p>
 
<p>
<strong>Design your city with the region in mind</strong><br>
Look at the overall theme of the region that you choose to set your city in and design your city to mesh well with the land features and the other cities that already exist. If a region is composed of mostly water, you may want to add a chain of islands rather then a large square plot of land. Reconciling edges is not recommended.
</p></div>
<div id="about_btm"><script language="JavaScript">png('images/all/btm_narrow.png',624,22,'');</script></div>
<!--end content area-->

<!--expanding menu-->
<div id="menuPanel">
	<!-- closed -->
	<div ID="closedMenu" CLASS="menu" STYLE="visibility: hidden;">
	<div class="menu_top"><a href="javascript:loadText('faq', 'FAQ');"><div class="top_item">FAQ</div></a></div>
	<div class="menu_mid"><a href="javascript:window.location='http://simcity.ea.com/scape/about.php?menuToDisplay=2&textToDisplay=howto_mayorquick&headerToDisplay=How to Play';"><div class="mid_item">How to Play</div></a></div>
	<div class="menu_mid"><a href="javascript:loadText('troubleshooting', 'Troubleshooting');"><div class="mid_item">Trouble Shooting</div></a></div>
	<div class="menu_mid"><a href="javascript:loadText('rulesandregulations', 'Rules and Regulations');"><div class="mid_item">Rules & Regulations</div></a></div>
	<div class="menu_btm"><a href="javascript:loadText('tipsandtricks', 'Tips and Tricks');"><div class="mid_item">Tips & Tricks</div></a></div>
	</div>
	
	<!-- item 1 expanded -->
	<div ID="menu1" CLASS="menu" STYLE="visibility: hidden;">
	<div class="menu_top"><a href="javascript:toggleMenu('closedMenu');"><div class="top_item">Rules & Regulations</div></a></div>
	<!-- begin dynamic 
	<div class="submenu"><div class="subitem">Hi Mom!</div></div>
	<!-- end dynamic -->
	<div class="menu_mid"><a href="javascript:toggleMenu('menu2');"><div class="mid_item">FAQ</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('menu3');"><div class="mid_item">Trouble Shooting</div></a></div>
	<div class="menu_btm"><a href="javascript:toggleMenu('menu5');"><div class="mid_item">Tips & Tricks</div></a></div>
	</div>
	
	<!-- item 2 expanded -->
	<div ID="menu2" CLASS="menu" STYLE="visibility: hidden;">
	<div class="menu_top"><a href="javascript:toggleMenu('menu1');"><div class="top_item">Rules & Regulations</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('closedMenu');"><div class="mid_item">FAQ</div></a></div>
	<div class="submenu"><div class="subitem">This is where the menu information goes<br>More menu info<br>More menu info<br>More menu info</div></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('menu4');"><div class="mid_item">Trouble Shooting</div></a></div>
	<div class="menu_btm"><a href="javascript:toggleMenu('menu5');"><div class="mid_item">Tips & Tricks</div></a></div>
	</div>
	
	<!-- item 3 expanded -->
	<div ID="menu3" CLASS="menu" STYLE="visibility: hidden;">
	<div class="menu_top"><a href="javascript:toggleMenu('menu1');"><div class="top_item">Rules & Regulations</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('menu2');"><div class="mid_item">FAQ</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('closedMenu');"><div class="mid_item">Trouble Shooting</div></a></div>
	<div class="submenu"><div class="subitem">This is where the menu information goes<br>More menu info</div></div>
	<div class="menu_btm"><a href="javascript:toggleMenu('menu5');"><div class="mid_item">Tips & Tricks</div></a></div>
	</div>
	
	<!-- item 4 expanded -->
	<div ID="menu4" CLASS="menu" STYLE="visibility: hidden;">
	<div class="menu_top"><a href="javascript:toggleMenu('menu1');"><div class="top_item">Rules & Regulations</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('menu2');"><div class="mid_item">FAQ</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('menu3');"><div class="mid_item">Trouble Shooting</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('closedMenu');"><div class="mid_item">Vote!</div></a></div>
	<div class="submenu"><div class="subitem">This is where the menu information goes<br>More menu info<br>More menu info</div></div>
	<div class="menu_btm"><a href="javascript:toggleMenu('menu5');"><div class="mid_item">Hall of Fame</div></a></div>
	</div>
	
	<!-- item 5 expanded -->
	<div ID="menu5" CLASS="menu" STYLE="visibility: hidden;">
	<div class="menu_top"><a href="javascript:toggleMenu('menu1');"><div class="top_item">Rules & Regulations</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('menu2');"><div class="mid_item">FAQ</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('menu3');"><div class="mid_item">Trouble Shooting</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('closedMenu');"><div class="mid_item">Tips & Tricks</div></a></div>
	<div class="submenu"><div class="sub_btm">This is where the menu information goes</div><img src="images/all/menu_btm_lt.gif" width="227" height="13"></div>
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