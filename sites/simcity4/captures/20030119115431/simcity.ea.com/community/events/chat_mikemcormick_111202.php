		<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
		
		<html>
		<head>
			<title>Chat Archive - SimCity.com</title>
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
																		<form action="/community/events/chat_mikemcormick_111202.php?" method="post">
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
<p>maxisdevinoch says, Hey everyone! Welcome to our latest SimCity 4 chat.<br>
mosquito9999 smirks.<br>
maxisdevinoch says, With us today is Mosquito9999, a.k.a. Michael McCormick -- Game Designer on SimCity 4! He's here today to answer all your questions about the MySim feature of SimCity 4 and how the advisors in the game work.<br>
maxisdevinoch says, Say hi to your fans, Michael. =><br>
mosquito9999 says, Hello to all of you SimCity fans!<br>
maxisdevinoch says, And now, our first question! Remember, keep the questions coming!
</p>


<p><strong>The speaker is presented with question #4 from kryss2002:
	What exactly is this MySims feature, and how will it improve gameplay?</strong><br>
mosquito9999 says, My Sims can be thought of as your "sim on the street" advisor that provides local feedback about how things are going in a particular neighborhood.<br>
mosquito9999 says, You can pick your Sim, move them into a house, and watch and listen to what they complain about (or praise you for).<br>
mosquito9999 says, The advisors give you general, overall feedback about your city. My Sims give you local feedback about things right around their house...<br>
mosquito9999 says, You can see where they work, follow them as they drive around town, and their lives can improve.<br>
mosquito9999 says, They can get better jobs as their education improves (if they have local schools).<br>
mosquito9999 says, You can also import Sims from the Sims and move them into your Sim Cities, which is pretty cool if you ask me.</p>


<p><strong>The speaker is presented with question #1 from pokeseth:
	Can you follow your MySims everywhere?</strong><br>
mosquito9999 says, Pretty much...<br>
mosquito9999 says, Each wealth level of Sim has a different car that they drive. They drive to work in the morning and drive home in the evening.<br>
mosquito9999 says, They post messages about the local attractions that they visit, but they don't actually drive there.</p>


<p><strong>The speaker is presented with question #3 from jqocosm:
	What happens to a Sim when they move out?</strong><br>
mosquito9999 says, Sims will move out for all sorts of reasons, some good, some bad.<br>
mosquito9999 says, If a Sims wealth improves and a better job is available, they might move to a better home.<br>
mosquito9999 says, Each time a sim moves out they'll post a message letting you know about and telling you where they moved.<br>
mosquito9999 says, They might also move if there house is destroyed by let's say a meteor or giant robot.<br>
mosquito9999 says, Sometimes they make it out alive... and sometimes not.<br>
mosquito9999 says, They can also get forced out by simple redevelopment. Wealthier Sims pushing them out.<br>
mosquito9999 says, If there is no where for a my sim to live in the city, they will pack their bags and leave town for good.</p>


<p><strong>The speaker is presented with question #30 from jqocosm:
	Can your Sim work in a municipal building, such as a police station, school, hospital?</strong><br>
mosquito9999 says, Yes they can.<br>
mosquito9999 says, My Sims can get jobs in any buildings that provide jobs, and municipal buildings fit the bill.<br>
mosquito9999 says, Even the tennis courts need a sim or two working there. Its fun seeing what job my sim gets.<br>
mosquito9999 says, A job at the local highschool, an assembly line worker at the manufacturing plant, and so on.<br>
mosquito9999 says, My Sim will start complaing if their commute to work is too long.<br>
mosquito9999 says, Also, they'll let you know if they are happy with their commute (or if their is too much traffic by their house).</p>


<p><strong>The speaker is presented with question #58 from jqocosm:
	Can your Sims become injured or ill?</strong><br>
