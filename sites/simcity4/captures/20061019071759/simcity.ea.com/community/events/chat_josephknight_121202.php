		<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
		
		<html>
		<head>
			<title>Chat Archive - SimCity.com</title>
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
																		<form action="/community/events/chat_josephknight_121202.php?" method="post">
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
												<td class="PageTitle">Chat Archive</td>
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
                     <td>
						<span class="normal">
												<p>maxisdevinoch {public msg} Howdy everyone! Welcome to our latest in the series of chat events with members of the SimCity 4 team!</p>

<p>maxisdevinoch {public msg} With us today is Joseph Knight, designer on SimCity 4, and he's here to talk about rewards, although he'll also field some additional topics as we go! Say hello to your fans, Joseph!
</p>
<p>maxisjoseph {public msg} Hello, SimCity fans!</p>

<p>maxisjoseph {action}  bows gracefully.</p>

<p>maxisjoseph {action}  bows gracefully.</p>

 <p>maxisdevinoch {public msg} Keep those questions coming and we'll see if we can get through as many of them as we can!</p>

  <p><strong>sam_lawrence {question presented} There seems to be alot of talk about the new rewards system in SimCity 4, what sets it apart from the system used in SC3000?</strong><br>
  maxisjoseph {public msg} A good opening question!...<br>
  maxisjoseph {public msg} SC3K had what  I consider a very modest rewards "system"....<br>
  maxisjoseph {public msg} As your city's population grew, you'd be presented with a series of special buildings...<br>
  maxisjoseph {public msg} It was all very "linear" and predictable....<br>
  maxisjoseph {public msg} SC4 is greatly expanded into a full-fledged, multi-dimensional game...<br>
  maxisjoseph {public msg} ...with a whole lot of different kinds of "rewards" you can get.<br>
  maxisjoseph {public msg} SC4 gives you goals, milestones, surprises, choices....<br>
  maxisjoseph {public msg} ...all to help you create a range of specifically specialized cities.</p>


<p><strong>1337smurf {question presented} What types of awards can we expect to see?</strong><br>
  maxisjoseph {public msg} In keeping with the SimCity tradition, there are of course those that reward you for city progress....<br>
  maxisjoseph {public msg} But more than just population, they may also factor in Mayor Rating, or the number of parks you have, or the amount of a certain industry you have....<br>
  maxisjoseph {public msg} We tried to tailor the "triggers" for each reward individually to what made sense for the reward...<br>
  maxisjoseph {public msg} and to what made sense from a game play perspective....<br>
  maxisjoseph {public msg} Those are "Reward" rewards...<br>
  maxisjoseph {public msg} Then there are other things that are perhaps more mundane...<br>
  maxisjoseph {public msg} but are nevertheless "triggered" by game milestones....<br>
  maxisjoseph {public msg} as a way of marking progress<br>
  maxisjoseph {public msg} These you don't necessarily "strive for" as instead are given a choice about....<br>
  maxisjoseph {public msg} Including Houses of Worship, Cemeteries, and Private Schools...<br>
  maxisjoseph {public msg} "you may be the kind of player who doesn't like cemeteries (for some reason) and so instead of developing with the rest of the RCI...<br>
  maxisjoseph {public msg} and instead of being a city-funded civic structure....<br>
  maxisjoseph {public msg} we had the city "request" cemeteries and certain population levels.<br>
  maxisjoseph {public msg} The business deals are also a form of reward, by the way....<br>
  maxisjoseph {public msg} ...but they are a "reward" for getting your city in financial trouble.<br>
  maxisjoseph {public msg} And where some of the rewards cost you to plop and to maintain, the business deals do the reverse - bringing in money...<br>
  maxisjoseph {public msg} beyond that, they use the same general mechanisms.</p>


<p><strong>sam_lawrence {question presented} What are some of the more important Rewards?</strong><br>
  maxisjoseph {public msg} That really depends on what you consider important - to each his/her own!...<br>
  maxisjoseph {public msg} We have a few that we've reserved for much more advanced cities, such as Stock Exchange, Opera House, and Major League Stadium...<br>
  maxisjoseph {public msg} ...so if a large city is important to you, then these are for you...<br>
  maxisjoseph {public msg} If you are more into the humanities there is the University...<br>
  maxisjoseph {public msg} If you are into the environment, there is the Zoo...<br>
  maxisjoseph {public msg} Some other "high level" rewards include a movie studio and the a sci-fi hydrogen power plant.</p>
  
  
