		<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
		
		<html>
		<head>
			<title>Tips & Tricks - SimCity.com</title>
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
										<td id="menuBar3_frame"><img src="/images/nav/tipstricks_background_on.gif" width="134" height="50"></td>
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
																		<form action="/tipstricks/tipsntricks.php?" method="post">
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
												<td class="PageTitle">Tips & Tricks</td>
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
					
<p>Stuck? Need help? You've come to the right place! Here you'll get all the tips 
  and tricks you need to keep your city running tip top!</p>
<table width="500" border="0" cellspacing="0" cellpadding="0">
  <tr> 
    <td width="10"><img src="../images/spacer.gif" width="10" height="10"></td>
    <td width="237" valign="top">
	
<!-- Begin New Tips & Tricks Section -->
<table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr valign="bottom"> 
          <td width="43"><img src="../images/tipstricks/quicktips_thm.gif" width="43" height="43" hspace="3" vspace="0" border="0"></td>
          <td width="194" colspan="2"><a href="tipstricks_quicktips.php" class="Link">Did you know...?  Quick Tips</a></td>
        </tr>
        <tr> 
          <td></td>
          <td bgcolor="#000066" colspan="2"><img src="../images/spacer.gif" width="10" height="2"></td>
              </tr>
              <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_quicktips.php#signslabels">Signs & Labels</a></td>				
              </tr>
					
			<tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_quicktips.php#citybkgrchange">Change your city's background images</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_quicktips.php#crimedata">Click on crime events in the data view and be taken to those locations</a></td>				
              </tr>
			</table>
			<br> 
  <!-- End Tips & Tricks Section -->
  
  <!-- Begin New Tips & Tricks Section -->
<table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr valign="bottom"> 
          <td width="43"><img src="../images/tipstricks/transportation_thm.gif" width="43" height="43" hspace="3" vspace="0" border="0"></td>
          <td width="194" colspan="2"><a href="tipstricks_transportation.php" class="Link">Transportation</a></td>
        </tr>
        <tr> 
          <td></td>
          <td bgcolor="#000066" colspan="2"><img src="../images/spacer.gif" width="10" height="2"></td>
              </tr>
              <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_transportation.php#highways_rh">Highways in Rush Hour</a></td>				
              </tr>
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_transportation.php#masstransit">Mass Transit</a></td>				
              </tr>
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_transportation.php#avenues">Avenues</a></td>				
              </tr>
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_transportation.php#oneway">One Way Roads</a></td>				
              </tr>
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_transportation.php#tollboths">Toll Booths</a></td>				
              </tr>
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_transportation.php#trafficaccidents">Traffic Accidents</a></td>				
              </tr>
					
			<tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_transportation.php#transaccess">Access</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_transportation.php#transbusing">Busing</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_transportation.php#transhighways">Highways</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_transportation.php#transrail">Rail</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_transportation.php#transstreets">Streets vs. Roads</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_transportation.php#transsubways">Subways</a></td>				
              </tr>
			</table>
			<br> 
  <!-- End Tips & Tricks Section -->
  
  <!-- Begin New Tips & Tricks Section -->
<table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr valign="bottom"> 
          <td width="43"><img src="../images/tipstricks/utilities_thm.gif" width="43" height="43" hspace="3" vspace="0" border="0"></td>
          <td width="194" colspan="2"><a href="tipstricks_utilities.php" class="Link">Utilities</a></td>
        </tr>
        <tr> 
          <td></td>
          <td bgcolor="#000066" colspan="2"><img src="../images/spacer.gif" width="10" height="2"></td>
              </tr>
					
			<tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_utilities.php#sparking">Why Are Power Poles Sparking?</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_utilities.php#pipesbreaking">Why Are My Pipes Breaking?</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_utilities.php#plantaging">Why Is My Power Plant Aging So Quickly?</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_utilities.php#pumpsnotworking">Why Aren't My Water Pipes Working?</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_utilities.php#unusedlandfills">Why Aren't My Landfills Being Used?</a></td>				
              </tr> 
			</table>
			<br>   
  <!-- End Tips & Tricks Section -->                    
      
	  
  <!-- Begin New Tips & Tricks Section -->
<table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr valign="bottom"> 
          <td width="43"><img src="../images/tipstricks/budget_thm.gif" width="43" height="43" hspace="3" vspace="0" border="0"></td>
          <td width="194" colspan="2"><a href="tipstricks_budget.php" class="Link">Budget</a></td>
        </tr>
        <tr> 
          <td></td>
          <td bgcolor="#000066" colspan="2"><img src="../images/spacer.gif" width="10" height="2"></td>
              </tr>
					
			<tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_budget.php#masterbudget">Master Budget Queries</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_budget.php#makingmoney">Making Money</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_budget.php#localbudgets">Local Budgets</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_budget.php#scrimping">Where to scrimp</a></td>				
              </tr> 
 			</table>
			 <br>  
  <!-- End Tips & Tricks Section -->   
	  
	  
  <!-- Begin New Tips & Tricks Section -->
