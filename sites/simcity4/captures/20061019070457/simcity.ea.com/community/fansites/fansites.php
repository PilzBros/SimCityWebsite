		<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
		
		<html>
		<head>
			<title>Fansites - SimCity.com</title>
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
										<td id="menuBar4_frame"><img src="/images/nav/community_background_on.gif" width="134" height="50"></td>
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
																		<form action="/community/fansites/fansites.php?" method="post">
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
												<td class="PageTitle">Fansites</td>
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
					
				Interested in seeing your fansite listed here? <a href="fansites.php?action=linkForm&category_id=0">Submit your fansite</a> if you're product registered and logged in. It's easy!
				
									<p>
					Have a question or issue for Maxis regarding your fansite? Use the <a href="fansites.php?action=contactForm">Contact Form</a> if you have a Maxis-approved fansite listing.
									
				<p>
				<table width="100%" border="0" cellspacing="0" cellpadding="0">
									<tr valign="top" bgcolor="#EDF3F0">
						<td><img src="../../images/fansites/icon_linkcat_open.gif" width="20" height="16" border="0" alt=""></td>
						<td width="100%" colspan="3">
							<b>SimCity 4</b> (103 active links)
												<br>
							See what the SimCity community is all about!												</td>
					</tr>
					<tr>
						<td colspan="4" height="5"></td>
					</tr>
													<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simtropolis.com" target="_blank">Simtropolis</a></b> by Dirk_Simtropolis																		<br>
										Simtropolis.com is a dedicated Simcity 4 resource site, with the largest online community of Simcity 4 fans.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simcitycentral.net/" target="_blank">SimCity Central</a></b>																		<br>
										Discussions, news, screenshots, these guys have everything!
																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.sc4ever.com" target="_blank">SimCity 4 Resource Center at SC4EVER.COM</a></b> by MayorWren																		<br>
										The premier source for SimCity news, information, files and discussion.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simcityweb.com" target="_blank">SimCityWeb.COM</a></b> by oxmox14																		<br>
										SimCityWeb.COM is a german SimCity 4 Site with Downloads, Screenshots, Tips &amp; Tricks, Cheats, News and a Forum.																			<br>
										<span class="Legal">Free site, in German</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.SimCity4.co.uk" target="_blank">www. SimCity4 .co.uk</a></b> by RobDowner																		<br>
										The First, Original &amp; Best UK SimCity 4 Fansite.
Not just cheats and downloads, but unique reviews and regular price updates. Featuring Rush Hour &amp; Deluxe sections too.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.teamb.tk" target="_blank">Links Cool Gamers</a></b> by Xenus1																		<br>
										Des news pour SimCity4 et Rush Hour.
les sceenshot des b?timents RCI???.
un top10 de la plus grande population de ville
et bien sur un forum avec un guide complet ;)																			<br>
										<span class="Legal">Free site, in French</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simmingworld.com" target="_blank">SimmingWorld.com</a></b> by stony480																		<br>
										SimmingWorld.com is the premiere site for all things Sim, putting an emphasis on 
