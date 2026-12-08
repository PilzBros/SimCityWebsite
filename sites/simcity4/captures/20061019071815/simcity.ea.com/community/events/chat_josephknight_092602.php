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
																		<form action="/community/events/chat_josephknight_092602.php?" method="post">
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
						<strong>Hey everyone! Welcome to our first chat for SimCity 4! With us is Joseph Knight, Designer on SimCity 4!</strong><br>
						maxisdevinoch  Say hi to the crowd, Joseph. =><br>
						.maxisjoseph says,  hi, everyone!<br>
						.maxisjoseph says,  glad to see you all<br>
						.maxisjoseph says,  ;-)<br>
						.maxisjoseph says, First question?<br>
												
												
						<p><strong>The speaker is presented with question #5 from wadesimmiser:<br>
							What makes Sim City 4 different from Sim City 3000?</strong>
						.maxisjoseph says, Oh boy, where to begin!?!?.....<br>
						.maxisjoseph says, Well, you all may have seen some screen captures...<br>
						.maxisjoseph says, so I don't need to tell you the graphics are a remarkable leap forward...<br>
						.maxisjoseph says, I think you will also find the game much more.....  engaging.<br>
						.maxisjoseph says, There's so much you can do and see....<br>
						.maxisjoseph says, ...and the whole experience, I believe, if much more engrossing.<br>
						.maxisjoseph says, You can get a feel for the citizens...<br>
						.maxisjoseph says, ...in a way a real mayor might.<br>
						.maxisjoseph says, Lot's of local effects...<br>
						.maxisjoseph says, Lots of strategic decisions....<br>
						.maxisjoseph says, and the chance to really try to achieve your own vision of a city!<br>
						.maxisjoseph says, Lots and lots.... and I'll leave it at that. </p>
						
						<p><strong>The speaker is presented with question #24 from david198030:<br>
							Is the "Flood" disaster going to be back?</strong><br>
						.maxisjoseph says, Not yet... in this release....<br>
						.maxisjoseph says, ...but the potential is there....<br>
						.maxisjoseph says, But let me say that the disasters we have ...<br>
						.maxisjoseph says, ... are really, really cool.<br>
						.maxisjoseph says, There are a few you haven't heard a peep about yet.<br>
						.maxisjoseph says, They'll keep you all talking...<br>
						.maxisjoseph says, And let me add...<br>
						.maxisjoseph says, ...that what's really new about disasters in SC4....<br>
						.maxisjoseph says, ...is the level of control we give you....<br>
						.maxisjoseph says, ... part of the "god mode" aspect...<br>
						.maxisjoseph says, ...that let's you have fun with your city in really new and grand ways.<br></p>
						
						<p><strong>The speaker is presented with question #11 from managerjosh:<br>
							When can we expect SimCity 4 now that it has been pushed back to January 2003</strong><br>
						maxisdevinoch says, I think he means "What" =><br>
						.maxisjoseph says, You can expect a "really good" game to be an "excellent" game....<br>
						.maxisjoseph says, ...From my perspective, the new release date is a golden opportunity....<br>
						.maxisjoseph says, ...to really put a fine polish on the game tuning.<br>
						.maxisjoseph says, With all the changes and improvements we've made to the simulation...<br>
						.maxisjoseph says, ...I think we could really take advantage of the extra time...<br>
						.maxisjoseph says, ... to iron out any remaining wrinkles.</p>
						
						
						<p><strong>The speaker is presented with question #34 from shy_simmee:<br>
							Can your Sims visit SimCity? How many Sims can be imported into Sim City 4?</strong><br>
						.maxisjoseph says, Sure they can....<br>
						.maxisjoseph says, If you have The Sims already, you can import any of them into a city....<br>
						.maxisjoseph says, ..as permanent residents....<br>
						.maxisjoseph says, Even custom Sims and Unleashed pets!....<br>
						.maxisjoseph says, You'll play with them differently than in The Sims....<br>
						.maxisjoseph says, ... not controlling them as you did...<br>
						.maxisjoseph says, ...but they'll serve as local "spies", so to speak....<br>
						.maxisjoseph says, ...to give you special feedback about individual neighborhoods.....<br>
						.maxisjoseph says, Currently, we'll allow you to import 5 into one city....<br>
						.maxisjoseph says, ...but you can choose from the whole list which 5 you want.</p>
						
						
						<p><strong>The speaker is presented with question #53 from edmonds_stud:<br>
							Are we going to be able to create our own buildings like before?</strong><br>
						.maxisjoseph says, Well, we ARE Maxis.....<br>
						.maxisjoseph says, ... and it's one of our hallmarks to extend all sorts of customization to the player....<br>
						.maxisjoseph says, ... but like SimCity 3000, it won't be immediately available with release.<br>
						.maxisjoseph says, We've got a lot more things that we want to do, and an new building architect is near the top of the list.<br>
						.maxisjoseph says, Stay tuned!</p>
						
						<p><strong>The speaker is presented with question #64 from simkid24:<br>
							will there be  farms?</strong><br>
						.maxisjoseph says, Yes!....<br>
						.maxisjoseph says, And there are a variety of farms too.... they look awesome!!</p>

						<p><strong>The speaker is presented with question #91 from arnoldcayther:<br>
							Can we load in multiple cities to create regions?</strong><br>
						.maxisjoseph says, Yes, you can load many cities into a region....<br>
						.maxisjoseph says, ... but the real fun will be to develop a region of multiple cities from scratch....<br>
						.maxisjoseph says, Loading cities in, though possible, will present a lot of extraordinary challenges....<br>
						.maxisjoseph says, for the typical player...<br>
						.maxisjoseph says, but could be a lot of fun in it's own right....<br>
						.maxisjoseph says, ...Imagine you are a governor of a region and city falls from the sky....<br>
						.maxisjoseph says, pretty unusual, but also fun!?!</p>
						
						<p><strong>The speaker is presented with question #103 from old_battle_axe:<br>
							how are the highways being done?</strong><br>
						.maxisjoseph says, If you read Frank's article on-line here...<br>
						.maxisjoseph says, ...you'll know that they are very, very hard....<br>
						.maxisjoseph says, We've tried to make creating highways a lot easier for a player....<br>
						.maxisjoseph says, by handling intersection options automatically....<br>
						.maxisjoseph says, They will still be elevated, as before....<br>
						.maxisjoseph says, ..and the traffic simulator will be much smarter about using them....<br>
						.maxisjoseph says, ...especially in a region of cities connected by highways....<br>
						.maxisjoseph says, THAT's where the real highway fun is!<br>
						.maxisjoseph says, Oh and they look a lot better!</p>
						
						
						<p><strong>The speaker is presented with question #107 from david_s68:<br>
							What types of power plants are there?</strong><strong></strong>
						.maxisjoseph says, They'll be the same that you knew and loved in SC 3000....<br>
						.maxisjoseph says, ... but they look really cool, with all sorts of effects...<br>
						.maxisjoseph says, ...and you can control their operations individually....<br>
						.maxisjoseph says, And the nuclear power plant has a really amazing effect - if you DARE!!!</p>
						
						
						<p><strong>The speaker is presented with question #110 from arnoldcayther:<br>
							How big can a region be??</strong><br>
						.maxisjoseph says, They are really quite large...<br>
						.maxisjoseph says, ...We'll release with a few pre-made regions....<br>
						.maxisjoseph says, ...with varying combinations of small, medium, and large cities....<br>
						.maxisjoseph says, ... and I reckon they'll typically have in the neighborhood of 30 city "slots."</p>
						
						
						<p><strong>The speaker is presented with question #96 from jqocosm:<br>
							How will time be implemented between connected cities?</strong><br>
						.maxisjoseph says, That's an excellent question!  And one we've really been wrestling with...<br>
						.maxisjoseph says, It's much simpler for everyone, both us and you the players....<br>
						.maxisjoseph says, ...to have each city run on its own calendar....<br>
						.maxisjoseph says, ...time becomes sort of relative when you play between multiple cities....<br>
						.maxisjoseph says, ... rather than trying to enforce the same calendar on all cities...<br>
						.maxisjoseph says, ...which may have ended up making region play impossible.<br>
						.maxisjoseph says, I think you'll get it once you try.</p>
						
						
						<p><strong>The speaker is presented with question #124 from arnoldcayther:<br>
							Is the timeclock in SC4 like the one in Sc3?</strong><br>
						.maxisjoseph says, Well, short answer, no....<br>
						.maxisjoseph says, I mentioned the region clock differences....<br>
						.maxisjoseph says, We have a simulation clock running in days/months/years, and...<br>
						.maxisjoseph says, we have a day/night cycle running in hours....<br>
						.maxisjoseph says, The day/night happens approx. every 10 minutes...<br>
						.maxisjoseph says, and gives you a feel for the "pulse" of the city...<br>
						.maxisjoseph says, ...including rush hours...<br>
						.maxisjoseph says, ...and "god" controls lets you turn that off if you wish....<br>
						.maxisjoseph says, ...The year clock doesn't start at 1900, but rather at "00" - which is really "2000"...<br>
						.maxisjoseph says, ...and so we won't be providing rewards based on year anymore, but on player progress...<br>
						.maxisjoseph says, So you won't have a city in year 3210 with the same old 21st century technology ;-)...</p>
						
						
						<p><strong>The speaker is presented with question #137 from karatekid15:<br>
							Are the options for building tunnels in Sim City 4 going to be different?</strong><br>
						.maxisjoseph says, Tunnels and bridges will be a lot easier...<br>
						.maxisjoseph says, ... the "smarts' behind the system will be able to judge your intentions much more reliably....<br>
						.maxisjoseph says, Like everything else, the graphics for them...<br>
						.maxisjoseph says, ... are really impressive, especially at night.</p>
						
						
						<p><strong>The speaker is presented with question #127 from karatekid15:<br>
							Are you going to be able to throw any celebrations such as an annual parade, or concerts, special events, etc?</strong><br>
						.maxisjoseph says, We've got a number of such things in mind....<br>
						.maxisjoseph says, ...and our engineers have developed a system that is really open ended...<br>
						.maxisjoseph says, No parades just yet, but we've got a lot of other activities happening on the street...<br>
						.maxisjoseph says, ...including some really impressive riots, police actions in response, firefighters....<br>
						.maxisjoseph says, ...kids going to and leaving school, limos pulling up at opera premiers...<br>
						.maxisjoseph says, ....TV Vans dispatched to major openings, miiltary drills, and university commencement....<br>
						.maxisjoseph says, ...to name a few.<br>
						.maxisjoseph says, And more to come in the future.</p>
						
						
						<p><strong>The speaker is presented with question #151 from managerjosh:<br>
							how do environment influences affect our Sims' lifestyle in SimCity 4?</strong><br>
						.maxisjoseph says, You can create some really nice environments....<br>
						.maxisjoseph says, ...with mountains, valleys, forests, etc....<br>
						.maxisjoseph says, ...and these become influences on city development....<br>
						.maxisjoseph says, The really nice parts of town, on hills, among trees, and by the shore...<br>
						.maxisjoseph says, ...become the prime property....<br>
						.maxisjoseph says, These same "nice areas" become impediments to development....<br>
						.maxisjoseph says, ...to industries and less fortunate Sims.<br>
						.maxisjoseph says, And then there is pollution, which has obvious effects - and is a prominent game-play element.</p>
						
						
						<p><strong>The speaker is presented with question #166 from jqocosm:<br>
							Will there be different types of terrain?</strong><br>
						.maxisjoseph says, We're starting out with one class of climate... kind of temperate....<br>
						.maxisjoseph says, ... but across the geographical features of mountains, valleys, and seas...<br>
						.maxisjoseph says, ....you'll get a nice variety of plants and ground cover....<br>
						.maxisjoseph says, The terrain looks very realistic as a result....<br>
						.maxisjoseph says, And the tools you get to control all that....<br>
						.maxisjoseph says, ...are so much fun they might be a bit of a distraction from the actual city building!...<br>
						.maxisjoseph says, ...Just you wait and see ;-)....</p>
						
						
						<p><strong>The speaker is presented with question #41 from managerjosh:<br>
							What is your favorite part to SimCity 4, MaxisJoseph?</strong><br>
						.maxisjoseph says, Oh, I get to be a real person....<br>
						.maxisjoseph says, ...I'm a hard-core fan from way back.....<br>
						.maxisjoseph says, ...and even had a career in city planning for a while there....<br>
						.maxisjoseph says, ...so it's fair to say that I know and love cities on a very personal level.....<br>
						.maxisjoseph says, And so what I like best about SimCity 4 is....<br>
						.maxisjoseph says, ...how much more convincing the whole experience is, from graphics to advisors to budget....<br>
						.maxisjoseph says, ....and especially the general look...<br>
						.maxisjoseph says, ...introducing all the streets, and having the buildings orient themselves to streets...<br>
						.maxisjoseph says, ...has opened up a whole new arena for expression....<br>
						.maxisjoseph says, ...one city design maxim:  streets are the public stages where we play out our lives and experience.</p>
						
						
						<p><strong>The speaker is presented with question #178 from karatekid15:<br>
							Are there still going to be landmarks and what will they do for your city if there are?</strong><br>
						.maxisjoseph says, I'm glad you asked!!<br>
						.maxisjoseph says, Landmarks were a popular feature in SC3000, and so it was a no brainer to keep them in SC4...<br>
						.maxisjoseph says, ...but we've tried to add some extra dimension to them, game-play wise....<br>
						.maxisjoseph says, They will all be available to you at any time to plop, but....<br>
						.maxisjoseph says, ...they have price tags - sometime really steep!!....<br>
						.maxisjoseph says, So, in a sense, to get your favorite landmark in your city...<br>
						.maxisjoseph says, you have to "earn"  it by managing your budget so as to save up enough to buy it....<br>
						.maxisjoseph says, You can put as many of the same landmark in one city as you like, and....<br>
						.maxisjoseph says, ...they have some general simulation effects on Mayor Rating (an improved version of "aura")...<br>
						.maxisjoseph says, and on commercial development in the local area.</p>
						
						
						<p><strong>The speaker is presented with question #135 from sam_lawrence:<br>
							How many people can a reigon be home to?</strong><br>
						.maxisjoseph says, Another good question....<br>
						.maxisjoseph says, .... maybe a little too good, because we don't know yet!....<br>
						.maxisjoseph says, I think the number could be really huge, but we haven't played that out yet....<br>
						.maxisjoseph says, That will all come into better focus as we continue to tune and test the game....<br>
						.maxisjoseph says, ... and I have a suspicion that some of you veteran SimCity whizzes will exceed even our expectations!</p>
						
						
						<p>maxisdevinoch says, And our last question of the chat...<br>
						<strong>The speaker is presented with question #193 from jqocosm:<br>
							Will we be able to lay streets manually?</strong><br>
						.maxisjoseph says, awww..<br>
						.maxisjoseph says, That's easy... Yes.<br>
						.maxisjoseph says, As you may have heard, streets are very inefficient for traffic....<br>
						.maxisjoseph says, ...and their intention is really to make neighborhoods more realistic....<br>
						.maxisjoseph says, ...and so we require you to place your roads to handle traffic....<br>
						.maxisjoseph says, ...but we expect some of you might find the automatic streets not quite your cup of tea....<br>
						.maxisjoseph says, ...so we're providing a street-draw tool, so that you can customize neighborhood layouts...<br>
						.maxisjoseph says, I, for one, sometimes prefer to do it that way.<br>
						.maxisjoseph says, ...But I also have to say that it's sometimes quite fun to try to "trick out" the automatic streets...<br>
						.maxisjoseph says, ...they can give some pretty clever results, making your city more unique.<br>
						.maxisjoseph says, I'm told that's all we have time for...:-(<br>
						.maxisjoseph says, That was sure fun, though!</p>
						
						<p>maxisdevinoch says, Well, that's it everyone! Thanks to Joseph Knight for taking time out of his busy schedule!<br>
						.maxisjoseph says, And let me say one more time- SimCity 4 will knock your socks off!!!!!!<br>
						.maxisjoseph says, bye, all...<br>
						maxisdevinoch says, Transcripts will be available soon! Thanks for coming! Don't forget to tip your waiters and waitresses on your way out (That's a joke). Thanks!</p>
						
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
		