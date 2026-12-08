		<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
		
		<html>
		<head>
			<title>Home - SimCityscape</title>
							<link href="/scape/scripts/main.css" rel="stylesheet" type="text/css">
											<script language="JavaScript" src="/scape/scripts/xbdhtml.js"></script>
				<script language="JavaScript" src="/scape/scripts/mmjs.js"></script>
				<style type="text/css">
					#reg_wing {position: absolute; visibility: visible;}
					#reg_wing_in {position: absolute; visibility: hidden;}
				</style>
				<style type="text/css">
	.feature_ind {padding:1 10 1 22; }
	.TickerPanel {left : 0; top : 0; position : absolute; clip : auto; visibility : hidden; z-index : 1 }
	#ticker_bg {position: absolute; visibility : hidden;}
	#ticker {position: absolute; width:582; height:20; visibility : hidden;}
	#content_bg {position: absolute; background:url(images/home/content_bg.gif); width:624; height:446; visibility : hidden;}
	#console_btm {position: absolute; visibility : hidden;}
	#features {position: absolute; background:url(images/home/feature_mid.gif); width:231; margin:0; padding:0; visibility : hidden;}
	#map_views_hdr {position: absolute; visibility : hidden;}
	#mapImagePanel {position: absolute; visibility : hidden;}
	#view_btn {position: absolute; cursor:pointer; visibility : hidden;}
	#map_left {position: absolute; visibility : hidden;}
	#map_rt {position: absolute; visibility : hidden;}
	#map_list_hdr {position: absolute; visibility : hidden;}
	#mapTitlePanel {position: absolute; background:url(images/home/map_title_bg.gif); width:255; height:25; font-weight:bold; visibility : hidden;}
	#nextButton {position: absolute; cursor:pointer; visibility : hidden;}
	#prevButton {position: absolute; cursor:pointer; visibility : hidden;}
	#map_list_bg {position: absolute; background:url(images/home/map_list_bg.gif); width:138; height:181; visibility : hidden;}
	#mapListPanel {position:absolute;width:129;height:158;overflow:auto;visibility:hidden;}
	#mapTextPanel {position: absolute; background:url(images/home/desc_bg.gif); width:255; height:181; visibility : hidden;}
	#reg_wing { visibility : hidden; }
	#reg_wing_in { visibility : hidden; }
</style>