community growth and cultivation. It features gigantic forums always full of colorful discussions, up-to-the-minute insightful news coverage, helpful FAQs and Guides, media ...																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://w1.193.telia.com/~u19311232/home.html" target="_blank">Gothia</a></b>																		<br>
										More than 600 buildings to download in all kinds of styles, also a large selection of custom props and details for those with a creative side.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://groups.msn.com/simcity4thegame" target="_blank">groups.msn.com/simcity4thegame</a></b> by ytic222																		<br>
										this website is for fans of simcity4 it includs cheats hints and downloads have fun																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://sanmadena.00freehost.com" target="_blank">San Madena Online City Pages</a></b> by Drummerboy7490																		<br>
										This site is a dedication to my city, San Madena. New pictures, descriptions, and articles.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.bbfree.com/devinsstuff" target="_blank">Devin's Stuff Website</a></b> by dev2004																		<br>
										I small community of SimCity fans and other game fans joined together and created Devin's Stuff Forums. I plan to have a full SC4 site running soon. I personally am a active member of SimTropolis																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.geocities.com/sim_nation2004" target="_blank">SimNation</a></b> by Comptech52																		<br>
										SimNation is a site dedicated to our school's participation in the future city competition.  SimNation was created as a stage for our cities at the competition to carry more realism.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.sim-welt.de" target="_blank">Sim-Welt</a></b> by christoph_999																		<br>
										SIM-WELT ist eine SimCity 4 Seite mit Screenshots, Tipps &amp; Tricks, Cheats, Gebaeudebeschreibungen und zuk?nftig Downloads.																			<br>
										<span class="Legal">Free site, in German</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://simcity.yxsoftware.com/forums" target="_blank">The SimCity Place</a></b> by Yuxi5000																		<br>
										A discussion forum for SimCity 4, 3000, and 2000.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.freewebs.com/cburg/index.htm" target="_blank">Simcity  Region</a></b> by FastWar																		<br>
										A Fansite that has a city Journal, screenshots, information on the game, cheats and tips. Also we have an excellent fourm community. Check us Out!																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://sc4.mjb91.com" target="_blank">The SimSuburbs</a></b> by dominohobbes																		<br>
										A SimCity fansite for all versions with cheats, tips, friendly admins, an exchange, and GREAT phpBB forums. Ad-free!!!																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simcityempire.com" target="_blank">SimCity Empire</a></b> by Sir_Ninto																		<br>
										SimCity Empire is a SimCity fansite with screenshots, cheats, forums, a comprehensive tips section, downloads and more.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.urbanplanet.org/forums/index.php?showforum=25" target="_blank">UrbanPlanet.org</a></b> by metroboi5																		<br>
										UrbanPlanet devoted to the World's Cities, Urban Issues, Transportation, Politics, Infrastructure, and anything having to do with the Urban Environment. And of course, SimCity!																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://simspognon.free.fr/" target="_blank">SimsPognon by Teddy Montana & Kayo</a></b> by simspognon																		<br>
										Bonjour,
Site sur Sim City 4, Rush Hour, Les Sims et Les Sims 2.
Telechargements, astuces, solutions, image in?te, codes ainsi qu'un forum, un chat pour venir se detendre et parler de Sims City.
Par Teddy Montana &amp; Kayo																			<br>
										<span class="Legal">Free site, in French</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.freewebs.com/my_sim_city_site/" target="_blank">My Sim City 4 Site</a></b> by karammf																		<br>
										This site was made to help Sim City 4 fans with tips and hints and also news about my region of chicago.  The site also includes links to other fine SC$4 sites																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://simsrock.012webpages.com" target="_blank">Sims Rock</a></b> by tardisman																		<br>
										Welcome to Rockabilly. My first attempt at building a region.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.freewebs.com/communitychest" target="_blank">CommunityChest</a></b> by cardinal34																		<br>
										CommunityChest is premature. Currently it houses a chat room, a users area, and a City Hall of Fame, where users can submit their created citites to be shown off on the website!																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://groups.msn.com/simcity4helponrushhour/index.msnw" target="_blank">Sim City 4 Help On Rush Hour</a></b> by Drummerboy7490																		<br>
										Help forums and pictures of Rush Hour!!! It is based at MSN Groups. IN DESPERATE NEED OF MEMBERS!!! Free to join, you need a .NET Passport (Free as well). Press JOIN NOW on the main page!!																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://simcityworld.free.fr" target="_blank">simcityworld</a></b> by whitescitys2																		<br>
										Un site sympa pour les d?tant comme pour les plus experiment?..																			<br>
										<span class="Legal">Free site, in French</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simcitybrasil.com.br" target="_blank">Simcity Brasil</a></b> by suico																		<br>
										A comunidade brasileira de jogadores de simcity, monumentos e mapas nacionais. Em portugues apenas, conteudo de qualidade, tutoriais, foruns. Seja voce tambem um dos membros. E tudo de graca!																			<br>
										<span class="Legal">Free site, in Portuguese</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simcityguide.0catch.com" target="_blank">SimCity Guide</a></b> by pfs13189																		<br>
										A small online guide to SimCity 4, icluding cheats, a guide to building a new city, and screenshots. Please feel free to visit.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.spynets.com/cheats/details.php?ID=699" target="_blank">Sim City 4 Cheats</a></b> by CPUTERMAN85																		<br>
										I was browsing the net, when I found this page. Thought i would submit it.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.spengessimcity4.bravehost.com" target="_blank">Spenge's Sim City 4</a></b> by spenge																		<br>
										On this site you will find news and info, cheats, screenshots and more.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simaholic.com" target="_blank">Simaholic.com</a></b> by wagz0627																		<br>
										Five years running, featuring original cities and buildings for Sim City 2000, 3000 and now a look at Sim City 4 regions and soon buildings.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://ca.groups.yahoo.com/group/SimCity_Central/" target="_blank">SimCity_Central</a></b> by angelreaper																		<br>
										For fans of SC4, share ideas/tips/cheats and more in friendly group. Not many downloads yet but we hope to offer more																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.ericprovost.net/simchroniques/" target="_blank">SimChroniques</a></b> by simericp																		<br>
										Petit espace personnel sur lequel je presente mes opinions sur certains aspects du jeu, certaines de mes strategies et une visite guidee de mes villes.																			<br>
										<span class="Legal">Free site, in French</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simcitysphere.com" target="_blank">SimCitySphere</a></b> by flamesrock28																		<br>
										SimCitySphere is a dynamic and fun resource site with a SCORE of multiplayer region games to be found. Download maps, utilities and more!																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.sc4.m91.co.uk" target="_blank">Matthew's Sim City 4 Site</a></b> by scanniaman																		<br>
										Matthew's Sim city 4 Site. has cheats downloads, and lots more! coming soon is the new designed site!																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simcity4.nl" target="_blank">simcity4.nl</a></b> by pmlkjn																		<br>
										We are the officiel dutch site. 
