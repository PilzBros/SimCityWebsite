		<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
		
		<html>
		<head>
			<title>Classic Live - SimCity.com</title>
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
										<td id="menuBar7_frame"><img src="/images/nav/play_background_on.gif" width="134" height="50"></td>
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
																		<form action="/play/hintsanchor.php?" method="post">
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
												<td class="PageTitle">Classic Live</td>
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
					 
<table border="0" cellpadding="0" cellspacing="0">
  <tr>
    <!-- spacer, row 1 -->
    <td> <p><b><a href="hintsanchor.php#BULLDOZER"><img src="../images/play/classic/bullicon.gif" width="26" height="24" border="0" name=""></a><a name="BULLDOZER">BULLDOZER</a></b> 
        clears trees and forests, creates landfill along the water, levels developed 
        existing zones and clears rubble caused by disasters. Bulldozing one section 
        of land costs $1.</p>

										<p align=right><font size="1"><a href="classic_instructions.php">Return To Instructions</a></font></p>

										
      <p><b><a href="hintsanchor.php#ROADS"><img src="../images/play/classic/roadicon.gif" width="26" height="24" border="0" name=""></a><a name="ROADS">ROADS</a></b> 
        connect developed areas. Intersections and turns are created automatically. 
        Lay continuous roads by clicking and dragging your mouse pointer. Be careful 
        -- if you accidentally lay a road in the wrong place, you will have to 
        pay to bulldoze and rebuild it. Roads may not be placed over zoned areas. 
        Laying roads across water creates a bridge. Bridges can only be built 
        in a straight line -- bridges cannot curve or turn or intersect with another 
        bridge. Roadways are maintained by the transit budget, and wear out if 
        there is a lack of funding. The transportation department each year requests 
        $1 to maintain each section of road and $4 for each section of bridge. 
        It costs $10 to lay one section of road and $50 for a section of bridge.</p>

										<p align=right><font size="1"><a href="classic_instructions.php">Return To Instructions</a></font></p>

										
      <p><b><a href="hintsanchor.php#TRANSIT LINES"><img src="../images/play/classic/railicon.gif" width="26" height="24" border="0" name=""></a><a name="TRANSIT LINES">TRANSIT 
        LINES</a></b> create a railway system for intra-city mass transit. Lay 
        continuous transit lines by clicking and dragging your pointer. Intersections 
        and turns are created automatically. Tracks laid under rivers will appear 
        as dashed lines. These are underwater tunnels and must run straight -- 
        no turns, curves or intersections.</p>

										<p>Transit lines are maintained by the transit budget. The amount of yearly funding granted
										affects the efficiency of the system. To maintain the system, the transportation department
										requests $4 for each section of rail and $10 for each section of tunnel per year. It costs $20
										per section of track to put track down on land, and $100 to build each section of tunnel.</p>

										<p align=right><font size="1"><a href="classic_instructions.php">Return To Instructions</a></font></p>

										
      <p><b><a href="hintsanchor.php#POWER LINES"><img src="../images/play/classic/powericon.gif" width="26" height="24" border="0" name=""></a><a name="POWER LINES">POWER 
        LINES</a></b> carry power from power plants to zoned land and between 
        zones. All developed land needs power to function. Power is conducted 
        through adjacent zones. Un-powered zones display a flashing power (or 
        lightning) symbol. There is a delay between the time you connect power 
        to a zone and when the flashing symbol disappears that grows longer as 
        the city grows larger.</p> 

										<p>Junctions and corners are created automatically. Lay continuous power lines by clicking and
										dragging your pointer. Power lines across water must run in a straight line and cannot curve,
										turn or intersect other cross-water power lines. Power lines consume some power due to
										transmission inefficiencies. It costs $5 to lay one section of power line on land, $25 on water.</P>

										<p align=right><font size="1"><a href="classic_instructions.php">Return To Instructions</a></font></p>

										
      <p><b><a href="hintsanchor.php#COAL POWER PLANTS"><img src="../images/play/classic/planticon.gif" width="26" height="24" border="0" name=""></a><a name="COAL POWER PLANTS">COAL 
        POWER PLANTS</a></b> create power for your city, as do nuclear power plants 
        (see below). All zoned land needs power to develop and grow. When developed 
        land loses power, it will degenerate to barren ground unless power is 
        restored. Connecting too many zones to a single power plant causes brownouts. 
        The coal plant is less expensive than a nuclear power plant, but it is 
        less powerful and pollutes more. Coal power plants cost $3,000 to build 
        and supply enough power for 50 zones (nine-tile plots zoned Residential, 
        Commercial or Industrial).</p>

										<p align=right><font size="1"><a href="classic_instructions.php">Return To Instructions</a></font></p>

										
      <p><b><a href="hintsanchor.php#NUCLEAR POWER PLANTS"><img src="../images/play/classic/nuclearicon.gif" width="26" height="24" border="0" name=""></a><a name="NUCLEAR POWER PLANTS">NUCLEAR 
        POWER PLANTS</a></b> are more powerful than coal plants, but carry the 
        slight risk of nuclear meltdown. Nuclear power plants cost $5,000 to build 
        and supply electricity for about 150 zones.</p>

										<p align=right><font size="1"><a href="classic_instructions.php">Return To Instructions</a></font></p>

										
      <p><b><a href="hintsanchor.php#RESIDENTIAL ZONES"><img src="../images/play/classic/residicon.gif" width="26" height="24" border="0" name=""></a><a name="RESIDENTIAL ZONES">RESIDENTIAL 
        ZONES</a></b> are where the Sims live and build houses, apartments and 
        community facilities such as schools, hospitals and churches. Most Residential 
        zones develop into one of four values: slums, lower middle class, upper 
        middle class, and upper class. They can range in population from single-family 
        homes to high-rise apartments and condominiums. Residential zones will 
        automatically develop into churches and hospitals. Factors influencing 
        residential value and growth are pollution, traffic density, population 
        density, surrounding terrain, roadway access, parks and utilities. It 
        costs $100 to zone one nine-tile plot of land as Residential.</p>

										<p align=right><font size="1"><a href="classic_instructions.php">Return To Instructions</a></font></p>

										
      <p><b><a href="hintsanchor.php#COMMERCIAL ZONES"><img src="../images/play/classic/commicon.gif" width="26" height="24" border="0" name=""></a><a name="COMMERCIAL ZONES">COMMERCIAL 
        ZONES</a></b> are used for many things, including retail stores, office 
        buildings, parking garages and gas stations. There are four values for 
        commercial property, and five levels of growth, from small general store 
        to tall skyscrapers. Factors influencing the value and growth of Commercial 
        areas include internal markets, pollution, traffic density, residential 
        access, labor supply, airports, crime rates, transit access and utilities. 
        It costs $100 to zone one nine-tile plot of land as Commercial.</p>

										<p align=right><font size="1"><a href="classic_instructions.php">Return To Instructions</a></font></p>

										
      <p><b><a href="hintsanchor.php#INDUSTRIAL ZONES"><img src="../images/play/classic/indusicon.gif" width="26" height="24" border="0" name=""></a><a name="INDUSTRIAL ZONES">INDUSTRIAL 
        ZONES</a></b> are for heavy manufacturing and industrial services. There 
        are four levels of industrial growth, from small pumping stations and 
        warehouses to large factories. Factors influencing industrial growth are 
        external markets, seaports, transit access, residential access, labor 
        supply and utilities. It costs $100 to zone one plot of land as Industrial.</p>

										<p align=right><font size="1"><a href="classic_instructions.php">Return To Instructions</a></font></p>

										
      <p><b><a href="hintsanchor.php#SEAPORTS"><img src="../images/play/classic/seaicon.gif" width="26" height="24" border="0" name=""></a><a name="SEAPORTS">SEAPORTS</a></b> 
        increase the potential for industrial growth. They have little effect 
        in a small city, but contribute significantly to industrialization in 
        large city. Seaports must be placed on a shoreline. Once the port is operational, 
        you may see ships in the water. Building a seaport costs $5,000.</p>

										<p align=right><font size="1"><a href="classic_instructions.php">Return To Instructions</a></font></p>

										
      <p><b><a href="hintsanchor.php#AIRPORTS"><img src="../images/play/classic/airicon.gif" width="26" height="24" border="0" name=""></a><a name="AIRPORTS">AIRPORTS</a></b> 
        increase the growth potential of your commercial markets. After a certain 
        point in your city's growth, commercial development will level off without 
        an airport. Airports are large and expensive and should not be built unless 
        your city can afford one. Position airports to keep flight paths over 
        water whenever possible, lessening the impact of air disasters. Once you 
        build an airport, you will see planes flying above your city on their 
        way to and from the airport. There is also a traffic helicopter that alerts 
        you to heavy traffic areas. Building an airport costs $10,000.</p>

										<p align=right><font size="1"><a href="classic_instructions.php">Return To Instructions</a></font></p>

										
      <p><b><a href="hintsanchor.php#PARKS"><img src="../images/play/classic/parkicon.gif" width="26" height="24" border="0" name=""></a><a name="PARKS">PARKS</a></b> 
        can be placed on clear land. Parks, like forests and water, raise the 
        land value of surrounding zones. Parks can be bulldozed as fire breaks 
        or can reserve space for future mass transit expansion. It costs $10 to 
        build one tile of park.</p>

										<p align=right><font size="1"><a href="classic_instructions.php">Return To Instructions</a></font></p>

										
      <p><b><a href="hintsanchor.php#POLICE DEPARTMENTS"><img src="../images/play/classic/policeicon.gif" width="26" height="24" border="0" name=""></a><a name="POLICE DEPARTMENTS">POLICE 
        DEPARTMENTS</a></b> lower the crime rate in the surrounding area. This 
        in turn raises property values. (If you don't build enough police stations, 
        you will find crime raging out of control as your city's population increases.) 
        The efficiency of each police station depends on the level of police department 
        funding. Each police station costs $500 to build and $100 per year to 
        maintain.</p>

										<p align=right><font size="1"><a href="classic_instructions.php">Return To Instructions</a></font></p>

										
      <p><b><a href="hintsanchor.php#FIRE DEPARTMENTS"><img src="../images/play/classic/fireicon.gif" width="26" height="24" border="0" name=""></a><a name="FIRE DEPARTMENTS">FIRE 
        DEPARTMENTS</a></b> make surrounding areas less susceptible to fires. 
        When fires do occur, the proximity of a fire station means they will be 
        put out more quickly and cause less damage. Each fire station costs $500 
        to build and $100 per year to maintain.</p>

										<p align=right><font size="1"><a href="classic_instructions.php">Return To Instructions</a></font></p>

										
      <p><b><a href="hintsanchor.php#STADIUMS"><img src="../images/play/classic/stadiumicon.gif" width="26" height="24" border="0" name=""></a><a name="STADIUMS">STADIUMS</a></b> 
        encourage further residential growth once a city has become fairly large. 
        You may build a stadium in a smaller city without negative (or positive) 
        effect. Stadiums indirectly generate a lot of revenue, but create a lot 
        of traffic, so you'll need a good road and transit network. Building a 
        stadium costs $3,000.</p>
      <br>

										<p align=right><font size="1"><a href="classic_instructions.php">Return To Instructions</a></font></p>

	</td>
  </tr>
</table>
<!-- end content sub table -->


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
						<img src="/images/nav/play_button_on.gif" width="65" height="39" border="0">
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
		