<script language="JavaScript">

	// recenters the display, done when browser resized
	function repaint(){
		repaintCommon();
		moveEltTo(getElt("footerdiv"),getAdjX(115),getAdjY(620));
	
		// Page-specific elements
		moveEltTo(getElt("ticker_bg"),getAdjX(89),getAdjY(83));
		moveEltTo(getElt("ticker"),getAdjX(110),getAdjY(100));
		moveEltTo(getElt("content_bg"),getAdjX(89),getAdjY(126));
		moveEltTo(getElt("console_btm"),getAdjX(89),getAdjY(572));
		moveEltTo(getElt("features"),getAdjX(89),getAdjY(126));
		moveEltTo(getElt("map_views_hdr"),getAdjX(320),getAdjY(126));
		moveEltTo(getElt("mapImagePanel"),getAdjX(328),getAdjY(171));
		moveEltTo(getElt("map_left"),getAdjX(320),getAdjY(171));
		moveEltTo(getElt("map_rt"),getAdjX(699),getAdjY(171));
		moveEltTo(getElt("map_list_hdr"),getAdjX(320),getAdjY(380));
		moveEltTo(getElt("mapTitlePanel"),getAdjX(458),getAdjY(380));
		moveEltTo(getElt("map_list_bg"),getAdjX(320),getAdjY(405));
		moveEltTo(getElt("mapListPanel"),getAdjX(328),getAdjY(405));
		moveEltTo(getElt("mapTextPanel"),getAdjX(458),getAdjY(405));
		moveEltTo(getElt("view_btn"),getAdjX(614),getAdjY(382));
		moveEltTo(getElt("prevButton"),getAdjX(467),getAdjY(384));
		moveEltTo(getElt("nextButton"),getAdjX(487),getAdjY(384));
	}
	
	// current view index for the photo and associated displays
	var currentView = 0;
	
	// current regionID selected to pass to region page
	var regionID = 0;
	
	// simple object to hold individual snapshot data
	function View(image,shortName,title,text,regionID,imgSource){
		this.image = image;
		this.shortName = shortName;
		this.title = title;
		this.text = text;
		this.regionID = regionID;
		this.imgSource = imgSource;
	}
	
	// load the snapshot data into array (individual lines created with PHP)
	var views = new Array();
	views[0] = new View("/sc4_exchange/SimCityScape/region_122/snapshots/snapshot.jpg","Kitty Creek [L]","Kitty Creek","This is a Maxis moderated region.  Its rules are simple; Play a city turn for 5 days, while maintaining the original landscape.  Cities not maintaining the landscape will be deleted.<p>Region's city sizes: Large<br>Active players: 46<br>Number of playable cities: 2<br>Turn length: 5 days",122);
		views[1] = new View("/sc4_exchange/SimCityScape/region_81/snapshots/snapshot.jpg","Annarondacks [L]","Annarondacks","Lakes, forests, and numerous winter sports resorts, attract many tourists, and was once the site of the 1964 Winter SimOlympics.\n\n<P>\nThis region contains turn lengths of 5 days.<p>Region's city sizes: Large<br>Active players: 19<br>Number of playable cities: 29<br>Turn length: 5 days",81);
		views[2] = new View("/sc4_exchange/SimCityScape/region_41/snapshots/snapshot.jpg","Cook County [L]","Cook County","The wind sweeps across vast stretches of plains, as if whispering “develop me.”\n\n<P>\nRecently Updated:<BR>\nThis region contains turn lengths of 5 days.<p>Region's city sizes: Large<br>Active players: 10<br>Number of playable cities: 38<br>Turn length: 5 days",41);
		views[3] = new View("/sc4_exchange/SimCityScape/region_12/snapshots/snapshot.jpg","Amarica [L]","Amarica","Discovered in 2003, Amarica is the new world.<p>Region's city sizes: Large<br>Active players: 12<br>Number of playable cities: 36<br>Turn length: 2 days",12);
		views[4] = new View("/sc4_exchange/SimCityScape/region_11/snapshots/snapshot.jpg","Griffinland [L]","Griffinland","In a world where water reigns, Griffinland springs to life.<p>Region's city sizes: Large<br>Active players: 4<br>Number of playable cities: 44<br>Turn length: 2 days",11);
		views[5] = new View("/sc4_exchange/SimCityScape/region_83/snapshots/snapshot.jpg","Spider Mount... [M]","Spider Mountains","Once inhabited by a spider so large, no one dared move into the area.  Nowadays the spider has taken up a career in a traveling sideshow act, leaving the region spider free. \n\n<P>\nThis region contains turn lengths of 5 days.<p>Region's city sizes: Medium<br>Active players: 21<br>Number of playable cities: 27<br>Turn length: 5 days",83);
		views[6] = new View("/sc4_exchange/SimCityScape/region_42/snapshots/snapshot.jpg","Templinton [M]","Templinton","Civilizations have always grown from the fertile river valleys, Templinton is no exception.<p>Region's city sizes: Medium<br>Active players: 5<br>Number of playable cities: 43<br>Turn length: 2 days",42);
		views[7] = new View("/sc4_exchange/SimCityScape/region_22/snapshots/snapshot.jpg","Big Ben Basi... [M]","Big Ben Basin","The lands have been shifting beneath these shallow waters, making it prime realestate for developers.<p>Region's city sizes: Medium<br>Active players: 2<br>Number of playable cities: 46<br>Turn length: 2 days",22);
		views[8] = new View("/sc4_exchange/SimCityScape/region_21/snapshots/snapshot.jpg","Lake Lucky [M]","Lake Lucky","Formed by a giant asteroid 3 million years ago, Lake Lucky is now a vacation haven.<p>Region's city sizes: Medium<br>Active players: 5<br>Number of playable cities: 43<br>Turn length: 2 days",21);
		views[9] = new View("/sc4_exchange/SimCityScape/region_17/snapshots/snapshot.jpg","Sea Shaw [M]","Sea Shaw","With recent development interest, Sea Shaw promises to undergo a  real estate boom.<p>Region's city sizes: Medium<br>Active players: 2<br>Number of playable cities: 46<br>Turn length: 2 days",17);
		views[10] = new View("/sc4_exchange/SimCityScape/region_14/snapshots/snapshot.jpg","Emlee Valley [M]","Emlee Valley","Pioneered by Maxoids, additional settlers have been moving in ever since.\n\n<P>\nRecently Updated:<BR>\nThis region contains turn lengths of 5 days.<p>Region's city sizes: Medium<br>Active players: 15<br>Number of playable cities: 33<br>Turn length: 5 days",14);
		views[11] = new View("/sc4_exchange/SimCityScape/region_23/snapshots/snapshot.jpg","Wee Burg [S]","Wee Burg","In the wee county of Wee Burg, little cities populate the quaint countryside.<p>Region's city sizes: Small<br>Active players: 6<br>Number of playable cities: 42<br>Turn length: 2 days",23);
		views[12] = new View("/sc4_exchange/SimCityScape/region_16/snapshots/snapshot.jpg","Molon Island... [S]","Molon Islands","Islands rise from the oceans forming this vast archipelago.<p>Region's city sizes: Small<br>Active players: 2<br>Number of playable cities: 46<br>Turn length: 2 days",16);
		views[13] = new View("/sc4_exchange/SimCityScape/region_13/snapshots/snapshot.jpg","Dan's Grove [S]","Dan's Grove","Farmer Dan ran a pistachio orchard on this soil, until approached by a developer.  The region has been growing ever since.<p>Region's city sizes: Small<br>Active players: 8<br>Number of playable cities: 40<br>Turn length: 2 days",13);
		
	var playerActiveText = "";
	
	// build image array from snapshot data
	var imageObjs = new Array(views.length);
	for(var i=0; i<imageObjs.length; i++){
		imageObjs[i] = new Image(258, 160);
		imageObjs[i].src = views[i].image;
	}
	
	// set the current view to the specified index and de-select all other views
	function setView(index){
		document.mapImage.src = imageObjs[index].src;
		
		// swap the map text and titles
		for(var i=0; i<views.length; i++){
			setEltVisibility(getElt("mapText" + i),"hidden");
			setEltVisibility(getElt("mapTitle" + i),"hidden");
			setEltBackgroundColor(getElt("mapLabel" + i),"#ffd95b");
		}
		setEltVisibility(getElt("mapText" + index),"visible");
		setEltVisibility(getElt("mapTitle" + index),"visible");
		setEltBackgroundColor(getElt("mapLabel" + index),"#fff5d6");
		
		currentView = index;
		regionID = views[index].regionID;
	}
	
	// set the view to the next view after the current view (or 0)
	function nextView(){
		if(currentView < views.length-1){setView(currentView + 1);} 
		else {setView(0);}
	}
	
	// set the view to the view one less than the current view (or length-1)
	function previousView(){
		if(currentView > 0){setView(currentView - 1);} 
		else {setView(views.length-1);}
	}