Wij zijn de officieele nederlandstalige site																			<br>
										<span class="Legal">Free site, in Dutch</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://skyscrapercity.com/forumdisplay.php?s=&forumid=298" target="_blank">SkyscraperCity</a></b> by UrbanCharlotte																		<br>
										This is a Sim City forum which caters to members of the largest skyscraper forum in the world.  Discuss Sim City related topics, rate your cities, and get ideas for skyscrapers from our extensive building database of the world?s tallest buildings.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://simcitytalk.proboards28.com/" target="_blank">Sim City Talk</a></b> by City_Builder04																		<br>
										Discuss Sim City.  Exchange hints, cheats, and city building strategies with others.  Show off your cities. Rate others' Sim Cities and let others rate yours.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.sim-city-4.tk" target="_blank">Simcity 4 Nederlandse site</a></b> by hoilucky																		<br>
										Hier een Nederlandse site over simcity 4. Hier is vanalles tevinden van nieuws tot downloads. En voor vragen of problemen kun je op het forum terecht.																			<br>
										<span class="Legal">Free site, in Dutch</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://groups.yahoo.com/group/SimCity4Fansite/" target="_blank">SimCity 4 Fansite Deluxe</a></b> by chasemiles																		<br>
										This site has BAT and lot downloads, it has a contact book so people can contact you. We have land for sale(room for any members-actually free). I have a calendar for birthdays, events like Sim City Daty, and other events. We have a chat room. The site has...																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://xworld.s7.xrea.com/" target="_blank">CityX</a></b> by __sr__																		<br>
										This site has high quality contents and a cool design.There are interesting Tips &amp; Tricks, a building exchange, a map exchange, Mod&amp;Lot exchange,etc.																			<br>
										<span class="Legal">Free site, in Japanese</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.sc4.zzn.com/" target="_blank">The "unofficial SimCity 4 email service".</a></b> by cammo2002																		<br>
										Ever wanted to have &quot;sc4&quot; in your email address? well this is the place to get it (this service was created when hotmail.com blocked emails from @simtropolis.com addresses.)																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://simcity4rh.narod.ru" target="_blank">playground2</a></b> by SergeyXXX																		<br>
										SimCity4 Rush Hour																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.metropolis.0catch.com" target="_blank">Greater Metropolis: A Tourist guide to Greater Metropolis.</a></b> by didipi																		<br>
										This site is about my planned Rush Region, Metropolis. I also have some great pics of MayorVieira's Nairobi region, and some pictures of my old sim city 3000 Unlimited cities.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://simsextremos.com" target="_blank">Sims Extremos . com (SIM Games)</a></b> by simsextremos																		<br>
										Sims Extremos is a 100% free site. You will find the last news of the moment. We spotlight SIM Games and Maxis things, like the history of Maxis, photos of the place. And also, here you can finds lot of information, downloads (lots, cities, regions) and th...																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.spiele-forum.com" target="_blank">Die site f?r Spieler</a></b> by Joego20																		<br>
										MP f?r Simcity?
