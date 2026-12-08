		<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
		
		<html>
		<head>
			<title>Building & Prop Downloads - SimCity.com</title>
							<link href="/stylesheets/main.css" rel="stylesheet" type="text/css">
											<script language="JavaScript" type="text/JavaScript">
				// used by ticker.js
				var g_ticker = null
				</script>
				<script language="JavaScript" type="text/JavaScript" src="/code/ticker.js"></script>
				<script language="JavaScript" type="text/JavaScript" src="/code/position.js"></script>
				<style type="text/css">
					.MenuPart
					{
						position : absolute;
						left : 0;
						top : 0;
						visibility : hidden;
						z-index : 2
					}
					.TickerPanel
					{
						left : 0
						top : 0;
						position : absolute;
						clip : auto;
						visibility : hidden;
						z-index : 1
					}
				</style>
						</head>
		<body onload="OnLoad()" onresize="OnResize()" onmouseout="OnMouseEvent()" onmousemove="OnMouseEvent()" onmouseover="OnMouseEvent()" onclick="OnClick()">
							<table width="600" border="0" cellspacing="0" cellpadding="0" align="center" id="foreground" style="visibility: hidden;">
						<tr>
							<td width="134" valign="top">
								<table width="134" border="0" cellspacing="0" cellpadding="0">
									<tr>
										<td><img src="/images/1.gif" width="134" height="60"></td>
									</tr>
									<tr>
										<td id="menuBar1_frame"><img src="/images/nav/home_background_off.gif" width="134" height="50" border="0"></td>
									</tr>
									<tr>
										<td id="menuBar2_frame"><img src="/images/nav/about_background_off.gif" width="134" height="50" border="0"></td>
									</tr>
									<tr>
										<td id="menuBar3_frame"><img src="/images/nav/tipstricks_background_off.gif" width="134" height="50"></td>
									</tr>
									<tr>
										<td id="menuBar4_frame"><img src="/images/nav/community_background_off.gif" width="134" height="50"></td>
									</tr>
									<tr>
										<td id="menuBar5_frame"><img src="/images/nav/coolstuff_background_on.gif" width="134" height="50"></td>
									</tr>
									<tr>
										<td id="menuBar7_frame"><img src="/images/nav/play_background_off.gif" width="134" height="50"></td>
									</tr>
									<tr>
										<td id="menuBar6_frame"><img src="/images/nav/exchange_background_off.gif" width="134" height="50"></td>
									</tr>
									<tr>
										<td id="menuBar8_frame"><img src="/images/nav/help_background_off.gif" width="134" height="50"></td>
									</tr>
									<tr>
										<td><img src="/images/nav_bottom.gif" width="134" height="116"></td>
									</tr>
								</table>
							</td>
							<td width="466" valign="top">
								<table width="100%" border="0" cellspacing="0" cellpadding="0">
									<tr>
										<td>
											<table border="0" align="center" cellpadding="0" cellspacing="0" name="main">
												<tr>
													<td colspan="2">
														<table border="0" cellspacing="0" cellpadding="0">
															<tr> 
																<td><img src="/images/2.gif" width="354" height="70" border="0"></td>
																<td width="284" height="70">
																						<!-- Not logged in box -->
																	<table width="283" height="70" border="0" cellpadding="0" cellspacing="0" background="/images/login/background_master.gif">
																		<form action="/coolstuff/landmarks/index.php?" method="post">
																		<tr>
																			<td align="right" valign="top">
																				<table width="255" border="0" cellspacing="0" cellpadding="0">
																					<tr>
																						<td valign="bottom"><img src="/images/login/screenname.gif" width="63" height="8" hspace="13" vspace="3"></td>
																						<td width="10"><img src="/images/spacer.gif" width="10" height="20"></td>
																						<td valign="bottom"><img src="/images/login/password.gif" width="46" height="8" vspace="3"></td>
																					</tr>
																					<tr>
																						<td align="right"><input type="text" name="username" value="" size="15" class="LoginBox"></td>
																						<td width="10"><img src="/images/spacer.gif" width="10" height="8"></td>
																						<td><input type="password" name="password" size="15" class="LoginBox"></td>
																					</tr>
																					<tr>
																						<td>&nbsp;</td>
																						<td width="10"><img src="/images/spacer.gif" width="10" height="8"></td>
																						<td valign="bottom"><a href="/registration/start.php"><img src="/images/login/button_register.gif" width="62" height="22" hspace="20" vspace="3" border="0"></a></td>
																					</tr>
																				</table>
																			</td>
																			<td width="28" valign="top">
																				<table width="28" border="0" cellspacing="0" cellpadding="0">
																					<tr>
																						<td><img src="/images/spacer.gif" width="1" height="17"></td>
																					</tr>
																					<tr>
																						<td><input type="image" src="/images/login/button_go.gif" alt="Login" width="28" height="28" border="0"></td>
																					</tr>
																				</table>
																			</td>
																		</tr>
																		<input type="hidden" name="login" value="process">
																																				</form>
																	</table>
																						</td>
															</tr>
														</table>
													</td>
												</tr>
												<tr>
													<td width="411" height="376" align="right" valign="bottom" bgcolor="#BDCDC6">
														<table width="100%" border="0" cellspacing="0" cellpadding="0">
															<tr>
																<td><img src="/images/spacer.gif" width="1" height="375"></td>
															</tr>
															<tr>
																<td><img src="/images/inner_corners.gif" width="583" height="10"></td>
															</tr>
														</table>
													</td>
													<td width="55" valign="top"><img src="/images/rt_side.gif" width="55" height="385" border="0"></td>
												</tr>
												<tr>
													<td bgcolor="#BDCDC6"><img src="/images/bottom.gif" width="583" height="121"></td>
													<td valign="top"><img src="/images/rt_side_lower.gif" width="55" height="121" border="0"></td>
												</tr>
											</table>
										</td>
									</tr>
								</table>
							</td>
						</tr>
					</table>
					
					<div id="content" style="position:absolute; z-index:1; left: 285px; top: 91px; width: 577px; height: 315px; visibility: hidden;">
									<table width="577" border="0" cellspacing="0" cellpadding="0">
					<tr>
						<td><img src="/images/content_top.gif" width="577" height="11"></td>
					</tr>
					<tr>
						<td align="center" bgcolor="#63769C">
							<table width="575" border="0" cellspacing="0" cellpadding="0">
								<tr>
									<td bgcolor="#EDF3F0" align="center">
														<table width="100%" border="0" cellspacing="0" cellpadding="0">
											<tr>
												<td width="20"><img src="/images/spacer.gif" width="20" height="10"></td>
												<td class="PageTitle">Building & Prop Downloads</td>
												<td width="20"><img src="/images/spacer.gif" width="20" height="10"></td>
											</tr>
										</table>
															<!-- Start main content table -->
										<table width="100%" border="0" cellspacing="0" cellpadding="0" height="323">
											<tr valign="top">
												<td>
													<table width="557" border="0" align="center" cellpadding="0" cellspacing="0">
														<tr>
															<td valign="top"><img src="/images/about/big_inner_top.gif" width="557" height="11" border="0"></td> 
														</tr>
														<tr>
															<td>
																<!-- Begin inner box -->
																<table width="557" border="0" cellpadding="0" cellspacing="0" background="/images/about/big_inner_background.gif">
																	<tr>
																		<td width="10" valign="top"><img src="/images/spacer.gif" width="10" height="10"></td>
																		<td width="537">
					