</script>

<script language="JavaScript" src="scripts/ticker.js"></script>
<script language="JavaScript">
	var g_ticker = null
	
	function OnLoad()
	{
	
		var left = getEltPageLeft( getElt( "ticker" ))
		var top = getEltPageTop( getElt( "ticker" )) - 3
		var width = getElt( "ticker" ).offsetWidth
		var height = getElt( "ticker" ).offsetHeight + 2
		
		g_ticker = new Ticker( "g_ticker", left, top, width, height, 3, 60, 2000, 4 )
		g_ticker._Append( "tickerMsg1" )
		g_ticker._Append( "tickerMsg2" )
		g_ticker._Append( "tickerMsg3" )
		g_ticker._Append( "tickerMsg4" )
		g_ticker._Append( "tickerMsg5" )
		
		g_ticker._Start()
		
		setEltVisibility(getElt("ticker_bg"), "visible");
		setEltVisibility(getElt("ticker"), "visible");
		setEltVisibility(getElt("content_bg"), "visible");
		setEltVisibility(getElt("console_btm"), "visible");
		setEltVisibility(getElt("features"), "visible");
		setEltVisibility(getElt("map_views_hdr"), "visible");
		setEltVisibility(getElt("mapImagePanel"), "visible");
		setEltVisibility(getElt("view_btn"), "visible");
		setEltVisibility(getElt("map_left"), "visible");
		setEltVisibility(getElt("map_rt"), "visible");
		setEltVisibility(getElt("map_list_hdr"), "visible");
		setEltVisibility(getElt("mapTitlePanel"), "visible");
		setEltVisibility(getElt("nextButton"), "visible");
		setEltVisibility(getElt("prevButton"), "visible");
		setEltVisibility(getElt("map_list_bg"), "visible");
		setEltVisibility(getElt("mapListPanel"), "visible");
		setEltVisibility(getElt("mapTextPanel"), "visible");
		setEltVisibility(getElt("headerdiv"), "visible");
		setEltVisibility(getElt("footerdiv"), "visible");
		setEltVisibility(getElt("reg_wing"), "visible");
		setEltVisibility(getElt("reg_wing_in"), "visible");
		
		for(var i=0; i<views.length; i++){
			setEltVisibility(getElt("mapLabel" + i), "visible");
		}
		
		if (views.length > 0)
			setView(0);
	}
	
	function OnResize()
	{
		repaint()
		var left = getEltPageLeft( getElt( "ticker" ))
		var top = getEltPageTop( getElt( "ticker" )) - 3
		g_ticker._MoveTo( left, top )
	}
