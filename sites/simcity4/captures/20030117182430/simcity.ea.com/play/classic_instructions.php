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
																		<form action="/play/classic_instructions.php?" method="post">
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
    <td colspan="2"><img src="../images/spacer.gif" width="1" height="20"></td>
  </tr>
  <tr>
    <!-- content table, row 2 -->
    <td valign="top"><img src="../images/spacer.gif" width="25" height="1" border="0"></td>
    <td valign="top"> <p>In SimCity&#153;, the rules are based on city planning 
        and management, including:</p>
      <ul>
        <li>Human factors -- residential space and amenities, availability of 
          jobs and quality of life.</li>
        <li>Economic factors -- land value, industrial and commercial space, unemployment, 
          internal and external markets, electric power, taxation and funding 
          of city services.</li>
        <li>Survival factors -- strategies for dealing with disasters, crime and 
          pollution.</li>
        <li>Political factors -- zoning and keeping residents and businesses satisfied 
          with your city and your performance.</li>
      </ul>
      <p>The tools provide you with the ability to plan, lay out, zone, build, 
        bulldoze, re-zone and manage a city. You'll start the game with $20,000 
        in your city treasury. Remember that every time you do something - from 
        laying down roads to zoning to building power plants -- you'll have to 
        spend money out of your city coffers. If Sims like the city you build 
        and start moving in, they'll start paying taxes that will give you more 
        money to play with. If they don't, you'll run out of money and be booted 
        from office.</p>
      <p>Here's a brief guide to the tools you have to build your city with our 
        browser-based version of SimCity Classic:</p></td>
  <tr>
    <!-- spacer, row 3 -->
    <td colspan="2"><img src="../images/spacer.gif" width="1" height="30"></td>
  </tr>
  <tr>
    <!-- content table, row 4 -->
    <td valign="top"><img src="../images/spacer.gif" width="25" height="1" border="0"></td>
    <td valign="top"> <p><b>The Edit Window</b>: When you enter SimCity Classic 
        Chat Live, you'll see in front of you a big "window" -- that's the edit 
        window, with the terrain on which you'll build your city. It's not all 
        of the terrain -- use the zoom buttons to pull back to see the entire 
        map. When you zoom back in, you can right-click on your mouse (or left-click, 
        if you're a left hander) to move the map around. You have three kinds 
        of terrain for building your city: The brown areas are clear land, the 
        green areas are forests and shrubs, and the blue areas are water.</p>
      <p>Here's a guide to the <b>icons</b> you'll see in our Web-based version 
        of SimCity Classic, along with how much you'll have to spend from your 
        city's treasury to use them. Click on any icon for a more complete explanation 
        of what that tool does and how you can best use it in your city-building 
        strategy:</p>
      <a name="list"></a> <p><a href="hintsanchor.php#BULLDOZER"><img src="../images/play/classic/bullicon.gif" width="26" height="24" border="0" name=""></a>&nbsp;&nbsp;Bulldozer 
        for clearing terrain ($1 per tile)<br>
        <a href="hintsanchor.php#ROADS"><img src="../images/play/classic/roadicon.gif" width="26" height="24" border="0" name=""></a>&nbsp;&nbsp;Build 
        roads ($10 per tile)<br>
        <a href="hintsanchor.php#TRANSIT LINES"><img src="../images/play/classic/railicon.gif" width="26" height="24" border="0" name=""></a>&nbsp;&nbsp;Build 
        transit lines ($20 per tile)<br>
        <a href="hintsanchor.php#POWER LINES"><img src="../images/play/classic/powericon.gif" width="26" height="24" border="0" name=""></a>&nbsp;&nbsp;Build 
        power lines ($5 per tile)<br>
        <a href="hintsanchor.php#COAL POWER PLANTS"><img src="../images/play/classic/planticon.gif" width="26" height="24" border="0" name=""></a>&nbsp;&nbsp;Build 
        coal power plant ($3,000)<br>
        <a href="hintsanchor.php#NUCLEAR POWER PLANTS"><img src="../images/play/classic/nuclearicon.gif" width="26" height="24" border="0" name=""></a>&nbsp;&nbsp;Build 
        nuclear power plant ($5,000)<br>
        <a href="hintsanchor.php#RESIDENTIAL ZONES"><img src="../images/play/classic/residicon.gif" width="26" height="24" border="0" name=""></a>&nbsp;&nbsp;Zone 
        for residential development ($100 per nine-tile square)<br>
        <a href="hintsanchor.php#COMMERCIAL ZONES"><img src="../images/play/classic/commicon.gif" width="26" height="24" border="0" name=""></a>&nbsp;&nbsp;Zone 
        for commercial development ($100 per nine-tile square)<br>
        <a href="hintsanchor.php#INDUSTRIAL ZONES"><img src="../images/play/classic/indusicon.gif" width="26" height="24" border="0" name=""></a>&nbsp;&nbsp;Zone 
        for industrial development ($100 per nine-tile square)<br>
        <a href="hintsanchor.php#SEAPORTS"><img src="../images/play/classic/seaicon.gif" width="26" height="24" border="0" name=""></a>&nbsp;&nbsp;Build 
        seaport ($5,000)<br>
        <a href="hintsanchor.php#AIRPORTS"><img src="../images/play/classic/airicon.gif" width="26" height="24" border="0" name=""></a>&nbsp;&nbsp;Build 
        airport ($10,000)<br>
        <a href="hintsanchor.php#PARKS"><img src="../images/play/classic/parkicon.gif" width="26" height="24" border="0" name=""></a>&nbsp;&nbsp;Build 
        park ($10 per tile)<br>
        <a href="hintsanchor.php#POLICE DEPARTMENTS"><img src="../images/play/classic/policeicon.gif" width="26" height="24" border="0" name=""></a>&nbsp;&nbsp;Build 
        police station ($500)<br>
        <a href="hintsanchor.php#FIRE DEPARTMENTS"><img src="../images/play/classic/fireicon.gif" width="26" height="24" border="0" name=""></a>&nbsp;&nbsp;Build 
        fire station ($500)<br>
        <a href="hintsanchor.php#STADIUMS"><img src="../images/play/classic/stadiumicon.gif" width="26" height="24" border="0" name=""></a>&nbsp;&nbsp;Build 
        stadium ($3,000)<br>
      </p></td>
  </tr>
  <tr>
    <!-- spacer,  row 5 -->
    <td colspan="2"><img src="../images/spacer.gif" width="1" height="30"></td>
  </tr>
  <tr>
    <!-- content table, row 6 -->
    <td valign="top"><img src="../images/spacer.gif" width="25" height="1" border="0"></td>
    <td valign="top"> <p>These icons will help you manage your city's growth and 
        monitor your performance as mayor: 
      <p><img src="../images/play/classic/budgeticon.gif" hspace="10" border="0"> 
        Budget -- Use to set tax rates and departmental funding.<br>
        <img src="../images/play/classic/ratingicon.gif" hspace="10" border="0">Mayor's 
        Rating -- Use to check your approval rating from your city's Sims and 
        your city score.</p>
      <p><img src="../images/play/classic/save.gif" hspace="10" border="0">Save 
        -- Use to save your SimCity Classic Live city to your hard drive so you 
        can keep building it when you return to SimCity.com.<br>
        <img src="../images/play/classic/load.gif" width="26" height="24" hspace="10" border="0">Load 
        -- Load a previously saved SimCity Classic city.</p>
      <p>Use the <b>BUDGET</b> function to bring up a window that will let you 
        see how your city is performing financially, to set property tax rates, 
        and determine funding for your fire, police and transportation departments. 
        You can raise and lower budget and tax levels by clicking on the little 
        arrows that correspond to each category. A percentage indicator displays 
        the level of taxation or departmental funding that will be maintained 
        once you are done budgeting (you may bring this up to reset your taxation 
        and spending levels as often as you wish). Click on GO WITH THESE NUMBERS 
        to exit the budget window.</p>
      <p> The <b> MAYOR'S RATING </b> window gives you a performance rating. Public 
        opinion is presented in poll form, rating your overall job as mayor and 
        listing what the Sim public regards as the city's most pressing problems. 
        Keep your Sims happy or they will move away, leaving you as mayor of a 
        ghost town. In general, you can feel secure if at least 55% of your Sims 
        say you're doing a good job. If 10% or less of your Sims say that something 
        is a problem, then the problem isn't too bad. The Mayor's Rating window 
        also displays statistics on Population, Net Migration and Assessed Value, 
        as well as the overall City Score (on a scale of 0 to 1,000), which reflects 
        a number of factors, including crime rate, pollution, housing costs, taxes, 
        traffic, unemployment, fire protection, unpowered zones and city growth 
        rate.</p></td>
  </tr>
  <tr>
    <!-- spacer, row 7 -->
    <td colspan="2"><img src="../images/spacer.gif" width="1" height="30"></td>
  </tr>
  <tr>
    <!-- content table, row 8 -->
    <td valign="top"><img src="../images/spacer.gif" width="25" height="1" border="0"></td>
    <td valign="top"> <p><u><b><a name="hints"></a>Hints &amp; Tips for Playing SimCity Classic Live</b></u> 
      <p>Here's a list of problems your Sims complain about and what you can do to make them happier:</p>
      <table border="0" width="450" height="300" cellspacing="2" cellpadding="2">
        <tr> 
          <td width="200" valign="top" bgcolor="#9999CC"><b>Problem</b></td>
          <td valign="top" bgcolor="#9999CC"><b>Solution</b></td>
        </tr>
        <tr> 
          <td valign="top" bgcolor="#CCCCCC"><b>Traffic</b></td>
          <td valign="top" bgcolor="#CCCCCC">Replace dense sections of roads with rails</td>
        </tr>
        <tr> 
          <td valign="top" bgcolor="#CCCCCC"><b>Crime</b></td>
          <td valign="top" bgcolor="#CCCCCC">Add police stations and/or raise property values</td>
        </tr>
        <tr> 
          <td valign="top" bgcolor="#CCCCCC"><b>Pollution</b></td>
          <td valign="top" bgcolor="#CCCCCC">Replace roads with rails, disperse industrial zones</td>
        </tr>
        <tr> 
          <td valign="top" bgcolor="#CCCCCC"><b>Housing</b></td>
          <td valign="top" bgcolor="#CCCCCC">Zone more land as residential</td>
        </tr>
        <tr> 
          <td valign="top" bgcolor="#CCCCCC"><b>Housing costs</b></td>
          <td valign="top" bgcolor="#CCCCCC">Zone more land as residential in areas with low property values</td>
        </tr>
        <tr> 
          <td valign="top" bgcolor="#CCCCCC"><b>Fires</b></td>
          <td valign="top" bgcolor="#CCCCCC">Build more fire departments</td>
        </tr>
        <tr> 
          <td valign="top" bgcolor="#CCCCCC"><b>Taxes</b></td>
          <td valign="top" bgcolor="#CCCCCC">Lower taxes (if you can afford to)</td>
        </tr>
        <tr> 
          <td valign="top" bgcolor="#CCCCCC"><b>Unemployment</b></td>
          <td valign="top" bgcolor="#CCCCCC">Zone more commercial and industrial areas</td>
        </tr>
      </table></td>
  </tr>
  <tr>
    <!-- spacer, row 9 -->
    <td colspan="2"><img src="../images/spacer.gif" width="1" height="30"></td>
  </tr>
  <tr>
    <!-- content table, row 10 -->
    <td valign="top"><img src="../images/spacer.gif" width="10" height="1" border="0"></td>
    <td valign="top"> <p>Here are some more general hints on strategy.</p>
      <ul>
        <li>Building around waterfront areas is a good way to start your city 
          as it boosts land-value.</li>
        <li>Build industrial zones on the edge of the map, so that pollution will 
          have less of an impact on residential and commercial zones.</li>
        <li>Parks near industrial zones will keep land values high and reduce 
          pollution.</li>
        <li>Try to avoid having heavily traveled roads next to residential zones.</li>
        <li>The shortest distance between two points is a straight line. Curves 
          always cause traffic congestion.</li>
        <li>SimCitizens love railroads. Use them wherever possible instead of 
          roads.</li>
        <li>Avoid placing police and fire stations on the edge of the map or near 
          waterfronts as they'll be wasted on uninhabited areas.</li>
        <li>Build plenty of police stations.</li>
        <li>Your city only needs one airport and one seaport.</li>
        <li>Try building power plants on the edges or in the corners of your map.</li>
      </ul>
      <a href="simcity_classic.php" class="Link"> Return To Classic Live Start Page 
      </a></td>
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
		