<p><strong>  directorjosh {question presented} are there rewards for achieving a certain status, such as having the highest education status in the game (compared to competiting cities)</strong><br>
  maxisjoseph {public msg} Sort of yes, sort of no....<br>
  maxisjoseph {public msg} We have a range of simulation variables to choose from to trigger a reward...<br>
  maxisjoseph {public msg} ...and so we set aside some to be triggered if you get particularly high in education, for example....<br>
  maxisjoseph {public msg} ...but we don't yet have any rewards that are "exclusive" to the region...<br>
  maxisjoseph {public msg} That is, every city in your region could *potentially" get any reward...<br>
  maxisjoseph {public msg} But because the region game will likely result in cities specializing in R, or C, or I...<br>
  maxisjoseph {public msg} ...then you can expect the R cities to get some rewards, the C cities to get others, etc.</p>
  
  
  <p><strong>red_falcon13 {question presented} can you have more than one stadium in a city at one time?</strong><br>
  maxisjoseph {public msg} Again, yes and no...<br>
  maxisjoseph {public msg} There are a three different stadiums in SC4....<br>
  maxisjoseph {public msg} The smallest is a community ball field, which isn't a reward, and you can plop as many of those as you wish....<br>
  maxisjoseph {public msg} ...If you plop enough of those (or tennis courts, or basketball courts in your parks), then you might get a minor league stadium reward...<br>
  maxisjoseph {public msg} suitable to a small but emerging city....<br>
  maxisjoseph {public msg} You'll get only one of those per city, but if you continue to grow that city to be large...<br>
  maxisjoseph {public msg} then you might get the major league stadium, which looks REALLY cool - especially at night....<br>
  maxisjoseph {public msg} ...and you get only one of those per city as well.   Most, but not all, rewards will allow only one per city.</p>


  <p><strong>clgilson {question presented} will some power plants or utilities be rewards?</strong><br>
  maxisjoseph {public msg} We went back and forth on this one for a while during the development of SC4....<br>
  maxisjoseph {public msg} Our first inclination was to say no, that they would be available from teh start, but at a really steep cost...<br>
  maxisjoseph {public msg} ...but after playing the game for a while, it started to make sense to reserve a few of the really high-end power plants as rewards....<br>
  maxisjoseph {public msg} Unlike in SC3K, which unlocked power plants with the year....<br>
  maxisjoseph {public msg} in SC4 you must develop your city to certain thresholds - of population and of power demand (and for the solar plant, residential wealth)...<br>
  maxisjoseph {public msg} to unlock them.   So, if you've developed your region so one city in particular is the power dynamo...<br>
  maxisjoseph {public msg} ... with deals selling power to a lot of other cities, only then would you likely get the hydrogen plant reward.  We didn't want to make them all too easy!!!</p>



<p><strong>sam_lawrence {question presented} The Casino would be a "Nimby" object to Residential, but could it safely be placed within a Commertial zone without complaint?</strong><br>
  maxisjoseph {public msg} Short answer: yes...<br>
  maxisjoseph {public msg} The Casino is a business deal, as it was in SC3K, but it's really not all that bad...<br>
  maxisjoseph {public msg} (compared to the toxic waste dump, for example).  It doesn't provide as much income as the nastier business deals, and so the negatives aren't all that bad....<br>
  maxisjoseph {public msg} And as you suggested, it can actually benefit local commercial development...<br>
  maxisjoseph {public msg} ...but there's no escaping the extra crime that radiates from it....<br>
  maxisjoseph {public msg} The whole rewards system we've developed is pretty open-ended, so that we can pick and chose a wide range of things to assign to them....<br>
  maxisjoseph {public msg} Just about any simulation layer can be affected locally by a reward to any degree, so this bodes well for future plug-ins ;-)</p>



  <p><strong>swedenac {question presented} In what way are rewards being offered to a player, other than shaped as a building - or a Landmark, if at all?</strong><br>
  maxisjoseph {public msg} Hi, SAC...<br>
  maxisjoseph {public msg} It really makes the most sense to present rewards in a tangible form, such as a building...<br>
  maxisjoseph {public msg} We can attach other effects to the building - which may be the real benefit of the reward (moreso than the structure itself)...<br>
  maxisjoseph {public msg} but by embedding the value in a structure, we give the player the physical control - whether to accept or reject it and then where to place it....<br>
  maxisjoseph {public msg} All rewards are announce through the City Planner advisor, who's messages are also transmitted via the news ticker...<br>
  maxisjoseph {public msg} ..and all the business deals are announced through the Finance advisor.<br>
  maxisjoseph {public msg} But even if you never look at those messages, they will also simply become available in the menu when triggered....<br>
  maxisjoseph {public msg} Finally, for those who might ask, one a reward is earned the game will NOT take it away from you if you've regressed your city for some reason.</p>


<p><strong>bushwacker_q {question presented} how would you move a reward or can you at all?</strong><br>
  maxisjoseph {public msg} We talked about his possiblity, because in some ways rewards are like the furniture in The Sims...<br>
  maxisjoseph {public msg} You buy them and they have effects on your city, but in the Sims you can always rearrange the furniture...<br>
  maxisjoseph {public msg} ...We decided that just didn't make sense in SimCity, so no you can just pick on up and move it....<br>
  maxisjoseph {public msg} However, you can always demolish a reward (often for an extra cost) and you will get the reward available on the menu again to place again (for a price, yet again).<br>
  maxisjoseph {public msg} It could get pretty expensive!</p>
  
  