</script>

<div id="headerdiv" style='visibility:hidden;'>
		</head>
		<body onResize="OnResize()" onload="OnLoad();repaint();OnLoad();">
						<!--common framework-->
				<!--top-->
				<div id="logo"><a href="index.php"><img src="/scape/images/all/logo.gif" width="432" height="73" alt="SimCityscape"></a></div>
				<div id="reg_wing">
									<div id="top_rt"><img src="/scape/images/all/top_rt.gif" width="272" height="13" alt="Username Password"></div>
					<form action="/scape/index.php?" method="post">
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
				<div id="home_btn"><a href="/scape/index.php"><img src="/scape/images/all/home_btn_hi.jpg" width="69" height="48" alt="Home"></a></div>
				<div id="about_btn"><a href="/scape/about.php"><img src="/scape/images/all/about_btn.jpg" width="75" height="54" alt="About"></a></div>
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
<!--begin interior content-->
<div id="ticker_bg"><img src="images/home/ticker_bg.gif" width="624" height="43" alt=""></div>
<div id="ticker"></div>
<div id="content_bg"></div>
<div id="console_btm"><img src="images/home/console_btm.gif" width="624" height="14" alt=""></div>
<div id="features">
<!--feature 1-->
	<img src="images/home/feature_top.gif" width="231" height="14" alt=""><br>
	
	<div class="feature_ind"><a href="http://simcity.ea.com/scape/mayors_log.php?regionID=14&tileNo=42" target="_blank"><img src="images/home/fabulousland.gif" alt="SimCityscape" width="192" height="149" border="0"></a></div>
	<img src="images/home/feature_btm.gif" width="231" height="13" alt=""><br>