Kommt zu Spiele-Forum.com																			<br>
										<span class="Legal">Free site, in German</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.inSims.de" target="_blank">inSims.de by ingame</a></b> by Myrko																		<br>
										inSims.de is an extensive german website for Sim City and The Sims as well. There is - and will be even more i the future - a huge number of articles regarding the 2 games, for instance daily news, strategies, downloads, fun-articles, regulary hold contest...																			<br>
										<span class="Legal">Free site, in German</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.capitalsim.tk" target="_blank">Capital Sim</a></b> by Xico07																		<br>
										All on the world sim / Todo sobre el mundo Sim																			<br>
										<span class="Legal">Free site, in Spanish</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://simcity4.ez.ro" target="_blank">Simcity4.ez.ro</a></b> by donit44																		<br>
										Many Simcity4 &amp; Rush Hour Users Can Get A Lot of Data~
For example, patches, lots, landmarks, tips, maps, wallpapers, etc.
The Best FanSite In Korea~
??? O?? ?????? ??? ????a????
??? ??? ????? ????? ???????^_^																			<br>
										<span class="Legal">Subscription site, in Korean</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.luniversims.com" target="_blank">Luniversims</a></b> by bouckie																		<br>
										Des t?l?chargements, aides/tutorial, codes, astuces, news, forums, images, exclus, concours... sur Sim City, Les Sims et Les Sims !																			<br>
										<span class="Legal">Free site, in French</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.sims-family.net/sc4" target="_blank">Scruffaluffa County</a></b> by Poobaloo																		<br>
										&quot;A happy place to live and breed!&quot;  Welcome to Scruffaluffa County, and capitol city Shellaccamus - led by none other than Scruffy and Shellac Sims.  :)																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://msc4.com" target="_blank">MSC4.com, The Simcity 4 images fans site</a></b> by Prmbr7																		<br>
										Welcome, more then 250 images of SimCity 4, forums discussing, download region, city and more...																			<br>
										<span class="Legal">Free site, in French</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simcity4everyone.tk" target="_blank">Sim City 4 Everyone</a></b> by jamesbondz																		<br>
										Sim City 4 downloads, message boards, and more.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.freewebs.com/simcityworld" target="_blank">SimCity World</a></b> by prznhobo																		<br>
										This is the site for recent news and updates. We have downloads and other features. SimCity World is the winner of the official Golden Web Awards for 2003-2004.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://groups.msn.com/Simcity4NL" target="_blank">Simcity 4 NL</a></b> by Whitney1967																		<br>
										Nederlands forum voor het populaire spel Simcity 4 &amp; Rush Hour																			<br>
										<span class="Legal">Free site, in Dutch</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.angelfire.com/games5/simcity4land" target="_blank">SimCity4land</a></b> by ganja1110																		<br>
										Updated City Journal site.  Added new city, message board, and lots of new pictures																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://simulationcity.tripod.com" target="_blank">Simulation City By Jamesbondz</a></b> by jamesbondz																		<br>
										This website has info and other things related to Sim City 4 and it's expansion pack, Rush Hour.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simcity4.net" target="_blank">Sim city 4.net</a></b> by chunkymon24																		<br>
										A huge selection of all sim related topics																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simcityexpress.cjb.net/" target="_blank">SimCity Express</a></b> by Armageddon13																		<br>
										This site has everyhting related to SimCity. Forums, screenshots, reviews, cheats etc.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simcitycapital.nl.tt/" target="_blank">SimCity Capital</a></b> by rAmBoVn																		<br>
										Alles over SimCity 2000, 3000 en SimCity 4. Downloads, info, cheats, forum enzovoort!!!																			<br>
										<span class="Legal">Free site, in Dutch</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://members.rogers.com/ed_diaz/Arecibo%20Plaza/index.html" target="_blank">Gavindale City, AW</a></b> by ed_diaz																		<br>
										Come visit Arecibo Plaza, largest commercial district in Gavindale City, AW. While there, stop by CrystalWaters Beach and take a relaxing walk down one of Gavindale's most breath taking beaches. Have fun and enjoy.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simmingworld.com" target="_blank">SimmingWorld.com</a></b> by stony480																		<br>
										SimmingWorld.com is the premiere site for all things Sim, putting an emphasis on community growth and cultivation. The site features gigantic forums, insightful news commentary, helpful FAQs, in-depth game info, downloads, and much more! If you play and lo...																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://homepage2.nifty.com/kamurai/simcity/" target="_blank">SIM CITY FORCE</a></b> by kamuraitao																		<br>
										The Japanese SimCity4 site.
