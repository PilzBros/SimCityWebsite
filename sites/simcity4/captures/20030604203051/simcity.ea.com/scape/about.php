		<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
		
		<html>
		<head>
			<title>About SimCityscape - SimCityscape</title>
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
	.top_item {font:bold 14px Arial; color:#339; margin:0 0 4 23; padding:12 0 0 0; }
	.mid_item {font:bold 14px Arial; color:#339; margin:0 0 4 23; padding:4 0 0 0; }
	.subitem {margin:0 17 0 23; padding:6 0 6 0; border-bottom:1px solid #f90; }
	.sub_btm {margin:0 17 0 23; padding:6 0 0 0; }
	#subhead_bg {position: absolute; background:url(images/all/subhead.gif); width:397; height:50; visibility = hidden;}
	#subhead {position: absolute; font-size:19px; font-weight:bold; font-style: italic; visibility = hidden;}
	#content_bg {position: absolute; background:url(images/all/content_narrow.gif); width:624; height:390; visibility = hidden;}
	#about {position: absolute; width:350px; height:384px; overflow:auto; padding-right:5px;visibility = hidden;}
	#regionalgameboard {position: absolute; width:350px; height:384px; overflow:auto; padding-right:5px;visibility = hidden;}
	#downloadanycity {position: absolute; width:350px; height:384px; overflow:auto; padding-right:5px;visibility = hidden;}
	#howto_download {position: absolute; width:350px; height:384px; overflow:auto; padding-right:5px;visibility = hidden;}
	#howto_mayorquick {position: absolute; width:350px; height:384px; overflow:auto; padding-right:5px;visibility = hidden;}
	#howto_mayorfull {position: absolute; width:350px; height:384px; overflow:auto; padding-right:5px;visibility = hidden;}
	#glossary {position: absolute; width:350px; height:384px; overflow:auto; padding-right:5px;visibility = hidden;}
	#sysreq_java {position: absolute; width:350px; height:384px; overflow:auto; padding-right:5px;visibility = hidden;}
	#sysreq_pri {position: absolute; width:350px; height:384px; overflow:auto; padding-right:5px;visibility = hidden;}
	#sysreq_ie {position: absolute; width:350px; height:384px; overflow:auto; padding-right:5px;visibility = hidden;}
	#features_bbs {position: absolute; width:350px; height:384px; overflow:auto; padding-right:5px;visibility = hidden;}
	#features_mayorslog {position: absolute; width:350px; height:384px; overflow:auto; padding-right:5px;visibility = hidden;}
	#features_mayorsupdater {position: absolute; width:350px; height:384px; overflow:auto; padding-right:5px;visibility = hidden;}
	#features_gameboard {position: absolute; width:350px; height:384px; overflow:auto; padding-right:5px;visibility = hidden;}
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
	var lastSelectedItem = 'about';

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

		loadText('about', 'What is SimCityscape&trade;?'); // initialize content window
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
		domObj = getElt(menus1);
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
					<div id="section_title"><img src="/scape/images/about/about_title.gif" width="624" height="57" alt="About SimCityscape"></div>
									<!--common framework-->
				<!--top-->
				<div id="logo"><a href="index.php"><img src="/scape/images/all/logo.gif" width="432" height="73" alt="SimCityscape"></a></div>
				<div id="reg_wing">
									<div id="top_rt"><img src="/scape/images/all/top_rt.gif" width="272" height="13" alt="Username Password"></div>
					<form action="/scape/about.php?" method="post">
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
				<div id="about_btn"><a href="/scape/about.php"><img src="/scape/images/all/about_btn_hi.jpg" width="75" height="54" alt="About"></a></div>
				<div id="news_info"><a href="/scape/news.php"><img src="/scape/images/all/news_info.jpg" width="78" height="53" alt="News & Info"></a></div>
				<div id="hof_btn"><!--a href="/scape/hof.php"--><img src="/scape/images/all/hof_btn_gray.jpg" width="80" height="52" alt="Hall of Fame"><!--/a--></div>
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
<div id="subhead">Welcome to SimCityscape&trade;!</div>
<div id="content_bg"></div>

<div id="about"><p>SimCityscape&trade; offers SimCity&trade; 4 players the chance to grab cities from a region game board, play them, and then upload them to the board for the next Mayor to develop or evolve.  Players work independently from each other on their cities in Mayor Mode, and by participating you will contribute to the collective picture of the region game board. Update your Mayor's Log to track the progress of your city, and view other Mayors' Logs to learn the tricks of the trade.</p><p>SimCityscape&trade; can also be your source for small, medium and large city files to use in your own regions. Grab any city at any point in its evolution and load it into your own SimCity&trade; 4 game.</p><p>Whether you want to grab cities in Download Mode or stake your claim in Mayor Mode, SimCityscape&trade; will become your one-stop shop to populate your region with cities from other players from around the world.</p><p>Learn more about <a href="javascript:loadText('regionalgameboard', 'What is SimCityscape&trade;?');">Mayor Mode</a> or <a href="javascript:loadText('downloadanycity', 'What is SimCityscape&trade;?');">Download Mode</a>.</p></div>
<div id="regionalgameboard"><h3>Playing the region game board</h3>
<img src="images/about/mayormode_btn_aboutscape.gif" align="left">Entering Mayor Mode allows you play the SimCityscape&trade; game. You can view available cities, become a Mayor and download the city file to play in your SimCity&trade; 4 game.  After developing (or destroying) the city you upload it back to regaional game board as many times as you want while you're still Mayor.</p><p>Once your turn is over, either after your two days are up or after you manually end your turn, the city becomes available for the next Mayor to join, download and play.</p><p>Create log entries telling the story of your city and take some snapshots and upload them to your Mayor's Log using the Mayor's Log Updater.</p><p>Learn more about <a href="javascript:loadText('downloadanycity', 'What is SimCityscape&trade;?');">Download Mode</a>.</p></div>
<div id="downloadanycity"><h3>Download any city</h3>
<img src="images/about/downloadmode_btn_aboutscape.gif" align="left">
Unless you are playing a city in Mayor Mode, you will be in Download Mode by default when you first open a region game board by selecting the View Region button on the Home page of SimCityscape&trade;.  While in this mode you are able to select and download city files to insert into regions within your SimCity&trade; 4 game.
<p>Select a city to see information such as City Name, Most Recent Mayor, Population, as well as the most recent Mayor's Log entry.</p><p>You can always get back to this mode by clicking on the Download Mode button on the left side of the game board</p><p>Learn more about <a href="javascript:loadText('regionalgameboard', 'What is SimCityscape&trade;?');">Mayor Mode</a>.</p></div>
<div id="howto_download"><h3>Download Mode</h3>
<img src="images/about/downloadmode_btn_aboutscape.gif" align="left" alt="Download Mode Button Example">
Download Mode gives you the opportunity to download as many city files as you want to insert into your SimCity&trade; 4 game.  To enter Download Mode, select a region from the region listing on the SimCityscape&trade; home page that corresponds to the city size you are most interested in and click the View Region button. Unless you are Mayor of a city within the region you choose, when you open the game board you will be in Download Mode, by default.<ul>
<li><strong>[S]</strong> Small - 64 x 64 pixels (1,024 x 1,024 meters)</li>
<li><strong>[M]</strong> Medium - 128 x 128 pixels (2,048 x 2,048 meters)</li>
<li><strong>[L]</strong> Large - 256 x 256 pixels (4,096 x 4,096 meters)</li>
</ul>
<p>After the Game Board opens, mouse over cities until you find one you are interested in downloading.  Click on a city to learn more about it; the selected city will have a yellow overlay once you click on it and various statistics will become available about that city such as Name, Population and Most Recent Mayor.</p><p>Once you have made up your mind click on the Download Button.  After accepting the Terms &amp; Conditions for Downloading Materials, a progress meter will be displayed, and you will have the chance to give the city file a unique name in your SimCity&trade; downloads directory on your hard drive at <code>C:\Documents and Settings\(your user name)\My Documents\SimCity 4\Regions\Downloads</code>.</p><p>After the download is complete, open your SimCity&trade; 4 game, enter a region and import your city file(s).</p>
<p>Need more information?  Check out the <a href="help.php">FAQ</a>.</p></div>
<div id="howto_mayorquick"><h3>Mayor Mode</h3>
<p>Mayor Mode allows you to work with other players to evolve a city in a round-robin type game.</p>
<p><img src="images/about/homeview_btn_aboutscape.gif" align="left" alt="View Region Button">From the home page of SimCityscape&trade; select a region that has available cities and <strong>click the View Region button</strong></p>
<p><img src="images/about/mayormode_btn_aboutscape.gif" align="left" alt="Mayor Mode Button"> Once the game board opens and the region loads, <strong>click on the Mayor Mode button</strong> on the left side of the game board</p>
<p><img src="images/about/view_btn_aboutscape.gif" align="left" alt="View Joinable Cities Button"> To see which cities are available in the region <strong>click the View Joinable Cities button</strong>.  Joinable cities will have a green overlay.</p>
<p><img src="images/about/join_btn_aboutscape.gif" align="left" alt="Join City Button"> After deciding and selecting a city, <strong>click the Join City button</strong>. Once you join a city it is yours and you are the Mayor for 48 hours or until you manually click the End Turn (<strong>X</strong>) button in the control panel. SimCityscape&trade; will download the city file to your hard drive at <code>C:\Documents and Settings\(your user name)\My Documents\SimCity 4\Regions\Downloads</code></p><p>Import it into your SimCity&trade; 4 game and build it up to greatness or unleash unspeakable disaster upon it.  You can upload it back to the Game Board as many times as you want during your 48 hours or you can wait until the end of your time and upload your final version.  After 48 hours, or after you manually end your turn, the city is put back into play (whether you've changed it or not) and the next Mayor can claim it.</p>
<p><img src="images/about/log_updater_btn_aboutscape.gif" align="left" alt="Update your Mayor's Log Button"> During your turn, you can update your Mayor's Log with snapshots and the story of your city.  You can post up to 10 screenshots and you can add, edit and delete text and captions at any time during your turn.</p>
<p>Need more information?  Check out the <a href="help.php">FAQ</a>.</p></div>
<div id="howto_mayorfull">Mayor full<p>
Mayor full<p>
Mayor full<p>
Mayor full<p>
Mayor full<p></div>
<div id="glossary"><h3>Glossary</h3>

<p><strong>City</strong>: A unique .sc4 file that a user can download, play within their SimCity&trade; 4 game and upload back to SimCityscape&trade; during the course of their turn.</p>

<p><strong>Join</strong>: To claim a city within a region for a turn during SimCityscape&trade;. By joining a city you become Mayor of that city for the duration of the turn, or until you manually end the turn.</p>

<p><strong>Mayor</strong>: A SimCity&trade; 4 product-registered user/avatar who joins a city within SimCityscape&trade; for a turn. An avatar can only join one city within SimCityscape&trade; at a time. A single user who uses multiple avatars (the web site allows 5 avatars per user) can join multiple cities by using multiple avatars</p>

<p><strong>Region</strong>: A map view containing 48 joinable cities. Unlike SimCity&trade; 4, there isn't regional terrain reconciliation or coordination of neighbor deals between cities within a region, unless users download neighboring cities and reconcile them within their own SimCity&trade; 4 game. Users contribute to the region by uploading their work to the region game board to alter the view of the region over time.</p>

<p><strong>Round</strong>: The period in which a regional map is active within SimCityscape&trade;, in essence the round is the "life cycle" of a region. A round is equal to a city being played for 10 turns. Alternately a round can time-out if 30 days pass since the regional map was added to SimCityscape&trade;.</p>

<p><strong>Turn</strong>: A two-day period in which someone who is a Mayor of a city has rights to upload new versions of the .sc4 file to SimCityscape&trade;. A turn can also be ended manually at any time.  A Mayor can upload as many iterative versions of the city to SimCityscape&trade; as they want during their turn.</p>
</div>
<div id="sysreq_java"><h3>Java Requirements</h3>
<p>SimCityscape&trade; uses Java to display and use the region game board. If you don't have Java on your computer you will need to download the current version and install it to work with Internet Explorer.</p><p>You can learn more about Java and download it for free from:  <a name="http://java.sun.com/getjava/download_issues.html#options" href="http://java.sun.com/getjava/download_issues.html#options" target="_blank">http://java.sun.com/getjava/download_issues.html#options</a>.  Make sure you get the right version for your computer, web browser and language</p></div>
<div id="sysreq_pri"><h3>Web site and Product<br>Registration Requirements</h3>
<p>SimCityscape&trade; is only available to registered users of SimCity&trade; 4 and you must be logged in to the web site to use SimCityscape&trade;.</p><p>You can <a href="http://simcity.max.ad.ea.com/registration/start.php">register</a> to use the web site or if you are already a registered user you can <a href="http://simcity.max.ad.ea.com/edit_avatar/manage_edit.php?action=serial">update your account</a> with your SimCity&trade; 4 serial number to get access to both Download and Mayor Modes.</p><p>You should also download and install the SimCity&trade; 4 <a href="http://simcity.ea.com/patch/index.php">Update</a> to participate in SimCityscape&trade;.
</div>
<div id="sysreq_ie"><h3>Browser and ActiveX Requirements</h3>
<p><strong>Browser</strong><br>Currently SimCityscape&trade; requires Microsoft's Internet Explorer version 6 or better.</p><p><strong>ActiveX</strong><br>ActiveX is a set of technologies that enables interactive content on the web and SimCityscape&trade; uses ActiveX to control the uploading and downloading of city files in the game.</p><p>We respect your privacy (read our <a href="http://www.ea.com/global/legal/privacy.jsp" target="_blank">Privacy Policy</a>) and only use ActiveX to locate and place files related to SimCityscape&trade;.  To learn more about ActiveX, visit Microsoft's <a href="http://www.microsoft.com/com/tech/activex.asp" target="_blank">ActiveX pages</a>.</p><p>To enable ActiveX in IE 6:
<ol>
<li>In the menu bar select Tools and pull-down to open Internet Options.</li>
<li>Click the Security Tab and open Custom Level. A scrollable list of security options appear.</li>
<li>
Go to the ActiveX Controls and Plug-Ins section.
</li>
<li>
Select Enable for both Run ActiveX Controls and plug-ins and Script ActiveX marked safe for scripting.
</li>
<li>
Click OK. A popup box appears, asking "...are you sure...?" 
</li>
<li>
Click Yes. 
</li>
<li>
Click OK. 
</li>
</ol>
</div>
<div id="features_bbs"><h3>BBS</h3>
<p>We've set up a separate bulletin board for SimCityscape&trade; fans to post about their SimCityscape&trade; experiences.</p><p>Use the BBS to learn about what other players are doing with the game, brag about your city, or just lurk and pick up helpful hints.</p><p>Just like the SimCity.com BBS, there will be Mayors to moderate and occasionally a Maxis staff member may pop in to get your feedback about the game.</p><p>Join the community at the SimCityscape&trade; <a href="/scape/bbs/">BBS</a>!</p></div>
<div id="features_mayorslog"><h3>Mayor's Log</h3>
<p>Here's the place where you can read the story about a city and download the city file from any Mayor's turn for that city.  Did one Mayor build up a stumbling farm community into a burgeoning metropolis?  Did another take a bedroom community and unleash an unimaginable disaster on it?</p><p>The Mayor's Log contains the history of the city for the life span of the region and contains past and current Mayor's screenshots and final or most recent comments as Mayor.</p><p>And from the Mayor's Log, you can also download city files from any turn for a city to import into your SimCity<SUP><FONT SIZE="-1">TM</FONT></SUP> 4 game from the Mayor's Log.</p></div>
<div id="features_mayorsupdater"><h3>Mayor's Log Updater</h3>
<p>Every Mayor has a story to tell and the Mayor's Log Updater is the tool you'll use to tell yours.</p><p>  During your turn as Mayor you can modify your Mayor's Log page as often as you want by using the Updater.  You can upload and manage up to nine snapshots and add or modify the text of your Mayor's Log.</p></div>
<div id="features_gameboard"><h3>SimCityscape&trade; Game Board</h3>
<p>By clicking on the View Region button on the front door of SimCityscape&trade; you'll pull up the region game board.</p><p>The game board has two modes:  Download Mode and Mayor Mode.  Both modes allow you to see the region board and depending on which mode you are in, you'll have different sets of buttons offering you different options.</p>
<p>Learn more about <a href="javascript:loadText('regionalgameboard', 'What is SimCityscape&trade;?');">Mayor Mode</a> or <a href="javascript:loadText('downloadanycity', 'What is SimCityscape&trade;?');">Download Mode</a>.</p></div>

<div id="about_btm"><script language="JavaScript">png('images/all/btm_narrow.png',624,22,'');</script></div>
<!--end content area-->
<!--expanding menu-->
<!--expanding menu-->
<div id="menuPanel">
	<!-- closed -->
	<div ID="closedMenu" CLASS="menu" STYLE="visibility: hidden;">
	<div class="menu_top"><a href="javascript:toggleMenu('menu1');"><div class="top_item">What is SimCityscape&trade;?</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('menu2');"><div class="mid_item">How to Play</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('menu3');"><div class="mid_item">Feature Descriptions</div></a></div>
	<div class="menu_btm"><a href="javascript:toggleMenu('menu4');"><div class="mid_item">System Requirements</div></a></div>
	<!--<div class="menu_btm"><a href="about.php"><div class="mid_item">About Home</div></a></div>-->
	</div>
	
	<!-- item 1 expanded -->
	<div ID="menu1" CLASS="menu" STYLE="visibility: hidden;">
	<div class="menu_top"><a href="javascript:toggleMenu('closedMenu');"><div class="top_item">What is SimCityscape&trade;?</div></a></div>
	<!-- begin dynamic -->
	<div class="submenu">
		<div class="subitem">
		<li></li><a href="javascript:loadText('about', 'What is SimCityscape&trade;?');">About</a><br>Read an overview of SimCityscape&trade;<br>
		<li></li><a href="javascript:loadText('regionalgameboard', 'What is SimCityscape&trade;?');">Join Mayor Mode</a><br>Work with other players to evolve a city in a round-robin type game<br>
		<li></li><a href="javascript:loadText('downloadanycity', 'What is SimCityscape&trade;?');">Download any city</a><br>Grab as many cities as you want for your own regions</div>
		</div>
	<!-- end dynamic -->
	<div class="menu_mid"><a href="javascript:toggleMenu('menu2');"><div class="mid_item">How to Play</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('menu3');"><div class="mid_item">Feature Descriptions</div></a></div>
	<div class="menu_btm"><a href="javascript:toggleMenu('menu4');"><div class="mid_item">System Requirements</div></a></div>
	<!--<div class="menu_btm"><a href="about.php"><div class="mid_item">About Home</div></a></div>--> 
	</div>
	
	<!-- item 2 expanded -->
	<div ID="menu2" CLASS="menu" STYLE="visibility: hidden;">
	<div class="menu_top"><a href="javascript:toggleMenu('menu1');"><div class="top_item">What is SimCityscape&trade;?</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('closedMenu');"><div class="mid_item">How to Play</div></a></div>
	<div class="submenu">
		<div class="subitem">
		<li></li><a href="javascript:loadText('howto_mayorquick', 'How to Play');">Mayor Mode Instructions</a><br>Learn the ins and outs of contributing to the region board<br>
		<li></li><a href="javascript:loadText('howto_download', 'How to Play');">Download Mode Instructions</a><br>How to grab any city, any time.<br>
		<li></li><a href="javascript:loadText('glossary', 'How to Play');">Glossary</a><br>Learn SimCityScape lingo
		<!-- <li></li><a href="javascript:loadText('howto_mayorfull', 'How to Play');">Mayor Mode Full Instructions</a>--></div></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('menu3');"><div class="mid_item">Feature Descriptions</div></a></div>
	<div class="menu_btm"><a href="javascript:toggleMenu('menu4');"><div class="mid_item">System Requirements</div></a></div>
	<!--<div class="menu_btm"><a href="about.php"><div class="mid_item">About Home</div></a></div>-->
	</div>
	
	<!-- item 3 expanded -->
	<div ID="menu3" CLASS="menu" STYLE="visibility: hidden;">
	<div class="menu_top"><a href="javascript:toggleMenu('menu1');"><div class="top_item">What is SimCityscape&trade;?</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('menu2');"><div class="mid_item">How to Play</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('closedMenu');"><div class="mid_item">Feature Descriptions</div></a></div>
	<div class="submenu">
		<div class="subitem">
			<li></li><a href="javascript:loadText('features_bbs', 'Feature Descriptions');">BBS</a><br>Plan strategies, discuss your region or share tips on the SimCityscape&trade;-specific BBS.
			<li></li><a href="javascript:loadText('features_mayorslog', 'Feature Descriptions');">Mayor's Log</a><br>See screenshots and learn more about the city you're about to download.
			<li></li><a href="javascript:loadText('features_mayorsupdater', 'Feature Descriptions');">Mayor's Log Updater</a><br>As a Mayor, use the Updater to create a story and add snapshots to your Mayor's Log
			<li></li><a href="javascript:loadText('features_gameboard', 'Feature Descriptions');">Game Board</a><br>Learn more about the region game board</div></div>
	<div class="menu_btm"><a href="javascript:toggleMenu('menu4');"><div class="mid_item">System Requirements</div></a></div>
	<!--<div class="menu_btm"><a href="about.php"><div class="mid_item">About Home</div></a></div>-->
	</div>
	
	<!-- item 4 expanded -->
	<div ID="menu4" CLASS="menu" STYLE="visibility: hidden;">
	<div class="menu_top"><a href="javascript:toggleMenu('menu1');"><div class="top_item">What is SimCityscape&trade;?</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('menu2');"><div class="mid_item">How to Play</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('menu3');"><div class="mid_item">Feature Descriptions</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('closedMenu');">
	<div class="mid_item">System Requirements</div></a></div>
	<div class="submenu">
		<div class="sub_btm">
			<li></li><a href="javascript:loadText('sysreq_ie', 'System Requirements');">Browser/ActiveX Requirements</a><br>Browser specifications and ActiveX information
			<li></li><a href="javascript:loadText('sysreq_java', 'System Requirements');">Java Requirements</a><br>What version of Java do you need?
			<li></li><a href="javascript:loadText('sysreq_pri', 'System Requirements');">Website Registration and<br>Product Requirements</a><br>Everything else you need to know</div>
		</div>
		<img src="images/all/menu_btm_lt.gif" width="227" height="13">
	<!--<div class="menu_btm"><a href="about.php"><div class="mid_item">About Home</div></a></div>--> 


	</div>

	<!-- item 5 expanded -->
	<div ID="menu5" CLASS="menu" STYLE="visibility: hidden;">
	<div class="menu_top"><a href="javascript:toggleMenu('menu1');"><div class="top_item">What is SimCityscape&trade;?</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('menu2');"><div class="mid_item">How to Play</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('menu3');"><div class="mid_item">Feature Descriptions</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('menu4');"><div class="mid_item">System Requirements</div></a></div>
	<div class="menu_mid"><a href="javascript:toggleMenu('menu5');"><div class="mid_item">About Home</div></a></div>
	<div class="submenu"><div class="sub_btm">Start Over</div><img src="images/all/menu_btm_lt.gif" width="227" height="13"></div>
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