mosquito9999 says, My Sims have a health score that is affected by local healthcare (hospitals, clinics), pollution and such.<br>
mosquito9999 says, So, yes they can get sick and they'll let you know about it.<br>
mosquito9999 says, Their health can also improve by lavishing care on an area. The sims talk about their trips to the doctors.<br>
mosquito9999 says, They don't get injured per se, but they can get snuffed out by sudden disasters that a mayor might unleash on a town.<br>
mosquito9999 says, My Sims will also post messages about close calls with disasters such as approaching fires.<br>
mosquito9999 says, They have a good chance of making it out alive if their house gets demolished, but they don't always make it.<br>
mosquito9999 says, And Sims get older too. If they get old enough, they will eventually die of old age. If this happens, their offspring (who looks VERY much like the parent) will take over and the generation will be noted in their name (e.g. Bella Goth the 2nd).</p>


<p><strong>The speaker is presented with question #114 from pokeseth:
	Can you keep track of the wealth of the Sim? By exactly the amount of money they have or by the house they live in?</strong><br>
mosquito9999 says, The house they live in is the primary indicator of my sims wealth.<br>
mosquito9999 says, The starting wealth is determined by the type of house you move the sim into.<br>
mosquito9999 says, For example, you move them into a shabby little cottage they will be low wealth.<br>
mosquito9999 says, Move them into a posh mansion and they start the game at high wealth.<br>
mosquito9999 says, My Sims can increase their wealth level (hint: education is the key to success), but they will never DECREASE their wealth level.<br>
mosquito9999 says, If there is no suitable job for them at their level (high wealth sims require high falutin' jobs such as CEO), they will leave town eventually.</p>


<p><strong>The speaker is presented with question #60 from jasco:
	If you haven't fully developed a "sim" from the Sims, will we have access to "premade" sims included with Simcity 4?</strong><br>
mosquito9999 says, Yes, SC4 will ship with a bunch of pre-made Sims, some that you'll recognize from the Sims.<br>
mosquito9999 says, You can change their names and horoscope sign. If you do own the Sims, you can import all of your sims into SC4 for use as My Sims.</p>


<p><strong>The speaker is presented with question #140 from super_raptor:
	how many sims can you have in the game?</strong><br>
mosquito9999 says, You place up to 5 my sims in any one city.<br>
mosquito9999 says, We limited it to five, because getting feedback from any more than that starts to get overwhelming.<br>
mosquito9999 says, Each of the my sims will let you know how things are going for them in the neighborhood.<br>
mosquito9999 says, If you got a whole pile of my sims (10? 20? more?) all giving you feedback, it would be too much to deal with.</p>


<p><strong>The speaker is presented with question #153 from redsalamander666:
	will your Mysims participate in riots or protests if you cut funding for a civil building they work at? Will they start riots?</strong><br>
mosquito9999 says, No, the my sims are fairly law-abiding.<br>
mosquito9999 says, They might complain about a riot that is getting near their house. We debated letting a my sim lapse into a life of crime, but decided against it. They inform you, the player, about situations.<br>
mosquito9999 says, They like to go to work and come home to a safe house, breathe clean air, have nice services nearby... much like you do.</p>


<p><strong>The speaker is presented with question #142 from nina_kanina:
	CanMy Sims have pets?</strong><br>
mosquito9999 says, They COULD have pets, but you will never know about it  <br>
mosquito9999 says, No, no pets for my sims. You better go buy the sims unleashed  </p>


<p><strong>The speaker is presented with question #116 from nina_kanina:
	Are My Sims always going by car or can they go by bus, train or subway?</strong><br>
mosquito9999 says, Just like the other sims in the city, they can take multiple forms of transportation to work.</p>


<p><strong>The speaker is presented with question #99 from kingleo_the_conqueror:
	How did you get the idea to add this feature in Simcity 4?</strong><br>
mosquito9999 says, A big idea with SimCity 4 is more local feedback and local simulation.<br>
mosquito9999 says, A bunch of the buildings have user-tunable local effects (fire, police, schools, etc.)<br>
mosquito9999 says, As I said above, advisors generally comment about your overall city. My Sims are trying to give the player more feedback about the LOCAL thang, what's happening in a particualr neighborhood.<br>
mosquito9999 says, I think of them as little local probes... Such as, hmmm... I wonder what a rich sim who lives in that house might look like and what they would have to say. So I drop a sim into the house and blamo, they start posting messages.<br>
mosquito9999 says, We also wanted to tie the game in with the Sims a bit. Fans have always wanted more personalization and identification with those little sims living in their sim cities. Now they can get some of that with the my sims feature.</p>


<p><strong>The speaker is presented with question #202 from jqocosm:
	What is the size of an area that a Sim considers its neighborhood?</strong><br>
maxisdevinoch says, Remember to keep the questions coming everyone!<br>
mosquito9999 says, They have different areas for different sorts of issues, but generally a my sims neighborhood is about 100 meters.</p>


<p><strong>The speaker is presented with question #166 from pokeseth:
	If certain events/buildings take place near the MySim's home/apartment, will they react to it? Will they comment on it "The Casino made my wife start gambling"</strong><br>
mosquito9999 says, yes indeed. My sims recognize key commericial services and the presence or lack there of many municpal buildings (health, fire, police).<br>
mosquito9999 says, They have a fondness for new landmarks and rewards that show up near them. If the buildings are built too far away from their homes they won't notice it though.</p>


<p><strong>The speaker is presented with question #226 from petreko:
	If you make a regional enviroment will we see Sims moving between them if they work/live in different areas?</strong><br>
mosquito9999 says, A my sim prefers to work in their home town, but if they can't find a convient job, they will look in a neighboring city. They drive off the edge during the morning commute and back again at night. They won't actually move to a neighbor city though. If your current city no longer meets their needs, they'll move out of town entirely.<br>
mosquito9999 says, And you won't see them in the neighboring city. Alas.</p>


<p><strong>The speaker is presented with question #240 from ander5rulz:
	Will MySims have to pay taxes</strong><br>
mosquito9999 says, We can assume they are good tax-paying sims, just like all the others, but they don't have their own finances.</p>


<p><strong>The speaker is presented with question #52 from jqocosm:
	Can you move a Sim into a farm?</strong><br>
mosquito9999 says, A farm is considered a type of business, so no, they can't live their. They can work on a farm, as they often do if you set up an agriculture town. I frequently see my sims getting jobs as crop pickers at the local Jez Knight Acres farm.</p>


<p><strong>The speaker is presented with question #248 from kristi1105:
	can I actually see mysims move around inside buildings or do i just see them walk to and from buildings?</strong><br>
mosquito9999 says, To see sims moving around inside a building, you should try playing the sims  <br>
mosquito9999 says, In SC4 you see the my sims driving around from home to work and back, with an indicator that shows where they are (to make them easier to find in a busy city).<br>
mosquito9999 says, If they are off screen, the indicators are helpful in tracking them down.<br>
mosquito9999 says, You can also click on the my sim head in the UI panel and that will jump the camera to my sim's current location.</p>


<p><strong>The speaker is presented with question #180 from indigospin:
	What sort of interesting little quirks are there with the MySims?</strong><br>
mosquito9999 says, Some quirks, let's see...<br>
mosquito9999 says, You can import pets if you've played the Sims Unleashed.<br>
mosquito9999 says, It gets pretty funny when you have fluffy the cat as CEO of a big chemical factory.<br>
mosquito9999 says, All the great fan-created Sim skins could also be imported (if they were moved into a Sims house).<br>
mosquito9999 says, That way you could have wacky alien or lobster my sims living in your town.</p>


<p><strong>The speaker is presented with question #267 from managerjosh:
	Can we have pets (eg. import them or not?) Earlier you mentioned our mysims can't have pets and I'm confused now. Please clear this up.</strong><br>
mosquito9999 says, My Sims don't have pets.<br>
mosquito9999 says, But they can BE pets.<br>
mosquito9999 says, So, yes pets can be imported. I thought the question meant "can a my sim own a pet in SC4".<br>
mosquito9999 says, You can import an animal and name it and move it into a house and it will find a job and drive to work and do all the useual my sim stuff.<br>
mosquito9999 says, I hope that clears that up.</p>


<p><strong>The speaker is presented with question #264 from jqocosm:
	Can personality traits of a MySim affect how they react to a city?</strong><br>
mosquito9999 says, Yes, a bit.<br>
mosquito9999 says, The main factors that effect my sims are wealth and location. But other factors affect them too.<br>
mosquito9999 says, Age, health, astrological sign all affect what sorts of messages they will post.<br>
mosquito9999 says, My sims do not currently have all of the personality traits that the Sims do in the Sims.<br>
maxisdevinoch says, Keep those questions coming everyone! A few more and we have to wrap the chat up. =></p>


<p><strong>The speaker is presented with question #280 from managerjosh:
	Is Road Rage a factor in affecting our sims?</strong><br>
mosquito9999 says, Not road rage per se, but bad traffic makes for an unhappy my sim.<br>
mosquito9999 says, They will complain about long commutes to work. And it isn't just checking for distance.<br>
mosquito9999 says, A short commute that is HEAVILY congested is a long commute as well.<br>
mosquito9999 says, My sims like it when they work close to home and have smooth uncongested roads. Potholes make them angry.</p>


<p><strong>The speaker is presented with question #289 from nina_kanina:
	If a My Sim dies or moves out of town, can I replace it with a new My Sim?</strong><br>
mosquito9999 says, Yes you can.<br>
mosquito9999 says, You can have up to 5 my sims in your city at once.<br>
mosquito9999 says, If a my sim moves out of the city, it opens up a spot.<br>
mosquito9999 says, Remember, if the my sim dies of old age, they get replaced by their son or daughter, so that doesn't open up a spot.<br>
mosquito9999 says, But you can always boot a my sim out of your city for whatever reason you want. That puts them back in the pool of available my sims.<br>
mosquito9999 says, If a my sim dies due to a disaster that also opens up a spot.</p>


<p><strong>The speaker is presented with question #295 from petreko:
	Do you have to use "MySIms" in your city at all or can you build like you we have done previously?</strong><br>
mosquito9999 says, You can play the game without placing a single my sim in the city.<br>
mosquito9999 says, It is an additional feature to give you more local feedback and to help you identify with the little sims in town more.<br>
mosquito9999 says, I like to place a sim in my city as one of the founding members of the town.<br>
mosquito9999 says, That sim will start off in a modest low wealth home. I then keep an eye on them as I'm playing and building my city, checking in on them now and again.<br>
mosquito9999 says, It is then cool when years later they have moved up the ladder and reached high wealth.<br>
mosquito9999 says, You get an award if you manage to keep a sim in the city for 10 generations.<br>
mosquito9999 smiles.<br>
maxisdevinoch says, I'm looking for a good question to wrap up our chat, so give me just one minute to find a nice one to end with. Keep them coming, by the way!</p>


<p><strong>maxisdevinoch says, And our final question of the chat...
The speaker is presented with question #297 from jqocosm: 
What are some of the new features of the advisors?</strong><br>
mosquito9999 says, Besides the advisors animating to express their moods, a cool feature is links in their feedback.<br>
mosquito9999 says, When an advisor tells you that taxes are too high or a particular fire station is complaining about their funding, you can click on a link embedded in the message that can jump and zoom the camera (e.g., to the fire station in question), as well as call up a data map or select the appropriate tool. The links provide handy short cuts and jump you to where the action is.<br>
mosquito9999 says, Some of the links in the my sim messages can jump you right to where the sim works or too their home for example.<br>
mosquito9999 grins evilly.<br>
mosquito9999 grins evilly.</p>


<p>maxisdevinoch says, Well, that concludes our chat for the day! Thanks to Michael McCormick for taking time out of his busy schedule to answer all these questions and thanks to you, the fans, for showing up to ask them!<br>
mosquito9999 says, Thank you all for coming and I enjoyed your questions!<br>
mosquito9999 bows gracefully.<br>
mosquito9999 bows gracefully.<br>
maxisdevinoch says, Thanks again and don't forget to tip your waiters and waitresses on your way out!</p>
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
						<img src="/images/nav/community_button_on.gif" width="65" height="39" border="0">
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
		