Elementary knowledge, details data are reviewed, and there are contents that interesting ScreenShots, Etc.
And, the latest news of SimCity is being renewed at any time, too.
(sorry.japanese onry)																			<br>
										<span class="Legal">Free site, in Japanese</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://groups.msn.com/SimCity4HELP" target="_blank">Sim City 4 Help</a></b> by nostrilface																		<br>
										Lively discussion forums and a great source for help in this great game.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://groups.msn.com/SimCity4HELP" target="_blank">Sim City4 Help</a></b> by nostrilface																		<br>
										Lively Forums and help for poor lost souls, Walkthroughs on how to make your City profitable, Lots of advice, If you can help others out you are more than welcome.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.i-punto.com/simnation" target="_blank">SimNation</a></b> by PotisSimCity																		<br>
										Features images of the selfmade SimNation region, presenting images from all it's cities. As a special highlight there is one poster sized city image composed of more than 70 single images, taken from a mid sized region city.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.SimCity4.co.uk" target="_blank">www.SimCity4.co.uk</a></b> by RobDowner																		<br>
										The original &amp; best resource site for the avid UK gamer. Featuring guides, faq's, cheats and downloads, not to mention exclusive and in-depth reviews on everything SimCity. Also offering a personalised troubleshooting service, we will endeavour to help...																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simsational.co.uk/" target="_blank">SimSational Sim Games</a></b> by CDJ543210																		<br>
										SimSational Sim Games is a top place to find all your up to date SimCity 4, The Sims, TS Console, SimGolf and SimCoaster news, aswell as downloads for each game and forums. If you want a site dedicated to Maxis games, start here!																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://home.arcor.de/malu/index.htm" target="_blank">Hugh collection Buildings and Scenes</a></b> by Captn_Kirk																		<br>
										It's a hugh collection of pictures with buildings and objects from the game. All buildings have a little description. You can see a set of landmarks ans some special cities. There is a special area with funnny picturs. You can find  it in &quot;Lustiges&qu																			<br>
										<span class="Legal">Free site, in German</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simcity4rules.tk" target="_blank">Simcity 4 Rules</a></b> by gouber2																		<br>
										Lots of tables and charts of numbers that are helpful in Simcity 4. Also cheats, downloads, and news. Come visit! Always growing! Peace Out!																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.485group.com/sc4/vicivitas/screenshot.php" target="_blank">Vicivitas Online Pages</a></b> by paletexan																		<br>
										Screenshots and development articles that document the growth and development of this stunning metropolis. (From the same Mayor that developed Carthage)																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.jadshome.nildram.co.uk" target="_blank">SCRegion region generator</a></b> by JADsHome																		<br>
										A program to generate a random region landscape of any size.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.sims-net.com" target="_blank">www.sims-net.com - The german Source for SimCity</a></b> by DSLSPEED2																		<br>
										All about SimCity 4 and SimCity 3000. Best Downloads, tricks, community and cheats!																			<br>
										<span class="Legal">Free site, in German</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.485group.com/sc4/index.php" target="_blank">Carthage - - Sim City 4 by paletexan</a></b> by 702Mojo																		<br>
										The city was built in an effort to utilize the new features of Simcity4 to create a realistic city. I created major roads that radiate throughout the region from a central area (downtown). I tried to zone realistically following real world planning guideli...																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://simcity4.126.com" target="_blank">Freshgirl</a></b> by jimmlai																		<br>
										A SimCity Fansite in China. The content mainly about simcity3000 &amp; simcity4 include cheats, tutorial, downloads, and so on.																			<br>
										<span class="Legal">Free site, in Simplified Chinese</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://simsite4.com" target="_blank">SimSite4</a></b> by The_Pegasus																		<br>
										SimSite4... the New site for fans with a Sense of Humor. Home to the popular SC4 Weirdness &amp; Oddities Forum, the site's focus on the 'Lighter Side' of SC4 and life in general is sure to amuse everyone.