<table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr valign="bottom"> 
          <td width="43"><img src="../images/tipstricks/mayorrating_thm.gif" width="43" height="43" hspace="3" vspace="0" border="0"></td>
          <td width="194" colspan="2"><a href="tipstricks_mayorrating.php" class="Link">Mayor Rating</a></td>
        </tr>
        <tr> 
          <td></td>
          <td bgcolor="#000066" colspan="2"><img src="../images/spacer.gif" width="10" height="2"></td>
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_mayorrating.php#raiserating">How to raise it</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_mayorrating.php#loweredrating">Why is my Mayor Rating Going Down?</a></td>				
              </tr> 
			</table> 
			 <br>		   
  <!-- End Tips & Tricks Section --> 
  
    <!-- Begin New Tips & Tricks Section -->
<table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr valign="bottom"> 
          <td width="43"><img src="../images/tipstricks/routequeries_thm.gif" width="43" height="43" hspace="3" vspace="0" border="0"></td>
          <td width="194" colspan="2"><a href="tipstricks_routequeries.php" class="Link">Route Queries</a></td>
        </tr>
        <tr> 
          <td></td>
          <td bgcolor="#000066" colspan="2"><img src="../images/spacer.gif" width="10" height="2"></td>
              </tr> 
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top" align="right"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_routequeries.php#whatfor">What can I use the route query for?</a></td>				
              </tr> 
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_routequeries.php#noroutes">Why am I not seeing routes when using the Route Query?</a></td>				
              </tr> 
			</table> 
			 <br>		   
  <!-- End Tips & Tricks Section -->
  
    <!-- Begin New Tips & Tricks Section -->
<table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr valign="bottom"> 
          <td width="43"><img src="../images/tipstricks/newrewards_thm.gif" width="43" height="43" hspace="3" vspace="0" border="0"></td>
          <td width="194" colspan="2"><a href="tipstricks_newreward.php" class="Link">New Reward Buildings</a></td>
        </tr>
        <tr> 
          <td></td>
          <td bgcolor="#000066" colspan="2"><img src="../images/spacer.gif" width="10" height="2"></td>
              </tr> 
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_newreward.php#schools">Larger Elementary and High Schools</a></td>				
              </tr> 
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_newreward.php#fire">Deluxe Fire and Police Stations</a></td>				
              </tr>
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_newreward.php#largepump">Large Water Pump</a></td>				
              </tr> 
			</table>
			<br>
			 <!-- End Tips & Tricks Section -->
			  <!-- Begin New Tips & Tricks Section -->
<table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr valign="bottom"> 
          <td width="43"><img src="../images/tipstricks/publicsafety_thm.gif" width="43" height="43" hspace="3" vspace="0" border="0"></td>
          <td width="194" colspan="2"><a href="tipstricks_publicsafety.php" class="Link">Public Safety</a></td>
        </tr>
        <tr> 
          <td></td>
          <td bgcolor="#000066" colspan="2"><img src="../images/spacer.gif" width="10" height="2"></td>
              </tr> 
			  
			  <tr> 
                <td align="right"></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_publicsafety.php#riots">Why Am I Getting Riots?</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right"></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_publicsafety.php#policejails">Police and Jails</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right"></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_publicsafety.php#fire">Fire</a></td>				
              </tr>
			</table> 
			<br>
  <!-- End Tips & Tricks Section -->

  <!-- Begin New Tips & Tricks Section -->
<table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr valign="bottom"> 
          <td width="43"><img src="../images/tipstricks/striking_thm.gif" width="43" height="43" hspace="3" vspace="0" border="0"></td>
          <td width="194" colspan="2"><a href="tipstricks_striking.php" class="Link">Why Is My City Striking?</a></td>
        </tr>
        <tr> 
          <td></td>
          <td bgcolor="#000066" colspan="2"><img src="../images/spacer.gif" width="10" height="2"></td>
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_striking.php#utilitystrikes">Utility Department Strikes</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_striking.php#firepolicestrikes">Fire and Police Strikes</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_striking.php#schoolstrikes">School and Hospital Strikes</a></td>				
              </tr>
			</table>
			<br> 
  <!-- End Tips & Tricks Section --> 
			 		   
  <!-- End Tips & Tricks Section -->
      </td>
	  <td width="15"><img src="../images/spacer.gif" width="15" height="10"></td>
      <td width="237" valign="top">
	
  <!-- Left hand table column ends here; right hand column begins -->
  
