		<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
		
		<html>
		<head>
			<title>SimCity&#153; 4 - SimCity.com</title>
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
										<td id="menuBar1_frame"><img src="/images/nav/home_background_on.gif" width="134" height="50" border="0"></td>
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
																		<form action="/index.php?" method="post">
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
				
		<!----start main content table-------->  
			<table width="557" border="0" cellpadding="0" cellspacing="0" bgcolor="EDF3F0" height="323">
			  <tr valign="top"> 
				<td height="31" colspan="3">					
					<table width="100%" border="0" cellspacing="0" cellpadding="0">
  						<tr>    						
          				  <td valign="top"> 
          					 <table width="465" border="0" cellspacing="0" cellpadding="0">
              					<tr>
									<td><img src="../images/ticker_leftcap.gif" width="8" height="27"></td>
									<td background="../images/ticker_background.gif"><div align="right" id="ticker"><img src="../images/spacer.gif" width="465" height="27"></div></td>
									<td><img src="../images/ticker_rightcap.gif" width="8" height="27"></td>
					  			</tr>
							    <tr>
								  <td colspan="3"><img src="../images/spacer.gif" width="5" height="1"></td>    
							    </tr>
							</table>
						  </td>
        				  <td align="left"><img src="../images/news_tab.gif" width="81" height="31" hspace="0" vspace="0" border="0"></td>
  						</tr>
					</table>				
				</td>
			  </tr>
			  <tr> 
				<td width="328" rowspan="2" valign="top"> 
				  <!-----feature item ----->
				  <table border="0" cellspacing="0" cellpadding="0">
					<tr> 
					  <td><img src="../images/dummy_feature_top.jpg" width="328" height="11"></td>
					</tr>
					<tr> 
					  <td background="../images/dummy_feature_background.jpg"> 
					  	<table width="100%" border="0" cellpadding="0" cellspacing="0">
						  <tr> 
							<td><img src="../images/spacer.gif" width="5" height="1"></td>
							<td width="129"><img src="../images/sc4_box_final.jpg" width="130" height="179" hspace="0" vspace="0" border="0"></td>
							<td><img src="../images/spacer.gif" width="5" height="1"></td>
							<td><span class="FeatureTitle">Order SimCity&trade;4 And Get Free Shipping*</span><br>
							  Get FREE SHIPPING when you order SimCity&trade;4 from the EA Store.  Use Free Ship code SHIPSC4FREE during checkout.<br> 
							  <a href="http://eastore.elicense.com/store/shoppingcart.asp?action=add&PromoID=0&ProdID=14573" class="Link" target="_new">Go To EA.com Store</a><br><br>
							  <span class="Legal">*Offer ends 2/28/2003<br>
							  Click the link above for complete details.</span></td>
							<td><img src="../images/spacer.gif" width="5" height="1"></td>
						  </tr>
						</table></td>
					</tr>
					<tr> 
					  <td><img src="../images/dummy_feature_bottom.jpg" width="328" height="11"></td>
					</tr>
				  </table>
				  <table width="100%" border="0" cellspacing="0" cellpadding="0">
					<tr> 
					  <td><img src="../images/spacer.gif" width="5" height="5"></td>
					</tr>
				  </table>
				  <!----end feature item---->
				  <!-----feature item ----->
				  <table border="0" cellspacing="0" cellpadding="0">
					<tr> 
					  <td><img src="../images/dummy_feature_top.jpg" width="328" height="11"></td>
					</tr>
					<tr> 
					  <td background="../images/dummy_feature_background.jpg"> 
					  	<table width="100%" border="0" cellpadding="0" cellspacing="0">
						  <tr> 
							<td><img src="../images/spacer.gif" width="5" height="1"></td>
							
                <td width="129"><img src="../images/feature_tour.gif" width="117" height="90" hspace="0" vspace="0" border="0"></td>
							<td><img src="../images/spacer.gif" width="5" height="1"></td>
							<td><span class="FeatureTitle">Tour SimCity&trade;4</span><br>
							  Learn all about the new disasters, city smarts, night and day mode, region play, and more.<br> 
							  <a href="../about/simcity4/tour_html_smarts_01.php" class="Link">Go To SimCity&trade; 4 Tour</a></td>
							<td><img src="../images/spacer.gif" width="5" height="1"></td>
						  </tr>
						</table>
					  </td>
					</tr>
					<tr> 
					  <td><img src="../images/dummy_feature_bottom.jpg" width="328" height="11"></td>
					</tr>
				  </table>
				  <table width="100%" border="0" cellspacing="0" cellpadding="0">
					<tr> 
					  <td><img src="../images/spacer.gif" width="5" height="5"></td>
					</tr>
				  </table>
				  <!----end feature item---->
				  <!-----feature item ----->
				  <table border="0" cellspacing="0" cellpadding="0">
					<tr> 
					  <td><img src="../images/dummy_feature_top.jpg" width="328" height="11"></td>
					</tr>
					<tr> 
					  <td background="../images/dummy_feature_background.jpg"> <table width="100%" border="0" cellpadding="0" cellspacing="0">
						  <tr> 
							<td><img src="../images/spacer.gif" width="5" height="1"></td>
							
                <td width="129"><img src="../images/feature_community.gif" width="117" height="90" hspace="0" vspace="0" border="0"></td>
							<td><img src="../images/spacer.gif" width="5" height="1"></td>
							<td><span class="FeatureTitle">Meet The SimCity&trade;4 Community!</span><br>
							  Fansites, fansites, and more fansites!  See what the fans are saying about SimCity&trade;4.<br> 
							  <a href="../community/fansites/fansites.php" class="Link">Go To Fansites</a></td>
							<td><img src="../images/spacer.gif" width="5" height="1"></td>
						  </tr>
						</table></td>
					</tr>
					<tr> 
					  <td><img src="../images/dummy_feature_bottom.jpg" width="328" height="11"></td>
					</tr>
				  </table>
				  <table width="100%" border="0" cellspacing="0" cellpadding="0">
					<tr> 
					  <td><img src="../images/spacer.gif" width="5" height="5"></td>
					</tr>
				  </table>
				  <!----end feature item---->
				</td>
				<td width="5"><img src="../images/spacer.gif" width="5" height="10"></td>
				<td width="228" rowspan="2" valign="top"> 
				  <!-----start news table----->
				  <table width="100%" border="0" cellpadding="0" cellspacing="0" background="../images/dummy_news_background.jpg">
					<tr> 
					  <td><img src="../images/dummy_news_top.gif" width="228" height="15" hspace="0" vspace="0" border="0"></td>
					</tr>
					<tr> 
					  <td> 
						<!----start news item---->
						  <table width="100%" border="0" cellpadding="0" cellspacing="0">
                            <tr> 
                              <td>&nbsp;</td>
                              <td colspan="2" class="Date">Tuesday, January 14, 2003</td>
                              <td>&nbsp;</td>
                            </tr>
                            <tr> 
                              <td>&nbsp;</td>
                              <td width="17"><img src="../images/dummy_news_icon.jpg" width="17" height="17" hspace="0" vspace="0" border="0"></td>
                              <td width="100%" class="NewsTitle">Welcome To The New SimCity 4 Website!</td>
                              <td>&nbsp;</td>
                            </tr>
                            <tr> 
                              <td><img src="../images/spacer.gif" width="5" height="1"></td>
                              <td colspan="2" valign="top">We have been working hard to bring you a new website and we hope you like it. Please take the time to register your game and post your comments on the BBS!<br>
								<a href="../registration/start.php" class="Link">Go To Registration</a><br>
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
                              <td colspan="2" class="Date">Tuesday, January 14, 2003</td>
                              <td>&nbsp;</td>
                            </tr>
                            <tr> 
                              <td>&nbsp;</td>
                              <td width="17"><img src="../images/dummy_news_icon.jpg" width="17" height="17" hspace="0" vspace="0" border="0"></td>
                              <td width="100%" class="NewsTitle">EA Ships SimCity 4</td>
                              <td>&nbsp;</td>
                            </tr>
                            <tr> 
                              <td><img src="../images/spacer.gif" width="5" height="1"></td>
                              <td colspan="2" valign="top">Play god, play mayor, or play with your Sims in this ultimate SimCity experience.<br>
								<a href="../news/sc4_ships_pressrelease.php" class="Link">Go To Press Release</a><br>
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
                              <td colspan="2" class="Date">Tuesday, January 14, 2003</td>
                              <td>&nbsp;</td>
                            </tr>
                            <tr> 
                              <td>&nbsp;</td>
                              <td width="17"><img src="../images/dummy_news_icon.jpg" width="17" height="17" hspace="0" vspace="0" border="0"></td>
                              <td width="100%" class="NewsTitle">4 New Articles From The SimCity 4 Development Team</td>
                              <td>&nbsp;</td>
                            </tr>
                            <tr> 
                              <td><img src="../images/spacer.gif" width="5" height="1"></td>
                              <td colspan="2" valign="top">Learn all about different Mayor Personalities, Building a Better Transit System, Sound Design, and Testing!<br>
								<a href="../about/inside_scoop/index.php" class="Link">Go To Inside Scoop</a><br>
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
                              <td colspan="2" class="Date">Tuesday, January 14, 2003</td>
                              <td>&nbsp;</td>
                            </tr>
                            <tr> 
                              <td>&nbsp;</td>
                              <td width="17"><img src="../images/dummy_news_icon.jpg" width="17" height="17" hspace="0" vspace="0" border="0"></td>
                              <td width="100%" class="NewsTitle">New SimCity 4 Movie</td>
                              <td>&nbsp;</td>
                            </tr>
                            <tr> 
                              <td><img src="../images/spacer.gif" width="5" height="1"></td>
                              <td colspan="2" valign="top">See the latest in SimCity 4 gameplay.<br>
								<a href="../about/simcity4/videos.php" class="Link">Go To Videos</a><br>
                              </td>
                            </tr>
                            <tr> 
                              <td><img src="../images/spacer.gif" width="5" height="10"></td>
                              <td><img src="../images/spacer.gif" width="5" height="10"></td>
                              <td><img src="../images/spacer.gif" width="5" height="10"></td>
                            </tr>
                          </table>
						<!----end news item---->
						<!----don't touch---->
						  <table width="100%" border="0" cellpadding="0" cellspacing="0">                            
                            <tr> 
                              <td>&nbsp;</td>
                              <td width="17"><img src="../images/dummy_news_icon.jpg" width="17" height="17" hspace="0" vspace="0" border="0"></td>
                              <td width="100%" class="NewsTitle">Looking For Old News?</td>
                              <td>&nbsp;</td>
                            </tr>
                            <tr> 
                              <td><img src="../images/spacer.gif" width="5" height="1"></td>
                              <td colspan="2" valign="top">Look in the News Archive.<br>
                                <a href="news/news_archive.php" class="Link">Go To News Archive</a></td>
                            </tr>
                            <tr> 
                              <td><img src="../images/spacer.gif" width="5" height="10"></td>
                              <td><img src="../images/spacer.gif" width="5" height="10"></td>
                              <td><img src="../images/spacer.gif" width="5" height="10"></td>
                            </tr>
                          </table>
						<!----end don't touch---->
					  </td>
					</tr>
					<tr> 
					  <td><img src="../images/dummy_news_bottom.jpg" width="228" height="9"></td>

					</tr>
				  </table>
				  <!-----end news table----->
				</td>
			  </tr>
			  <tr> 
				<td>&nbsp;</td>
			  </tr>
			</table>
		  
		  
		 <!----end main content table------> 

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
						<img src="/images/nav/home_button_on.gif" width="65" height="39" border="0">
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
		