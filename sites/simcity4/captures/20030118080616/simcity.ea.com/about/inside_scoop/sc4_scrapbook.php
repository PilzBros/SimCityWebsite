		<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
		
		<html>
		<head>
			<title>Inside Scoop - SimCity.com</title>
							<link href="/stylesheets/main.css" rel="stylesheet" type="text/css">
											<script language="JavaScript" type="text/JavaScript" src="/code/third_party/dhtmllib.js"></script>
				<script language="JavaScript" type="text/JavaScript" src="/code/third_party/scroller.js"></script>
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
										<td id="menuBar2_frame"><img src="/images/nav/about_background_on.gif" width="134" height="50" border="0"></td>
									</tr>
									<tr>
										<td id="menuBar3_frame"><img src="/images/nav/tipstricks_background_off.gif" width="134" height="50"></td>
									</tr>
									<tr>
										<td id="menuBar4_frame"><img src="/images/nav/community_background_off.gif" width="134" height="50"></td>
									</tr>
									<tr>
										<td id="menuBar5_frame"><img src="/images/nav/coolstuff_background_off.gif" width="134" height="50"></td>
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
																		<form action="/about/inside_scoop/sc4_scrapbook.php?" method="post">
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
												<td class="PageTitle">Inside Scoop</td>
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
					
	<span class="article">SimCity 4 Scrapbook</span><br>
	<span class="pipe"><i>-- by Billy Hsu, Director of Development</i><br><br></span>
	
	<span class="normal">
	<p><b>Doh! Tomorrow is the deadline.</b></p>
	<p>I need to write an article about the new technology in SimCity 4 and what it's like being a member of the engineering staff.  Where should I start?  There are a ton of new technologies we've built and a ton more activities going on everyday in this exciting team.  Maybe that's why I've been procrastinating.  I don't know where to start.  Maybe I should cheat.  I will list the comments I heard in the past few days.</p>
	<p><b>"This is exactly like what happened when I dropped my kids off at school."</b></p>
	<p>This is a designer admiring his own work.  SimCity 4 has a scripting system that extracts the essential controls into a few high level commands.  This empowers the designers.  They can script when they want certain animated objects to appear in a particular location.  This designer scripted the students and cars to show up at 8 o'clock in the morning near an elementary school.  Just like the real world, there is a local traffic jam as a consequence of a lot traffic converging on the school at the same time.</p>
	<p><b>"How do the giraffes move?"</b></p>
	<p>This is an art director explaining how he directs the giraffes to roam about.   Like the script for animated objects, our special effect system is also scriptable.  The actual behaviors are thus transferred to art directors.  They can dream up an effect, make the art, and script the desired behavior and sound effect trigger without programmer help.  So, the art director is actually the one who decides how the giraffe moves.  He did it, in this case, by tying the giraffe's movement to the wind direction.  The giraffe runs from the wind direction.  Since our wind is usually coming from water, the giraffes start to avoid water.  The net result is realistic roaming giraffes.  The art director is making birds, and many other animals.  I can't wait to see more.</p>
	<p><b>"Ah, she went to work, she went to work!"</b></p>
	<p>This is a programmer showing me how Sims find jobs and go to work.   SimCity 4 can import The Sims characters and move them into the city.  We call these characters MySims.  They will then find jobs, go to work, and report neighborhood information automatically.  The player can follow their Sims to work.  The programmer and I were following the car a Sim was driving.  When the car reached its destination, both of us were laughing happily because we did not know exactly which factory or office building the Sim would pick.  The suspense was fun to watch even though we knew how it was coded.</p>
	<p><b>"You mean we will have tutorial in the game tomorrow?"</b></p>
	<p>This is an email from a producer.  He's impressed because this was done by a new programmer who had joined only three weeks ago.  Maxis' reputation gives us a great deal of advantage when it comes to recruiting talented people.  We often only pick the absolute best.  The selection process is rather grueling but the result is the e-mail like I wrote above.  Even our own people are impressed with the quality of the new recruit.  The tutorial system is brand new.  It guides the player through the basic game concepts such as zoning and RCI.  We hope to make SimCity 4 not only accessible to players in all levels, but also fun.</p>
	<p><b>"How do we represent the performance of a jail?"</b></p>
	<p>This is a question posed at a design meeting.  The idea is that we will display the performance of schools, hospitals, fire stations, and police stations with icons.  For example, instead of pure digits, the number of apples represents the performance of a school.  The result is clearer and the visuals are stylish.   How about jails?  "What do you use to display the performance of a jail?"  "Number of electric chairs?" Everyone laughed but voted him down.  This is one of the joys in developing a game.  Oftentimes, you're having unexpected fun simply because of the topic and people around you.</p>
	<p><b>"Blue boxes are no longer blue."</b></p>
	<p>Players of SimCity 3000 remember that when the game zooms, the display will be drawn from the center of the screen outward.   If the game can't zoom to a building in time, a blue box outline is placed.  We redid this feature.  Besides a brand new graphic engineer to speed up the display, buildings will always look close to their best quality.  Most of the buildings will be exactly right.  Those users with slower machines will find that buildings will be drawn with shapes and colors approximating the final result first.  When the computer has enough time, it will come back and redraw the buildings using the most accurate model and texture.  This is like downloading a picture from the Internet.  The picture will first appear with rough outline and then it gets clearer.  The net result is that the player will not see visually jarring blue boxes.</p>
	<p><b>"Just drop it in."</b></p>
	<p>This is a programmer explaining how the new UI would dynamically scale to accommodate new buttons.  The kicker of this feature is that SimCity 4 can dynamically unlock reward and landmark buildings based on how well the player does. The system will display the available buildings, and those that are not yet available will be displayed in grayed out images.  As the player unlocks these building, hidden buildings can show up as a surprise bonus.  Future SimCity expansion packs can add to the list of content.  The user interface will automatically adjust to fit.  No additional engineering is needed.  Woohoo!</p>
	<p><b>"Billy where is your paper?"</b></p>
	<p>Uh-oh.  Time to turn this in.   Talk to you next time.</p>
	
	<p><a href="index4.php">Home</a> 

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
						<img src="/images/nav/about_button_on.gif" width="65" height="39" border="0">
					</div>
					
					<div id="menuButton3" class="MenuPart">
						<img src="/images/nav/tipstricks_button_off.gif" width="65" height="39" border="0">
					</div>
					
					<div id="menuButton4" class="MenuPart">
						<img src="/images/nav/community_button_off.gif" width="65" height="39" border="0">
					</div>
					
					<div id="menuButton5" class="MenuPart">
						<img src="/images/nav/coolstuff_button_off.gif" width="65" height="39" border="0">
					</div>
					
					<div id="menuButton6" class="MenuPart">
						<img src="/images/nav/play_button_off.gif" width="65" height="39" border="0">
					</div>
					
					<div id="menuButton7" class="MenuPart">
						<img src="/images/nav/blank_button.gif" width="65" height="39" border="0"><!-- <img src="/images/nav/exchange_button_off.gif" width="65" height="39" border="0"> -->
					</div>
					
					<div id="menuButton8" class="MenuPart">
						<img src="/images/nav/help_button_off.gif" width="65" height="39" border="0">
					</div>
					
					<div id="menu2" class="MenuPart">
						<table border="0" cellspacing="0" cellpadding="0">
							<tr>
								<td rowspan="5" valign="top"><img src="/images/nav/menus/loop_about.gif" id="menu2_loop" width="140" height="50" vspace="10" border="0"></td>
								<td valign="top"><img src="/images/nav/menus/menu2-topper.gif" width="64" height="10" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton2_1"><img src="/images/nav/menus/about_simcity4.gif" width="74" height="50" border="0"></td>
							<tr>
								<td id="menuButton2_2"><img src="/images/nav/menus/about_simcitycom.gif" width="74" height="50" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton2_3"><img src="/images/nav/menus/about_insidescoop.gif" width="74" height="50" border="0"></td>
							</tr>
							<tr>
								<td><img src="/images/nav/menus/menu2-bottom.gif" width="64" height="12" border="0"></td>
							</tr>
						</table>
					</div>
					
					<div id="menu2_1" class="MenuPart">
						<table border="0" cellspacing="0" cellpadding="0">
							<tr>
								<td rowspan="8" valign="top"><img src="/images/nav/menus/about_simcity4_hilite.gif" name="menu2_1_loop" id="menu2_1_loop" width="74" height="50" vspace="25" border="0"></td>
								<td align="right"><img src="/images/nav/menus/menu3-topper.gif" width="120" height="14" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton2_1_1"><img src="/images/nav/menus/about_simcity4_overview.gif" width="120" height="25" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton2_1_2"><img src="/images/nav/menus/about_simcity4_mediabuzz.gif" width="120" height="25" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton2_1_3"><img src="/images/nav/menus/about_simcity4_screenshots.gif" width="120" height="25" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton2_1_4"><img src="/images/nav/menus/about_simcity4_videos.gif" width="120" height="25" border="0"></td>
							</tr>
							<tr>
							<td id="menuButton2_1_5"><img src="/images/nav/menus/about_simcity4_htmltour.gif" width="120" height="25" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton2_1_6"><img src="/images/nav/menus/about_simcity4_flashtour.gif" width="120" height="25" border="0"></td>
							</tr>
							<tr>
								<td align="right"><img src="/images/nav/menus/menu3-bottom.gif" width="120" height="14" border="0"></td>
							</tr>
						</table>
					</div>
					
					<!--
					<div id="menu2_2" class="MenuPart">
						<table border="0" cellspacing="0" cellpadding="0">
							<tr>
								<td rowspan="11" valign="top"><img src="/images/nav/menus/menuAbout-button2_hilite.gif" name="menu2_2_loop" id="menu2_2_loop" width="64" height="50" border="0" vspace="75"></td>
								<td align="right"><img src="/images/nav/menus/menu3-topper.gif" width="120" height="14" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton2_2_1"><img src="/images/nav/menus/menuAbout-2-button1.gif" width="130" height="25" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton2_2_2"><img src="/images/nav/menus/menuAbout-2-button2.gif" width="130" height="25" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton2_2_3"><img src="/images/nav/menus/menuAbout-2-button3.gif" width="130" height="25" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton2_2_4"><img src="/images/nav/menus/menuAbout-2-button4.gif" width="130" height="25" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton2_2_5"><img src="/images/nav/menus/menuAbout-2-button5.gif" width="130" height="25" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton2_2_6"><img src="/images/nav/menus/menuAbout-2-button6.gif" width="130" height="25" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton2_2_7"><img src="/images/nav/menus/menuAbout-2-button7.gif" width="130" height="25" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton2_2_8"><img src="/images/nav/menus/menuAbout-2-button8.gif" width="130" height="25" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton2_2_9"><img src="/images/nav/menus/menuAbout-2-button9.gif" width="130" height="25" border="0"></td>
							</tr>
							<tr>
								<td align="right"><img src="/images/nav/menus/menu3-bottom.gif" width="120" height="14" border="0"></td>
							</tr>
						</table>
					</div>
					-->
					
					<div id="menu4" class="MenuPart">
						<table border="0" cellspacing="0" cellpadding="0">
							<tr>
								<td rowspan="5" valign="top"><img src="/images/nav/menus/loop_community.gif" name="menu4_loop" id="menu4_loop" width="140" height="50" vspace="57" border="0"></td>
								<td valign="top"><img src="/images/nav/menus/menu2-topper.gif" width="64" height="10" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton4_1"><img src="/images/nav/menus/community_bbs.gif" width="74" height="50" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton4_2"><img src="/images/nav/menus/community_fansites.gif" width="74" height="50" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton4_3"><img src="/images/nav/menus/community_events.gif" alt="" width="74" height="50" border="0"></td>
							</tr>
							<tr>
								<td><img src="/images/nav/menus/menu2-bottom.gif" width="64" height="12" border="0"></td>
							</tr>
						</table>
					</div>
					
					<div id="menu4_2" class="MenuPart">
						<table border="0" cellspacing="0" cellpadding="0">
							<tr>
								<td rowspan="4" valign="top"><img src="/images/nav/menus/community_fansites_hilite.gif" name="menu4_2_loop" id="menu4_2_loop" width="74" height="50" vspace="2" border="0"></td>
								<td align="right"><img src="/images/nav/menus/menu3-topper.gif" width="120" height="14" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton4_2_1"><img src="/images/nav/menus/community_fansites_fandir.gif" width="120" height="25" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton4_2_2"><img src="/images/nav/menus/community_fansites_fankit.gif" width="120" height="25" border="0"></td>
							</tr>
							<tr>
								<td align="right"><img src="/images/nav/menus/menu3-bottom.gif" width="120" height="14" border="0"></td>
							</tr>
						</table>
					</div>
					
					<div id="menu4_3" class="MenuPart">
						<table border="0" cellspacing="0" cellpadding="0">
							<tr>
								<td rowspan="3" valign="top"><img src="/images/nav/menus/community_events_hilite.gif" name="menu4_3_loop" id="menu4_3_loop" width="74" height="50" vspace="2" border="0"></td>
								<td align="right"><img src="/images/nav/menus/menu3-topper.gif" width="120" height="14" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton4_3_1"><img src="/images/nav/menus/community_events_chat.gif" width="120" height="25" border="0"></td>
							</tr>
							<tr>
								<td align="right"><img src="/images/nav/menus/menu3-bottom.gif" width="120" height="14" border="0"></td>
							</tr>
						</table>
					</div>
					
					<div id="menu5" class="MenuPart">
						<table border="0" cellspacing="0" cellpadding="0">
							<tr>
								<td rowspan="4" valign="top"><img src="/images/nav/menus/loop_coolstuff.gif" name="menu5_loop" id="menu5_loop" width="140" height="50" vspace="30" border="0"></td>
								<td valign="top"><img src="/images/nav/menus/menu2-topper.gif" width="64" height="10" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton5_1"><img src="/images/nav/menus/coolstuff_dlwallpaper.gif" width="74" height="50" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton5_2"><img src="/images/nav/menus/help_patch.gif" width="74" height="50" border="0"></td>
							</tr>
	<!-- GRIFF: terrain generator -->
							<tr>
								<td><img src="/images/nav/menus/menu2-bottom.gif" width="64" height="12" border="0"></td>
							</tr>
						</table>
					</div>
					
					<div id="menu6" class="MenuPart">
						<table border="0" cellspacing="0" cellpadding="0">
							<tr>
								<td rowspan="3" valign="top"><img src="/images/nav/menus/loop_play.gif" name="menu6_loop" id="menu6_loop" width="140" height="50" vspace="9" border="0"></td>
								<td valign="top"><img src="/images/nav/menus/menu2-topper.gif" width="64" height="10" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton6_1"><img src="/images/nav/menus/play_classiclive.gif" width="74" height="50" border="0"></td>
							</tr>
							<tr>
								<td><img src="/images/nav/menus/menu2-bottom.gif" width="64" height="12" border="0"></td>
							</tr>
						</table>
					</div>
					
					<div id="menu8" class="MenuPart">
						<table border="0" cellspacing="0" cellpadding="0">
							<tr>
								<td rowspan="6" valign="bottom"><img src="/images/nav/menus/loop_help.gif" name="menu8_loop" id="menu8_loop" width="140" height="50" vspace="8" border="0"> </td>
								<td valign="top"><img src="/images/nav/menus/menu2-topper.gif" width="64" height="10" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton8_1"><img src="/images/nav/menus/help_patch.gif" width="74" height="50" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton8_2"><img src="/images/nav/menus/help_sitemap.gif" width="74" height="50" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton8_3"><img src="/images/nav/menus/help_help.gif" width="74" height="50" border="0"></td>
							</tr>
							<tr>
								<td id="menuButton8_4"><img src="/images/nav/menus/help_knowledgebase.gif" width="74" height="50" border="0"></td>
							</tr>
							<tr>
								<td><img src="/images/nav/menus/menu2-bottom.gif" width="64" height="12" border="0"></td>
							</tr>
						</table>
					</div>
					
					<div id="menuButton1_hi" class="MenuPart">
					<img src="/images/nav/menus/loop_home_end.gif" width="140" height="50" border="0">
					</div>
					
					<div id="menuButton2_1_1_hi" class="MenuPart">
					<img src="/images/nav/menus/about_simcity4_overview_hilite.gif" width="120" height="25" border="0">
					</div>
					
					<div id="menuButton2_1_2_hi" class="MenuPart">
					<img src="/images/nav/menus/about_simcity4_mediabuzz_hilite.gif" width="120" height="25" border="0">
					</div>
					
					<div id="menuButton2_1_3_hi" class="MenuPart">
					<img src="/images/nav/menus/about_simcity4_screenshots_hilite.gif" width="120" height="25" border="0">
					</div>
					
					<div id="menuButton2_1_4_hi" class="MenuPart">
					<img src="/images/nav/menus/about_simcity4_videos_hilite.gif" width="120" height="25" border="0">
					</div>
					
					<div id="menuButton2_1_5_hi" class="MenuPart">
					<img src="/images/nav/menus/about_simcity4_htmltour_hilite.gif" width="120" height="25" border="0">
					</div>
					
					<div id="menuButton2_1_6_hi" class="MenuPart">
					<img src="/images/nav/menus/about_simcity4_flashtour_hilite.gif" width="120" height="25" border="0">
					</div>
					
					<!--
					<div id="menuButton2_2_1_hi" class="MenuPart">
					<img src="/images/nav/menus/menuAbout-2-button1_hilite.gif" width="130" height="25" border="0">
					</div>
					
					<div id="menuButton2_2_2_hi" class="MenuPart">
					<img src="/images/nav/menus/menuAbout-2-button2_hilite.gif" width="130" height="25" border="0">
					</div>
					
					<div id="menuButton2_2_3_hi" class="MenuPart">
					<img src="/images/nav/menus/menuAbout-2-button3_hilite.gif" width="130" height="25" border="0">
					</div>
					
					<div id="menuButton2_2_4_hi" class="MenuPart">
					<img src="/images/nav/menus/menuAbout-2-button4_hilite.gif" width="130" height="25" border="0">
					</div>
					
					<div id="menuButton2_2_5_hi" class="MenuPart">
					<img src="/images/nav/menus/menuAbout-2-button5_hilite.gif" width="130" height="25" border="0">
					</div>
					
					<div id="menuButton2_2_6_hi" class="MenuPart">
					<img src="/images/nav/menus/menuAbout-2-button6_hilite.gif" width="130" height="25" border="0">
					</div>
					
					<div id="menuButton2_2_7_hi" class="MenuPart">
					<img src="/images/nav/menus/menuAbout-2-button7_hilite.gif" width="130" height="25" border="0">
					</div>
					
					<div id="menuButton2_2_8_hi" class="MenuPart">
					<img src="/images/nav/menus/menuAbout-2-button8_hilite.gif" width="130" height="25" border="0">
					</div>
					
					<div id="menuButton2_2_9_hi" class="MenuPart">
					<img src="/images/nav/menus/menuAbout-2-button9_hilite.gif" width="130" height="25" border="0">
					</div>
					-->
					
					<div id="menuButton2_2_hi" class="MenuPart">
					<img src="/images/nav/menus/about_simcitycom_hilite.gif" width="74" height="50" border="0">
					</div>
					
					<div id="menuButton2_3_hi" class="MenuPart">
					<img src="/images/nav/menus/about_insidescoop_hilite.gif" width="74" height="50" border="0">
					</div>
					
					<div id="menuButton3_hi" class="MenuPart">
					<img src="/images/nav/menus/loop_tipstricks_end.gif" width="140" height="50" border="0">
					</div>
					
					<div id="menuButton4_1_hi" class="MenuPart">
					<img src="/images/nav/menus/community_bbs_hilite.gif" width="74" height="50" border="0">
					</div>
					
					<div id="menuButton4_2_1_hi" class="MenuPart">
					<img src="/images/nav/menus/community_fansites_fandir_hilite.gif" width="120" height="25" border="0">
					</div>
					
					<div id="menuButton4_2_2_hi" class="MenuPart">
					<img src="/images/nav/menus/community_fansites_fankit_hilite.gif" width="120" height="25" border="0">
					</div>
					
					<div id="menuButton4_3_1_hi" class="MenuPart">
					<img src="/images/nav/menus/community_events_chat_hilite.gif" width="120" height="25" border="0">
					</div>
					
					<div id="menuButton5_1_hi" class="MenuPart">
					<img src="/images/nav/menus/coolstuff_dlwallpaper_hilite.gif" width="74" height="50" border="0">
					</div>
					
					<div id="menuButton5_2_hi" class="MenuPart">
					<img src="/images/nav/menus/help_patch_hilite.gif" width="74" height="50" border="0">
					</div>
					
					<div id="menuButton6_1_hi" class="MenuPart">
					<img src="/images/nav/menus/play_classiclive_hilite.gif" width="74" height="50" border="0">
					</div>
					
					<div id="menuButton8_1_hi" class="MenuPart">
					<img src="/images/nav/menus/help_patch_hilite.gif" width="74" height="50" border="0">
					</div>
					
					<div id="menuButton8_2_hi" class="MenuPart">
					<img src="/images/nav/menus/help_sitemap_hilite.gif" width="74" height="50" border="0">
					</div>
					
					<div id="menuButton8_3_hi" class="MenuPart">
					<img src="/images/nav/menus/help_help_hilite.gif" width="74" height="50" border="0">
					</div>
					
					<div id="menuButton8_4_hi" class="MenuPart">
					<img src="/images/nav/menus/help_knowledgebase_hilite.gif" width="74" height="50" border="0">
					</div>
					
					<!-- apparently required for third party scroller -->
					<div id="tempholder"></div>
							</body>
		</html>
		