<p><strong>directorjosh {question presented} What sort of new goodies comes with the SimCIty 4 rewards system?</strong><br>
  maxisjoseph {public msg} One of the coolest things about the rewards in SC4 are the effects they create...<br>
  maxisjoseph {public msg} They are no longer just inert buildings that just sit there generating effects on simulation layers...<br>
  maxisjoseph {public msg} This time around, we've loaded them up with special effects - special animations unique to each one...<br>
  maxisjoseph {public msg} So the stadiums have games occuring seasonally...<br>
  maxisjoseph {public msg} The Houses of Worship gets wedding parties in June...<br>
  maxisjoseph {public msg} The Missile Testing Range has the occasional missile test (of course)...<br>
  maxisjoseph {public msg} These all add up to make the SimCity experience a whole lot richer and more engaging...<br>
  maxisjoseph {public msg} You'll want to play at slower speeds just to be able to catch these sorts of goings-on.</p>


  <p><strong>whelan45 {question presented} will there be any agriculture rewards</strong><br>
  maxisjoseph {public msg} In fact there are....<br>
  maxisjoseph {public msg} Because the triggers can measure any sort of condition in your city...<br>
  maxisjoseph {public msg} ...We decided to have the farm population trigger a couple..<br>
  maxisjoseph {public msg} ...One is a farmer's market, for the farmers to bring their fresh produce to the city-dwellers...<br>
  maxisjoseph {public msg} ...and another is the State Fair, for when you've managed to develop a pretty good sized little city in the midst of your farm land....<br>
  maxisjoseph {public msg} We wanted to reward players for creating a range of types of cities, and and agriculture city is just as worthy of reward as a major metropolis!</p>


<p><strong>1337smurf {question presented} Will all the rewards have a price tag attached?</strong><br>
  maxisjoseph {public msg} Some will cost you to plop and to maintain monthly, some will cost nothing to plop but something to maintain....<br>
  maxisjoseph {public msg} some won't cost anything to plop or maintain, and some will provide you with money on a montly basis (business deals).<br>
  maxisjoseph {public msg} We really have a lot of flexibilty, as I said, and we tried to provide you with a good range of options.</p>



<p><strong>ahunterm {question presented} Are there military based rewards?</strong><br>
  maxisjoseph {public msg} We borrowed a number of ideas for rewards from SC3K...<br>
  maxisjoseph {public msg} and the army base is one of them.   That's in there...<br>
  maxisjoseph {public msg} Also, as long as you asked, we've put together an Air Force Base reward...<br>
  maxisjoseph {public msg} ...but it doesn't come with the game. It's part of a special pre-order program we've arranged with certain retailers....<br>
  maxisjoseph {public msg} The AFB comes with periodic air shows with jets flying in formation - really cool!</p>



<p><strong>stepheng {question presented} The "mayor statue" award is clearly a male in one of the screenshots, will there be a choice to place a "female" statue?</strong><br>
  maxisjoseph {public msg} Very thoughtul question!<br>
  maxisjoseph {public msg} In fact you will have a choice between a male statue or a female statue...<br>
  maxisjoseph {public msg} We had to go the extra mile to make this choice possible, but it was worth it....<br>
  maxisjoseph {public msg} ...but when you've earned a particular statue and plopped one of one gender...<br>
  maxisjoseph {public msg} you won't be able to plop the one of the other gender - sorry!<br>
  maxisjoseph {public msg} ...but if you earn a later statue (there are several progressively larger), then you have the option to choose the other gender (if you're feeling confused :-).<br>
  maxisdevinoch {public msg} And our last question, always a fan favorite...</p>



<p><strong>stepheng {question presented} Have you nailed down an exact release date for SC4?</strong><br>
  maxisjoseph {public msg} We have nailed down the release date...<br>
  maxisjoseph {public msg} ...and that date is....<br>
  maxisjoseph {public msg} ...wait, I had it here somewhere....<br>
  maxisjoseph {public msg} ....no, that's my grocery list....<br>
  maxisjoseph {public msg} ....um...... gee, this is embarassing....<br>
  maxisjoseph {public msg} Here it is!<br>
  maxisjoseph {public msg} The release date is January 14, , for North America!!<br>
  maxisjoseph {public msg} It will be IN STORES on that date.<br>
  maxisjoseph {public msg} Don't forget to pre-order!<br>
  maxisdevinoch {public msg} Thanks to Joseph Knight for taking time out of his busy schedule to come and answering all your questions on the rewards systems!<br>
  maxisjoseph {public msg} Happy Holidays, everyone!<br>
  maxisdevinoch {public msg} We'd like to thank all of you for coming out and taking time to participate!</p>


<p>maxisjoseph {public msg} Thank you all for your support!<br>
  maxisjoseph {action}  bows gracefully.<br>
  maxisjoseph {action}  bows gracefully.<br>
  maxisjoseph {action}  bows gracefully.<br>
  maxisjoseph {action}  bows gracefully.<br>
  maxisdevinoch {public msg} That's a wrap, folks, don't forget to tip your waiters and waitresses on your way out!</p>


						<p class="Link"><a href="chat_archive.php">Return To Chat Archive Home Page</a></p>
							  
							  </td>
							</tr>													
						  </table>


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
		