<!--feature 2-->
	<img src="images/home/feature_top.gif" width="231" height="14" alt="">
	<div class="feature_ind"><font size="2"><strong>Welcome to SimCityscape&trade;!</strong></font><br>
<font size="2">Play a city on the region game board or grab cities to fill out your own SimCity&trade; 4 regions.</font><br><br><font size="2"><strong>Did you know...?</strong></font><br><font size="2">  
You can take snapshots in your game and upload them to Simcityscape&trade;!  Upload them through your Mayor's Log Updater and spotlight special features of your city.
</font>
</div>
	<img src="images/home/feature_btm.gif" width="231" height="13" alt=""></div> 
<div id="map_views_hdr"><img src="images/home/map_views_hdr.gif" width="393" height="45" alt="Region Views"></div>
<div id="mapImagePanel"><img src="images/home/sample_map.jpg" name="mapImage" width="371" height="209"></div>
<div id="map_left"><img src="images/home/map_left.gif" width="8" height="209" alt=""></div>
<div id="map_rt"><img src="images/home/map_rt.gif" width="14" height="209" alt=""></div>
<div id="map_list_hdr"><img src="images/home/map_list_hdr.gif" width="138" height="25" alt="Region List"></div>
<div id="mapTitlePanel">
	<div style="padding:5 100 5 52;">
		<script language="JavaScript">
			for(var i=0; i<views.length; i++){
				document.write("<div id='mapTitle" + i + "' name='mapTitle" + i + "' style='position:absolute;visibility:hidden;'>" + views[i].title + "</div>");
			}
		</script>
	</div>
</div>
<div id="prevButton" onClick="previousView()"><img src="images/home/left_arrow.gif" width="17" height="17" alt="Previous" title="Previous Map"></div>
<div id="nextButton" onClick="nextView()"><img src="images/home/right_arrow.gif" width="17" height="17" alt="Next" title="Next Map"></div>
<div id="map_list_bg"></div>
<div id="mapListPanel">
	<script language="JavaScript">
		for(var i=0; i<views.length; i++){
			document.write("<div id='mapLabel" + i + "' name='mapLabel" + i + "' onClick='setView(" + i + ")' style='cursor:pointer;text-indent:8px;visibility:hidden;'>" + views[i].shortName + "</div>");
		}
	</script>
</div>
<div id="view_btn" onclick="var win = window.open('region.php?regionID=' + regionID,'gui_window','width=800,height=600');win.focus();"><img src="images/home/view_btn.gif" width="76" height="20" alt="View Region"></div>
<div id="mapTextPanel">
	<script language="JavaScript">
		for(var i=0; i<views.length; i++){
			document.write("<div id='mapText" + i + "' name='mapText" + i + "' style='margin:6 10;width:220;height:152;overflow:auto;position:absolute;visibility:hidden;'>" + views[i].text + "<p>" + playerActiveText + "</div>"); 
		}
		
		// Default the selected region to the first one if exists
		//if (views.length > 0) {
		//	setView(0);
		//}
	</script>
</div>

<div id="tickerMsg1" class="TickerPanel">
	<b>Welcome to SimCityscape&trade;!</b>
</div>
<div id="tickerMsg2" class="TickerPanel">
	<b><font color="#FF0000">Download the NEW SimCity&trade; 4 Update!</font>&nbsp;&nbsp;<a href="../patch/index.php" class="Link"><font color="#FF0000">Get the Update!</font></a></b>
</div>
<div id="tickerMsg3" class="TickerPanel">
	<b>Longer Mayoral terms in Spider Mountains and Annarondacks - 5 days per turn!</a></b>
</div>
<div id="tickerMsg4" class="TickerPanel">
	<b>Lost? Confused? <a href="help.php">Get Enlightened!</a></b>
</div>
<div id="tickerMsg5" class="TickerPanel">
	<b>Wondering what SimCityscape is all <a href="about.php">About?</a></b>
</div>


<div id="footerdiv" style='visibility:hidden;'>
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