Message Forums, On-LIne Games, Live Chat, Downl...																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.clanplaid.net/~carch/fun/" target="_blank">_/\ C's Site o' Fun!</a></b> by CarchCP																		<br>
										What started as an image hosting solution for SimCity Central users has expanded into a full-blown file host for regions, cities and terrain images.

When SimCity Central went down for a couple days, I was hurting from forum withdrawal so bad, I also add...																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://geocities.com/dennisneva" target="_blank">Sim Metropolis</a></b> by neva3716																		<br>
										A new up and coming site if you would like to help out visit our site!																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.rebel13.com/SimCity/Home.html" target="_blank">Rebel 13's Sim City Site</a></b> by wyoming_cowboy																		<br>
										The #1 place to go to get regions!																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.toutsimcity.com/" target="_blank">ToutSimcity</a></b> by lauville																		<br>
										Site francophone enti&amp;eagrve;rement consacr&amp;eacute; &amp;agrave; SimCity 4 : news, astuces, conseils, t&amp;eacute;l&amp;eacute;chargements, forum dynamique...																			<br>
										<span class="Legal">Free site, in French</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://sims.nucleardays.com" target="_blank">Nuclear Powered Sims</a></b> by NuclearSims																		<br>
										SimCity 4 news, information and downloads - free fan site hosting																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simcity4.net/forum" target="_blank">SimCity 4 Discussion</a></b> by SC4Network																		<br>
										Great message board where you can get help and talk about your best cities and creations.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.videogamingforums.com/forums/forumdisplay.php?forumid=55" target="_blank">Video Gaming Forums - SimCity 4 Forums</a></b> by videogamingforums2																		<br>
										Forums site to discuss everything about SimCity 4. Get help from other users, share tips and tricks, and more!																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://sc4fans.hyperboards2.com/" target="_blank">SimCity 4 Fans</a></b> by Jocanadaca																		<br>
										This is one part of a three part web experience I am putting together.  Here you can chat and ask other people for advice/tips/tricks or even some cheats!  Come have fun!																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www3.sympatico.ca/ddngiard/simcity4/" target="_blank">Speedofusb - SIMCITY 4</a></b> by speedofusb																		<br>
										All you need for the new exiting Simcity 4! Screenshots, Files, News, Cheats and MORE!																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.thesimnet.com" target="_blank">The SIM Net</a></b> by thesimnet																		<br>
										Todo sobre SimCity 4 en Espaqol. Descargate ciudades espaqolas, bajate edificios espaqoles! Habla con fsrofos como tz en nuestro foro...																			<br>
										<span class="Legal">Free site, in Spanish</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simarchitect.com" target="_blank">SimArchitect</a></b> by Peshi500																		<br>
										SimCity 4 Landmarks ,Tips/Advice and Links. Also includes free services such as e-mail and SimCity 3000/Unlimited downloads.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simcityfour.cjb.com" target="_blank">SimCity 4: Information Centre</a></b> by bigbrother_2001uk																		<br>
										SimCity 4: Information Centre, provides information on the buildings and disasters of SimCity 4, and the commentary of a newly built City. It also provides links to Reviews, Places to Buy and Screenshots of SimCity 4, constantly being updated.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.geocities.com/cimcity4_2" target="_blank">SimDaily</a></b> by The_Game_Master110																		<br>
										A great site for downloads en more																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.geocities.com/sim_master20032003/home.html?1044125690891" target="_blank">SimCity4 General</a></b> by mr_slick2003																		<br>
										a new simcity 4 fan site with the latest news and downloads																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://sbenj.free.fr/SimCity4/" target="_blank">Astuces@SimCity4</a></b> by sbenj																		<br>
										Actualites, tips, astuces, aide, forums pour mieux apprivoiser vos villes																			<br>
										<span class="Legal">Free site, in French</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://simcity4.fansite.tripod.com/" target="_blank">CP2K2's Fansite</a></b> by MOgaard																		<br>
										Mostly viewer participation...some tips and tricks...still a growing site but not totally useless.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simcity.net" target="_blank">Sim City Net</a></b> by Geeksterman																		<br>
										Come chat on the forums of simcity.net with friendly users. Need help, we got your problem solved.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.loadedinc.com/forum/forumdisplay.php?s=&forumid=7" target="_blank">Loadedinc.com Simcity4 forum</a></b> by TheBBG																		<br>
										A forum for all your questions, it's brand new but a lot is already in the making: Files, Regions, Cities, Guides, FAQs, Hints&amp;Tips. Join us to expand your and our knowledge.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.geocities.com/timville_city" target="_blank">City of Timville Online</a></b> by timcity3001																		<br>
										A SimCity 4 City with its own City! Visit the Departments and learn how they run. Pick up some great tips in this innovative website																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simcity4.net" target="_blank">The SimCity 4 Network</a></b> by SC4Network																		<br>
										Regions, Cities, Cheats, Forums, Patches and tons of other things you could ever need for SimCity 4																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simcity4.ht.st" target="_blank">::SimCity4::</a></b> by zone51_seb																		<br>
										Tout pour sim city 4, telechargements, imprime ecran, astuces, trucs, solutions, codes, aides news, patch etc... La communaute francophone de sim city 4.																			<br>
										<span class="Legal">Free site, in French</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.sim-city-4.tk/" target="_blank">Dutch Simcity 4 Webside</a></b> by NL_Ackbar																		<br>
										<span class="Legal">Free site, in Dutch</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simplanet.de" target="_blank">SimPlanet</a></b> by zymoticspade																		<br>
										We are on the biggest European fansites that deal with all SimGames, yet we focus on SimCity 4 and The Sims. A large download database as well as infos, tipps etc. can be found. In addition to that we have a forum.																			<br>
										<span class="Legal">Free site, in German</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.extremesims.com/" target="_blank">ExtremeSIMS</a></b> by ExtremeSIMS2																		<br>
										A site covering all sim news, with forums and downloads. Help us build this community!																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simglobal.net" target="_blank">SimGlobal</a></b> by SimGlobal																		<br>
										SimGlobal is one of the best sites available on the internet dealing with SimCity 4 and many other Maxis games. SimGlobal is now back up after an extended server downtime.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://sims.ingame.de/" target="_blank">SimulationCity.de</a></b> by TCAMde																		<br>
										All about SimCity 1-4: News, Infos, Downloads and also a great Community.																			<br>
										<span class="Legal">Free site, in German</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.managementsims.co.uk" target="_blank">ManagementSims.co.uk</a></b> by mlinsell																		<br>
										UK site aimed at fans of management simulation games.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simcityonline.co.uk" target="_blank">Sim City Online</a></b> by bussterj																		<br>
										Everything you need for your SimCity! Regions, Cities, Wallpapers, and anything else we can throw at ya.																			<br>
										<span class="Legal">Free site, in English</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
																<tr valign="top">
									<td></td>
									<td><img src="../../images/fansites/icon_link.gif" width="20" height="16" border="0" alt="a"></td>
									<td>
										<b><a href="http://www.simszone.de" target="_blank">SimsZone</a></b> by RobertWille																		<br>
										The biggest and most visited Fanpage in the German speaking area. Top news, articles, tips &amp; tricks, downloads and lot of more.																			<br>
										<span class="Legal">Free site, in German</span>
									</td>
									<td align="right">
																	</td>
								</tr>
								<tr>
									<td colspan="4" height="5"></td>
								</tr>
													<tr>
						<td colspan="3" height="8"></td>
					</tr>
									</table>
				
				<p>
				<span class="Legal">
				The views expressed in the linked sites are the views of the respective owners of each site, and do not necessarily express the views of Electronic Arts, its wholly-owned subsidiaries or Licensors. Electronic Arts does not endorse and is not responsible for content on third party sites, including fansites.
				
				<p>
				<b>Creating Fansites</b><br>
				We love it when fans create personal websites devoted our games, but any and all use of our assets is strictly subject to the terms of our Fansite and End User Tool License, without exception.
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
						<img src="/images/nav/community_button_on.gif" width="65" height="39" border="0">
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
		