<!---begin inner box--->
						  <table border="0" cellpadding="0" cellspacing="0">
							<tr>									  
                              <td width="10"><img src="../../images/spacer.gif" width="10" height="10"></td>									  
                              <td colspan="3">Landmark and prop plug-ins are available for owners of SimCity 4 and add to the experience of building your own SimCity.<br><br>
							  <strong>Landmark Instructions:</strong> These are self-extracting files -- install the Landmark Packs by downloading the file and double-clicking the icon. The next time you start SimCity 4, the Landmarks will be available in your game.<br><br>
							  <strong>Prop Instructions:</strong> Props should be downloaded to your SimCity 4 plug-in folder - <strong>C:\My Documents\SimCity 4\Plugins</strong>. Once in there, the prop can be accessed with the lot editor in the props menu, and added as elements to your lot creations.<br><br></td>								 
                              <td width="12"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
									  
                              <td width="117"><img src="../../images/spacer.gif" width="10" height="10"></td>
									  
                              <td width="10"><img src="../../images/spacer.gif" width="10" height="10"></td>
									  
                              <td width="878"><img src="../../images/spacer.gif" width="10" height="10"></td>
									  
                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/luckys_hangten.jpg" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Lucky's Hang Ten</span><br>								
									<a href="/downloads/getfile_pri.php?filename=Plugin_036_LuckysHangTen.exe" class="link">Download Lucky's Hang Ten - 2MB</a><br>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/shortyBurger.jpg" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Shorty Burger</span><br>								
									<a href="/downloads/getfile_pri.php?filename=Plugin_035_ShortyBurger.exe" class="link">Download Shorty Burger - 2.5MB</a><br>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/sobchak_lanes.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Sobchak Lanes</span><br>								
									<a href="/downloads/getfile_pri.php?filename=Plugin_034_SobchakLanes.exe" class="link">Download Sobchak Lanes - 2.8MB</a><br>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/castle_ramparts.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Castle Ramparts</span><br>								
									<a href="/downloads/getfile_pri.php?filename=castleramparts.exe" class="link">Download Castle Ramparts Prop Collection - 4.7MB</a><br>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/templegrutz2.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Temple of Grutz</span><br>								
									<a href="/downloads/getfile_pri.php?filename=templegrutz.exe" class="link">Download Temple of Grutz - 628KB</a><br>
									<font size="-2">This Landmark was built using the Building Architect Tool, and requires SimCity 4 Deluxe Edition (or SimCity 4 and the Rush Hour Expansion Pack)</font>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/grutzehaus2.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Grutzehaus</span><br>									
									<a href="/downloads/getfile_pri.php?filename=grutzehaus.exe" class="link">Download Grutzehaus - 522KB</a><br>
									<font size="-2">This Landmark was built using the Building Architect Tool, and requires SimCity 4 Deluxe Edition (or SimCity 4 and the Rush Hour Expansion Pack)</font>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/ianshos2.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Ian's House of Stone</span><br>									
									<a href="/downloads/getfile_pri.php?filename=ianshos.exe" class="link">Download Ian's House of Stone - 959KB</a><br>
									<font size="-2">This Landmark was built using the Building Architect Tool, and requires SimCity 4 Deluxe Edition (or SimCity 4 and the Rush Hour Expansion Pack)</font>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/grutzeindustries2.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Grutze Industries</span><br>									
									<a href="/downloads/getfile_pri.php?filename=grutzeindustries.exe" class="link">Download Grutze Industries - 1078KB</a><br>
									<font size="-2">This Landmark was built using the Building Architect Tool, and requires SimCity 4 Deluxe Edition (or SimCity 4 and the Rush Hour Expansion Pack)</font>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/stonehenge.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Stonehenge</span><br>
								  Wiltshire, England<br>									
									<a href="/downloads/getfile_pri.php?filename=Stonehenge.exe" class="link">Download Stonehenge - 485KB</a>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/adler.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Adler Planetarium</span><br>
								  Chicago, Illinois<br>									
									<a href="/downloads/getfile_pri.php?filename=AdlerPlanetarium.exe" class="link">Download Adler Planetarium - 2.2MB</a>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							
							
							
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/rockefeller.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Rockefeller Center</span><br>
								  New York, New York<br>									
									<a href="/downloads/getfile_pri.php?filename=Rockefeller.exe" class="link">Download Rockefeller Center - 6.5MB</a>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/sfcityhall.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">San Francisco City Hall</span><br>
								  San Francisco, California<br>									
									<a href="/downloads/getfile_pri.php?filename=SanFranCityHall.exe" class="link">Download SF City Hall - 5.7MB</a>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/kunjungjon.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Kunjungjon</span><br>
								  Seoul, South Korea<br>									
									<a href="/downloads/getfile_pri.php?filename=Kunjungjon.exe" class="link">Download Kunjungjon - 692Kb</a>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/taipeiartmuseum.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Taipei Fine Arts Museum</span><br>
								  Taipei, Taiwan<br>									
									<a href="/downloads/getfile_pri.php?filename=TaipeiArtMuseum.exe" class="link">Download The Taipei Fine Arts Museum - 2.47MB</a>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/mayflower.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">The Mayflower</span><br>
								  Plymouth Rock, Massachussetts<br>									
									<a href="/downloads/getfile_pri.php?filename=MayflowerPort.exe" class="link">Download The Mayflower - 1.54MB</a>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/schlossschoenbrun.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Schloss Schönbrunn</span><br>
								  Vienna, Austria<br>									
									<a href="/downloads/getfile_pri.php?filename=SchlossSchoenbrun.exe" class="link">Download Schloss Schönbrunn - 2.25MB</a>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/canadianflag.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Canadian Flag Prop</span><br>									
									<a href="/downloads/getfile_pri.php?filename=Canada_Flag.dat" class="link">Download The Flag - 161Kb</a>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/dayopeace.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">International Day of Peace Prop</span><br>									
									<a href="/downloads/getfile_pri.php?filename=dayopeace.dat" class="link">Download The Flag Pack - 3.2MB</a>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/americanflag.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">American Flag Prop</span><br>									
									<a href="/downloads/getfile_pri.php?filename=AmericanFlag.dat" class="link">Download The Flag - 221Kb</a>
									</td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/63building.gif" width="155" height="179"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Yuksam (or 63) Building</span><br>									
									Seoul, Korea<br>
									<a href="/downloads/getfile_pri.php?filename=63Building.exe" class="link">Download Yuksam (or 63) Building - 4.5MB</a>
									<br><span class="Legal">This landmark is not yet supported in Portuguese.</span></td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/seoulsoccerstadium.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Seoul Soccer Stadium</span><br>									
									Seoul, Korea<br>
									<a href="/downloads/getfile_pri.php?filename=seoulsoccerstadium.exe" class="link">Download Seoul Soccer Stadium - 7.8MB</a>
									<br><span class="Legal">This landmark is not yet supported in Portuguese.</span></td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/expiatorytemple.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">The Expiatory Temple of the Sagrada Familia</span><br>									
									Barcelona, Spain<br>
									<a href="/downloads/getfile_pri.php?filename=templeexpiatiori.exe" class="link">Download The Expiatory Temple - 2MB</a></td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/parthenon.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">The Parthenon</span><br>									
									Athens, Greece<br>
									<a href="/downloads/getfile_pri.php?filename=parthenon.exe" class="link">Download The Parthenon - 1.2MB</a></td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/brandenburggate.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">The Brandenburg Gate</span><br>									
									Berlin, Germany<br>
									<a href="/downloads/getfile_pri.php?filename=brandenburggate.exe" class="link">Download The Brandenburg Gate - 900Kb</a>
									<br><span class="Legal">This landmark is not yet supported in Traditional Chinese.</span></td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/capitolrecords.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Capitol Records Building</span><br>									
									California, U.S.A.<br>
									<a href="/downloads/getfile_pri.php?filename=capitolrecords.exe" class="link">Download Capitol Records Building - 1.5MB</a></td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/arctriomphe.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Arc de Triomphe</span><br>									
									Paris, France<br>
									<a href="/downloads/getfile_pri.php?filename=arctriomphe.exe" class="link">Download Arc de Triomphe - 600Kb</a></td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/transportation.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Transportation Download</span><br>									
									SimCity, Your Computer<br>
									<a href="/downloads/getfile_pri.php?filename=transportation.exe" class="link">Download Transportation Download - 1.41MB</a></td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/grand_central.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Grand Central</span><br>									
									New York, U.S.A.<br>
									<a href="/downloads/getfile_pri.php?filename=grand_central.exe" class="link">Download Grand Central - 3.78MB</a></td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/sungrye-mun.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Sungrye-mun</span><br>									
									Korea<br>
									<a href="/downloads/getfile_pri.php?filename=sungrye-mun.exe" class="link">Download Sungrye-mun - 1.05MB</a></td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/seoul_cityhall.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">Seoul City Hall</span><br>									
									Seoul, Korea<br>
									<a href="/downloads/getfile_pri.php?filename=seoul_cityhall.exe" class="link">Download Seoul City Hall - 2.33MB</a></td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>
							<!------start item------>
                            <tr>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>										  
	                              <td><img src="../../images/coolstuff/globe.gif" width="154" height="118"></td>										  
	                              <td>&nbsp;</td>						  
	                              <td align="left"><span class="FeatureTitle">The Globe Arena</span><br>									
									Stockholm, Sweden<br>
									<a href="/downloads/getfile_pri.php?filename=globe.exe" class="link">Download The Globe Arena - 4MB</a></td>									  
	                              <td><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>
							<tr>									  
                              <td colspan="5"><img src="../../images/spacer.gif" width="10" height="10"></td>
							</tr>	
							<!------end item------>																
						  </table>
							<span class="Legal">
							<p><em><strong>Terms & Conditions of Downloading Materials</strong></em><br>The materials provided on this web site are provided "as is" without warranties of any kind. Electronic Arts Inc., its subsidiaries, divisions, affiliates and licensors ("EA") disclaim all warranties, either express of implied, including but not limited to, warranties of merchantability and fitness for a particular purpose. To the extent allowed by applicable law, in no event will EA be liable for damages of any kind to your hardware, peripherals or software programs as a result of your download or use of our materials. 