<!-- Begin New Tips & Tricks Section -->
<table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr valign="bottom"> 
          <td width="43"><img src="../images/tipstricks/development_thm.gif" width="43" height="43" hspace="3" vspace="0" border="0"></td>
          <td width="194" colspan="2"><a href="tipstricks_development.php" class="Link">Development</a></td>
        </tr>
        <tr> 
          <td></td>
          <td bgcolor="#000066" colspan="2"><img src="../images/spacer.gif" width="10" height="2"></td>
              </tr>
              <tr> 
                <td align="right"></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_development.php#development">Why Am I Not Getting Development?</a></td>				
              </tr>
			  
			  <tr> 
                <td align="right"></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_development.php#zonedensity">Which Zone Density Should I Use?</a></td>				
              </tr>
			  
			  <tr> 
                <td align="right"></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_development.php#demandbars">Using Demand Bars</a></td>				
              </tr>
			  
			  <tr> 
                <td align="right"></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_development.php#desirabilitymaps">Using Desirability Maps</a></td>				
              </tr>
			  
			  <tr> 
                <td align="right"></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_development.php#increasingdesire">Increasing Desirability</a></td>				
              </tr>
			  
			  <tr> 
                <td align="right"></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_development.php#hiwealth">Getting High Wealth Residents and Businesses</a></td>				
              </tr>
					
			<tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_development.php#skyscrapers">Getting Skyscrapers</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_development.php#demandotherways">Other Ways to Affect Demand</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_transportation.php#transhighways">Highways</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_development.php#zots">Explaining the Zots</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right">&nbsp;</td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_development.php#buildingdistress">Why Are My Buildings Distressed?</a></td>				
              </tr> 
			</table> 
			<br>
  <!-- End Tips & Tricks Section --> 
  
  <!-- Begin New Tips & Tricks Section -->
<table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr valign="bottom"> 
          <td width="43"><img src="../images/tipstricks/region_thm.gif" width="43" height="43" hspace="3" vspace="0" border="0"></td>
          <td width="194" colspan="2"><a href="tipstricks_region.php" class="Link"">Region</a></td>
        </tr>
        <tr> 
          <td></td>
          <td bgcolor="#000066" colspan="2"><img src="../images/spacer.gif" width="10" height="2"></td>
              </tr> 
			  
			  <tr> 
                <td align="right"></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_region.php#regionstrategy">Region Strategy</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right"></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_region.php#neighborconnections">Setting Up Neighbor Connections</a></td>				
              </tr> 
			  
			  <tr> 
                <td align="right"></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_region.php#citycooperative">Cooperative Cities</a></td>				
              </tr>
			  
			  <tr> 
                <td align="right"></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_region.php#neighbordeals">Neighbor Deals</a></td>				
              </tr>
			</table>
			<br> 
  <!-- End Tips & Tricks Section -->  

  
  <!-- Begin New Tips & Tricks Section -->
<table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr valign="bottom"> 
          <td width="43"><img src="../images/tipstricks/udriveit_thm.gif" width="43" height="43" hspace="3" vspace="0" border="0"></td>
          <td width="194" colspan="2"><a href="tipstricks_udriveit.php" class="Link">U-Drive It</a></td>
        </tr>
        <tr> 
          <td></td>
          <td bgcolor="#000066" colspan="2"><img src="../images/spacer.gif" width="10" height="2"></td>
              </tr>
              <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_udriveit.php#alarm">Why do I get false alarm messages when I click on a mission indicator?</a></td>				
              </tr>
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_udriveit.php#helicopter">My Helicopter does not take off</a></td>				
              </tr>
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_udriveit.php#reverse">My car does not want to go in reverse</a></td>				
              </tr>
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_udriveit.php#strikers">I threw money at the strikers in the mayor mission, but I can't seem to complete it successfully</a></td>				
              </tr>
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_udriveit.php#airmissions">Air missions that require cell coverage or go to a target building are too difficult to complete</a></td>				
              </tr>
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_udriveit.php#desirability">How do I check if my mayor rating and desirability has increase due to a successful completed mission</a></td>				
              </tr>
					
			<tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_udriveit.php#zoom6">I can't get to zoom 6</a></td>				
              </tr> 
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_udriveit.php#repetition">Can I earn more than one copy of the same reward if I do the same mission over and over?</a></td>				
              </tr> 
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_udriveit.php#earnrewards">Do I have to use U-DriveIt missions to earn rewards?</a></td>				
              </tr> 
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_udriveit.php#missionindicators">The mission indicators are always in my way while I build the city, how can I make them go away?</a></td>				
              </tr> 
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_udriveit.php#multiplemissions">How do I unlock rewards that require multiple missions?</a></td>				
              </tr> 
			  
			  <tr> 
                <td valign="top" align="center"><strong><font size="-2" color="#EF4C4C">NEW!</font></strong></td>
				<td valign="top"><img src="../images/tipstricks/bulletpoint.gif" alt="" width="23" height="14" border="0"></td>
				<td><a href="tipstricks_udriveit.php#bridgeboat">Why can't I drive my boat under the bridge? It looks like there is enough room, but whenever my boat gets near, it sinks</a></td>				
              </tr>
			</table>
			<br> 
  <!-- End Tips & Tricks Section -->

</table>
<p></p>
<p>&nbsp;</p>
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
						<img src="/images/nav/tipstricks_button_on.gif" width="65" height="39" border="0">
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
		<p>&nbsp;</p>
<p>&nbsp;</p>