You may download one copy of the materials onto a single computer for your personal, non-commercial, home use only, provided you keep intact all copyright, trademark and other proprietary notices. No materials from this web site may be copied, reproduced, modified, republished, uploaded, posted, transmitted, broadcast or distributed in any way without the express written consent of EA. Unauthorized use of the materials is a violation of EA's copyright and constitutes infringement of EA's proprietary rights. 
By using these materials, you agree to the above terms and conditions.</p> 
							</span>
																		</td>
																		<td width="10"><img src="/images/spacer.gif" width="10" height="10"></td>
																	</tr>
																</table>
																<!---end inner box--->
															</td>
														</tr>
														<tr>
															<td><img src="/images/about/big_inner_bottom.gif" width="557" height="11"></td>
														</tr>
													</table>
												</td>
											</tr>
										</table>
										<!-- End main content table -->
														</td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td><img src="/images/content_bottom.gif" width="577" height="11"></td>
					</tr>
				</table>
											<br>
							<br>
							<br>
							<br>
							<br>
							<br>
													<br>
						<table width="640" border="0" cellspacing="0" cellpadding="0">
							<tr>
								<td align="center"><a href="http://www.maxis.com" target="_new"><img src="/images/footers/maxislogo.gif" width="86" height="50" alt="Maxis" border="0"></a>
								<a href="http://www.thesims.com" target="_new"><img src="/images/footers/sims_megadeluxe.gif" border="0" alt="The Sims Deluxe Edition"></a>
								<a href="http://www.thesims2.com" target="_new"><img src="/images/footers/sims2logo.gif" border="0" alt="The Sims 2"></a>
								<a href="http://simcity3000unlimited.ea.com" target="_new"><img src="/images/footers/sc3logo.gif" width="120" height="50" border="0" alt="SimCity 3000 Unlimited"></a>
								<a href="http://www.thesimsonline.com" target="_new"><img src="/images/footers/tsologo.gif" width="67" height="50" border="0" alt="The Sims Online"></a>
								<a href="http://www.urbzsims.com" target="_new"><img src="/images/footers/urbz_logo.gif" border="0" alt="The Urbz"></a>
								<a href="http://www.ea.com" target="_new"><img src="/images/footers/eagames_logo.gif" width="50" height="50" border="0" alt="EA"></a></td>
							</tr>
							<tr>
								<td align="center"><a href="http://www.esrb.com" target="_new"><img src="/images/footers/esrbe.gif" width="48" height="68" hspace="35" vspace="10" border="0" alt="Everyone"></a><a href="http://www.ea.com/global/legal/privacy.jsp" target="_new"><img src="/images/footers/Priv.jpg" width="116" height="43" hspace="35" vspace="10" border="0" alt="Privacy Policy"></a></td>
							</tr>
							<tr>
								<td align="center" class="LegalFooter">
									<p>&copy; 2006 Electronic Arts Inc. All rights reserved.<br>
									<a href="http://www.ea.com/global/legal/legalnotice.jsp" target="_blank">Legal Notices</a> | <a href="http://www.ea.com/global/legal/tos.jsp" target="_blank">Terms of Service</a> | <a href="http://www.ea.com/global/legal/privacy.jsp" target="_blank">Privacy Policy</a></p>
								</td>
							</tr>
						</table>
						<br>
						<br>
											</div>
					
					<div id="menuButton1" class="MenuPart">
						<img src="/images/nav/home_button_off.gif" width="65" height="39" border="0">
					</div>
					
					<div id="menuButton2" class="MenuPart">
						<img src="/images/nav/about_button_off.gif" width="65" height="39" border="0">
					</div>
					
					<div id="menuButton3" class="MenuPart">
						<img src="/images/nav/tipstricks_button_off.gif" width="65" height="39" border="0">
					</div>
					
					<div id="menuButton4" class="MenuPart">
						<img src="/images/nav/community_button_off.gif" width="65" height="39" border="0">
					</div>
					
					<div id="menuButton5" class="MenuPart">
						<img src="/images/nav/coolstuff_button_on.gif" width="65" height="39" border="0">
					</div>
					
					<div id="menuButton6" class="MenuPart">
						<img src="/images/nav/play_button_off.gif" width="65" height="39" border="0">
					</div>
					
					<div id="menuButton7" class="MenuPart">
						<img src="/images/nav/exchange_button_off.gif" width="65" height="39" border="0">
					</div>
					
					<div id="menuButton8" class="MenuPart">
						<img src="/images/nav/help_button_off.gif" width="65" height="39" border="0">
					</div>
					
					<div class="MenuPart" id="menu2">
						<table border="0" cellspacing="0" cellpadding="0">
							<tr>
							<td valign="top"><img src="/images/nav2/loop_about.gif" id="menu2_loop" width="140" height="50" vspace="10" border="0"></td>
							<td>
							  <table border="0" cellspacing="0" cellpadding="0" height="10">
								<tr>
								  <td height="10" align="left"><img src="/images/nav2/secondary_top.gif" width="100" height="13" border="0"></td>
								</tr>
								<tr>
								  <td colspan="3">
								    <table border="0" cellspacing="0" cellpadding="5" background="/images/nav2/secondary_bg.gif" width="100">

					              <TR>
					                <TD class=SecondaryMenu id=menuButton2_1 align="center">What is <br>SimCity 4?</TD></TR>
					              <TR>
								  	<TD class=SecondaryMenu id=menuButton2_3 align="center">What is <br>Rush Hour?</TD></TR>
					              <TR>
					                <TD class=SecondaryMenu id=menuButton2_2><a href="/about/simcityweb/simcityweb.php" class="menulink1">What is SimCity.com?</a></TD>
								  </TR>
								  <TR>
					                <TD class=SecondaryMenu id=menuButton2_2><a href="http://www.eamobile.com/Web/Catalog/US/en/game/mobile/ProductDetailOverviewView/genre-1099517234372/product-25102" class="menulink1" target="_new">What is SimCity Mobile?</a></TD>
								  </TR>
									</table>
								  </td>
								</tr>
								<tr>
								  <td align="left"><img src="/images/nav2/secondary_bottom.gif" width="100" height="13" border="0"></td>
								</tr>
							  </table>
							</td>
						  </tr>
						</table>
					</div>
					
					<div id="menu2_1" class="MenuPart">
						    <table border="0" cellspacing="0" cellpadding="0">
							  <tr>
								<td rowspan="8" valign="top"><img src="/images/nav2/cross_bar.gif" width="15" height="22" border="0" vspace="20" id="menu2_1_connector"></td>
								<td>
								  <table border="0" cellspacing="0" cellpadding="0">
									<tr>
									  <td height="10" align="left"><img src="/images/nav2/tertiary_top.gif" width="131" height="12" border="0"></td>
									</tr>
									<tr>
									  <td>
									    <table border="0" cellspacing="0" cellpadding="5" background="/images/nav2/tertiary_bg.gif" width="131">
										  <tr>
											<td class="TertiaryMenu"><a href="/about/simcity4/overview.php" class="menulink2">Overview</a></td>
										  </tr>
										  <tr>
											<td class="TertiaryMenu"><a href="/about/simcity4/media_buzz.php" class="menulink2">Media Buzz</a></td>
										  </tr>
										  <tr>
											<td class="TertiaryMenu"><a href="/about/inside_scoop/index.php" class="menulink2">Inside Scoop</a></td>
										  </tr>
										  <tr>
										    <td class="TertiaryMenu"><a href="/about/simcity4/screenshots.php" class="menulink2">Screenshots</a></td>
										  </tr>
										  <tr>
										    <td class="TertiaryMenu"><a href="/about/simcity4/videos_01.php" class="menulink2">Videos</a></td>
										  </tr>
										  <tr>
										  	<td class="TertiaryMenu"><a href="/about/simcity4/flash.php" class="menulink2">Animated Tour</a></td>
										  </tr>
										  <tr>
										    <td class="TertiaryMenu"><a href="/about/simcity4/tour_html_smarts_01.php" class="menulink2">Picture Tour</a></td>
										  </tr>
									    </table>
									  </td>
								    </tr>
									<tr>
								  	  <td><img src="/images/nav2/tertiary_bottom.gif" width="131" height="12" border="0"></td>
								    </tr>
							      </table>
								</td>
							  </tr>
							</table>
					</div>
					
					<div id="menu2_3" class="MenuPart">
						    <table border="0" cellspacing="0" cellpadding="0">
							  <tr>
								<td rowspan="8" valign="top"><img src="/images/nav2/cross_bar.gif" width="15" height="22" border="0" vspace="20" id="menu2_3_connector"></td>
								<td>
								  <table border="0" cellspacing="0" cellpadding="0">
									<tr>
									  <td height="10" align="left"><img src="/images/nav2/tertiary_top.gif" width="131" height="12" border="0"></td>
									</tr>
									<tr>
									  <td>
									    <table border="0" cellspacing="0" cellpadding="5" background="/images/nav2/tertiary_bg.gif" width="131">
										  <tr>
											<td class="TertiaryMenu"><a href="/about/rushhour/overview.php" class="menulink2">Overview</a></td>
										  </tr>
										 	<tr>
											<td class="TertiaryMenu"><a href="/about/inside_scoop/index_rushhour.php" class="menulink2">Inside Scoop</a></td>
										  </tr> 
										  <tr>
										    <td class="TertiaryMenu"><a href="/about/rushhour/screenshots_ep1.php" class="menulink2">Screenshots</a></td>
										  </tr>
										  <tr>
										    <td class="TertiaryMenu"><a href="/about/rushhour/videos_05.php" class="menulink2">Videos</a></td>
										  </tr>
										  <tr>
										    <td class="TertiaryMenu"><a href="/about/rushhour/media_buzz.php" class="menulink2">Media Buzz</a></td>
										  </tr>
									    </table>
									  </td>
								    </tr>
									<tr>
								  	  <td><img src="/images/nav2/tertiary_bottom.gif" width="131" height="12" border="0"></td>
								    </tr>
							      </table>
								</td>
							  </tr>
							</table>
					</div>
					
					<div id="menu4" class="MenuPart">
					<table border="0" cellspacing="0" cellpadding="0">
						<tr>
							<td valign="top"><img src="/images/nav2/loop_community.gif" name="menu4_loop" id="menu4_loop" width="140" height="50" vspace="57" border="0"></td>
							<td>
							  <table border="0" cellspacing="0" cellpadding="0" height="10">
								<tr>
								  <td height="10" align="left"><img src="/images/nav2/secondary_top.gif" width="100" height="13" border="0"></td>
								</tr>
								<tr>
								  <td colspan="3">
								    <table border="0" cellspacing="0" cellpadding="5" background="/images/nav2/secondary_bg.gif" width="100">
						              <TR>
						                <TD class=SecondaryMenu id=menuButton4_1 align="center">Fansites</TD></TR>
						              <TR>
						                <TD class=SecondaryMenu id=menuButton4_2><a href="/bbs/" class="menulink1">BBS</a></TD></TR>
						              <TR>
						                <TD class=SecondaryMenu id=menuButton4_3 align="center">Events</TD></TR>
									  <TR>
						                <TD class=SecondaryMenu id=menuButton4_4><a href="/community/international.php" class="menulink1">International Sites</a></TD></TR>
									</table>
								  </td>
								</tr>
								<tr>
								  <td align="left"><img src="/images/nav2/secondary_bottom.gif" width="100" height="13" border="0"></td>
								</tr>
							  </table>
							</td>
						  </tr>
						</table>
					</div>
					
					<div id="menu4_1" class="MenuPart">
				        <table border="0" cellspacing="0" cellpadding="0">
						  <tr>
							<td rowspan="8" valign="top"><img src="/images/nav2/cross_bar.gif" width="15" height="22" border="0" vspace="20" id="menu4_1_connector"></td>
							<td>
							  <table border="0" cellspacing="0" cellpadding="0">
								<tr>
								  <td height="10" align="left"><img src="/images/nav2/tertiary_top.gif" width="131" height="12" border="0"></td>
								</tr>
								<tr>
								  <td>
								    <table border="0" cellspacing="0" cellpadding="5" background="/images/nav2/tertiary_bg.gif" width="131">
									  <tr>
										<td class="TertiaryMenu"><a href="/community/fansites/fansites.php" class="menulink2">Fansite Directory</a></td>
									  </tr>
									  <tr>
										<td class="TertiaryMenu"><a href="/community/fansites/fansites_kit.php" class="menulink2">Fansite Kit</a></td>
									  </tr>
								    </table>
								  </td>
							    </tr>
								<tr>
							  	  <td><img src="/images/nav2/tertiary_bottom.gif" width="131" height="12" border="0"></td>
							    </tr>
						      </table>
							</td>
						  </tr>
						</table>
					</div>
					
					<div id="menu4_3" class="MenuPart">
						<table border="0" cellspacing="0" cellpadding="0">
						  <tr>
							<td rowspan="8" valign="top"><img src="/images/nav2/cross_bar.gif" width="15" height="22" border="0" vspace="20" id="menu4_3_connector"></td>
							<td>
							  <table border="0" cellspacing="0" cellpadding="0">
								<tr>
								  <td height="10" align="left"><img src="/images/nav2/tertiary_top.gif" width="131" height="12" border="0"></td>
								</tr>
								<tr>
								  <td>
								    <table border="0" cellspacing="0" cellpadding="5" background="/images/nav2/tertiary_bg.gif" width="131">
								 <!-- <tr>
										<td class="TertiaryMenu"><a href="/community/fansites/fansites.php" class="menulink2">Current Chat Events</a></td>
									  </tr>-->
									  <tr>
										<td class="TertiaryMenu"><a href="/community/events/chat_archive.php" class="menulink2">Chat Archive</a></td>
									  </tr>
								  <!--<tr>
										<td class="TertiaryMenu"><a href="/community/fansites/fansites_kit.php" class="menulink2">Current Contests</a></td>
									  </tr>	-->	
									  <tr>
										<td class="TertiaryMenu"><a href="/community/events/contestarchive.php" class="menulink2">Contest Archive</a></td>
									  </tr>
								    </table>
								  </td>
							    </tr>
								<tr>
							  	  <td><img src="/images/nav2/tertiary_bottom.gif" width="131" height="12" border="0"></td>
							    </tr>
						      </table>
							</td>
						  </tr>
						</table>
					</div>
					
					<div id="menu5" class="MenuPart">
						<table border="0" cellspacing="0" cellpadding="0">
						  <tr>
							<td valign="top"><img src="/images/nav2/loop_coolstuff.gif" name="menu5_loop" id="menu5_loop" width="140" height="50" vspace="58" border="0"></td>
							<td>
							  <table border="0" cellspacing="0" cellpadding="0" height="10">
								<tr>
								  <td height="10" align="left"><img src="/images/nav2/secondary_top.gif" width="100" height="13" border="0"></td>
								</tr>
								<tr>
								  <td colspan="3">
								    <table border="0" cellspacing="0" cellpadding="5" background="/images/nav2/secondary_bg.gif" width="100">
						              <TR>
						                <TD class=SecondaryMenu id=menuButton5_1 align="center">Tools</TD>
									  </TR>
						              <TR>
						                <TD class=SecondaryMenu id=menuButton5_2 align="center">Downloads</TD>
									  </TR>
									</table>
								  </td>
								</tr>
								<tr>
								  <td align="left"><img src="/images/nav2/secondary_bottom.gif" width="100" height="13" border="0"></td>
								</tr>
							  </table>
							</td>
						  </tr>
						</table>
					</div>
					
					<div id="menu5_1" class="MenuPart">
						<table border="0" cellspacing="0" cellpadding="0">
						  <tr>
							<td rowspan="8" valign="top"><img src="/images/nav2/cross_bar.gif" width="15" height="22" border="0" vspace="20" id="menu5_1_connector"></td>
							<td>
							  <table border="0" cellspacing="0" cellpadding="0">
								<tr>
								  <td height="10" align="left"><img src="/images/nav2/tertiary_top.gif" width="131" height="12" border="0"></td>
								</tr>
								<tr>
								  <td>
								    <table border="0" cellspacing="0" cellpadding="5" background="/images/nav2/tertiary_bg.gif" width="131">
									 <tr>
										<td class="TertiaryMenu"><a href="/coolstuff/bat/index.php" class="menulink2">Building Architect Tool (B.A.T.)</a></td>
									  </tr>
									  <tr>
										<td class="TertiaryMenu"><a href="/coolstuff/terrain/terrain_01.php" class="menulink2">Terrain Generator</a></td>
									  </tr>
								      <tr>
										<td class="TertiaryMenu"><a href="/coolstuff/loteditor/loteditortool_01.php" class="menulink2">Lot Editor</a></td>
									  </tr>	
									 </table>
								  </td>
							    </tr>
								<tr>
							  	  <td><img src="/images/nav2/tertiary_bottom.gif" width="131" height="12" border="0"></td>
							    </tr>
						      </table>
							</td>
						  </tr>
						</table>
					</div>
					
					<div id="menu5_2" class="MenuPart">
						<table border="0" cellspacing="0" cellpadding="0">
						  <tr>
							<td rowspan="8" valign="top"><img src="/images/nav2/cross_bar.gif" width="15" height="22" border="0" vspace="20" id="menu5_2_connector"></td>
							<td>
							  <table border="0" cellspacing="0" cellpadding="0">
								<tr>
								  <td height="10" align="left"><img src="/images/nav2/tertiary_top.gif" width="131" height="12" border="0"></td>
								</tr>
								<tr>
								  <td>
								    <table border="0" cellspacing="0" cellpadding="5" background="/images/nav2/tertiary_bg.gif" width="131">
								 	  <tr>
										<td class="TertiaryMenu"><a href="/coolstuff/landmarks/index.php" class="menulink2">Landmarks & Props</a></td>
									  </tr>
									  <tr>
										<td class="TertiaryMenu"><a href="/coolstuff/citiesregions/index.php" class="menulink2">Cities and Regions</a></td>
									  </tr>		
									  <tr>
										<td class="TertiaryMenu"><a href="/coolstuff/wallpaper/wallpapers.php" class="menulink2">Wallpapers</a></td>
									  </tr> 
									  <tr>
										<td class="TertiaryMenu"><a href="/coolstuff/screensavers/screensavers.php" class="menulink2">ScreenSavers</a></td>
									  </tr>
									  <tr>
										<td class="TertiaryMenu"><a href="/coolstuff/manuals/index.php" class="menulink2">Manuals</a></td>
									  </tr>
									  <tr>
										<td class="TertiaryMenu"><a href="/coolstuff/music_index.php" class="menulink2">Music</a></td>
									  </tr>
								    </table>
								  </td>
							    </tr>
								<tr>
							  	  <td><img src="/images/nav2/tertiary_bottom.gif" width="131" height="12" border="0"></td>
							    </tr>
						      </table>
							</td>
						  </tr>
						</table>
					</div>
				
					<div id="menu6" class="MenuPart">
					<table border="0" cellspacing="0" cellpadding="0">
						<tr>
							<td valign="top"><img src="/images/nav2/loop_play.gif" name="menu6_loop" id="menu6_loop" width="140" height="50" vspace="9" border="0"></td>
							<td>
							  <table border="0" cellspacing="0" cellpadding="0" height="10">
								<tr>
								  <td height="10" align="left"><img src="/images/nav2/secondary_top.gif" width="100" height="13" border="0"></td>
								</tr>
								<tr>
								  <td colspan="3">
								    <table border="0" cellspacing="0" cellpadding="5" background="/images/nav2/secondary_bg.gif" width="100">
						              <TR>
						                <TD class=SecondaryMenu id=menuButton6_1 align="center"><a href="/play/waterskichallenge.php" class="menulink1">Waterski Challenge</a></TD>
									  </TR>
						              <TR>
						                <TD class=SecondaryMenu id=menuButton6_2 align="center"><a href="/scape/index.php" class="menulink1">SimCityscape</a></TD>
									  </TR>
						              <TR>
						                <TD class=SecondaryMenu id=menuButton6_1 align="center"><a href="/play/simcity_classic.php" class="menulink1">SimCity Classic</a></TD>
									  </TR>
									</table>
								  </td>
								</tr>
								<tr>
								  <td align="left"><img src="/images/nav2/secondary_bottom.gif" width="100" height="13" border="0"></td>
								</tr>
							  </table>
							</td>
						  </tr>
						</table>
					</div>
					
					<div id="menu8" class="MenuPart">
					<table border="0" cellspacing="0" cellpadding="0">
						  <tr>
							<td valign="top"><img src="/images/nav2/loop_help.gif" name="menu8_loop" id="menu8_loop" width="140" height="50" vspace="8" border="0"></td>
							<td>
							  <table border="0" cellspacing="0" cellpadding="0" height="10">
								<tr>
								  <td height="10" align="left"><img src="/images/nav2/secondary_top.gif" width="100" height="13" border="0"></td>
								</tr>
								<tr>
								  <td colspan="3">
								    <table border="0" cellspacing="0" cellpadding="5" background="/images/nav2/secondary_bg.gif" width="100">
						              <tr>
						                <td class=SecondaryMenu id=menuButton6_2 align="center"><a href="/update/index.php" class="menulink1">Update</a></TD>
									  </tr>
						              <tr>
						                <td class=SecondaryMenu id=menuButton6_1 align="center"><a href="/help/sitemap.php" class="menulink1">Sitemap</a></TD>
									  </tr>
									  <tr>
						                <td class=SecondaryMenu id=menuButton6_1 align="center"><a href="/help/help.php" class="menulink1">Help</a></TD>
									  </tr>
									  <!-- <tr>
						                <td class=SecondaryMenu id=menuButton6_1 align="center"><a href="/help/knowledgebase.php" class="menulink1">Knowledge Base</a></TD>
									  </tr> -->
									</table>
								  </td>
								</tr>
								<tr>
								  <td align="left"><img src="/images/nav2/secondary_bottom.gif" width="100" height="13" border="0"></td>
								</tr>
							  </table>
							</td>
						  </tr>
						</table>
					</div>
					
					<div id="menuButton1_hi" class="MenuPart">
					<img src="/images/nav2/loop_home_end.gif" width="140" height="50" border="0">
					</div>
					
					<div id="menuButton3_hi" class="MenuPart">
					<img src="/images/nav2/loop_tipstricks_end.gif" width="140" height="50" border="0">
					</div>
					
					<div id="menuButton7_hi" class="MenuPart">
					<img src="/images/nav2/loop_exchange_end.gif" width="140" height="50" border="0">
					</div>
					
					
					<div id="tickerMsg1" class="TickerPanel">
					<!---<b>Explore a Maxis created Region in <a href="/coolstuff/citiesregions/index.php" class="Link">City and Region Downloads</a></b>
					</div>
					<!---<b>Missed our last chat event? Read transcripts in the <a href="../community/events/chat_archive.php" class="Link">Chat Archive</a></b>
					</div>--->
					<b>Make your city noteworthy with <a href="/coolstuff/landmarks/index.php" class="Link">Landmarks & Props</a>!</b>
					</div>
					
					<div id="tickerMsg2" class="TickerPanel">
					<b>Improve your games performance with the<a href="../patch/index.php" class="Link"><font color="#FF0000"> SimCity™ 4 Update!</font></a></b>
					</div>
					
					<!--div id="tickerMsg3" class="TickerPanel">
					<b>See what the SimCity™ Community is doing in <a href="../community/fansites/fansites.php" class="Link">Fansites</a></b>
					</div -->
					<div id="tickerMsg3" class="TickerPanel">
					<b>Grab new cities in <a href="../scape/" class="Link" target="_blank">SimCityscape™!</font></a></b>
					</div>
					
					<div id="tickerMsg4" class="TickerPanel">
					<b>Having Problems With Your City? <a href="../help/faq.php" class="Link">Try the SimCity 4 FAQ</a></b>
					</div>
							</body>
		</html>
		