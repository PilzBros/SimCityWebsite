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
																		<form action="/community/events/chat_doctorvu_062503.php?" method="post">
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
						<p align="center">---</p>
<p align="center"><strong>Chat Event Officially Begins, 11:00AM PDT, June 25,
    2003</strong><br>
	Note: Chat Transcript taken from <a href="http://www.simtropolis.com">Simtropolis.com</a> website</p>
<p align="center"><strong>---</strong></p>
<p><font color="#B80000"><b>MaxisShorty:</b></font> Let's try and begin and see how it goes.</p>
<p><font color="#B80000"><b>MaxisShorty:</b></font><strong> </strong>Please feel
    free to submit questions now<br>
  <br>
  <font color="#B80000"><b>MaxisShorty:</b></font> And let's welcome Maxis own Doctor Vu.<br>
  <br>
  <font color="#B80000"><b>MaxisShorty:</b></font> Doctor Vu is the Assistant Producer for the SimCity team<br>
  <br>
  <font color="#B80000"><b>MaxisShorty:</b></font> And one of the designers for the Lot Editor, and designed all
  the lots for SC4.</p>
<p>    <strong>This channel is now being moderated by MaxisShorty. All your messages are
        being forwarded to the moderator.
    </strong></p>
<p><strong>Ascariss: </strong>Question: now that the Lot Editor is out, is Maxis planning on making
a full out architect tool for SC4?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> Yes, a BAT tool is in the
  works right now. We are trying to make it as user friendly as possible.</p>
<p><strong>rybolton: </strong>Thank you for coming Doctor Vu. How long was the Lot Editor in development
and can you explain the LE's development process?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> We had a lot editor that we
    used before to make lots in core, but it wasn't very user friendly, and it
    wasn't a stand alone tool. The difficult
    aspect of this was to make it a stand alone tool and also make it user friendly.  </p>
<p><font color="#B80000"><b>DoctorVu:</b></font> I say the development cycle
    was about 4 months from design to implementation.</p>
<p><strong>Larsz: </strong>Thanks for visiting DoctorVu, Can or will there be improvements to
the Lot Editor? Things like advanced search and filters?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> We have a wish list being
  created, as you know for time reasons, we couldn't include all the features
  we wanted. We are looking into working
  on both improvements and BAT.</p>
<p><strong>cheese89:</strong> Is it possible to stack props on top of eachother?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> Yes, you can do that. What
  I like to do is put strange items on my buildings, such as cars, etc.</p>
<p><strong>thy451:</strong> Is it possible to create a prop/building that floats on water, since
  the control + Arrow tool only lifts the object up to a fixed level which may
not be the water level.</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> There are these things called
  waterconstraints that can be found in the seaport and beaches. Try playing
  with those and seeing what you get.</p>
<p><strong>rybolton: </strong>How will the Lot Editor interact with your future tools? Will they
be entirely separate, or will they work together?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> They will work together. For
  instance, when you create a building in BAT, you won't actually be able to
  see it in game unless you put it in a
  lot. Same with props.</p>
<p><strong>EmergentFungus:</strong> Is it at all possible to make buildings appear off the ground,as
if they were levitating?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> At the moment, no. The bat
  should be able to make your buildings into props and then levitate them.</p>
<p><strong>ryanb_sc4:</strong> Can you design your own props and put them into the game via the
LE?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> Not with the lot editor. You
  will only be able to edit configure lots. The BAT will allow you to do that.</p>
<p><strong>thy451:</strong> I was wondering is it possible to determine the time frame of the
  appearance of the prop in the editor itself since some props only appear in
the day, night or certain times of the year.</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> I imagine that players will
  start to figure these out, and a faq can be made on prop conditions.</p>
<p><strong>Yellowlab: </strong>Is the interface of the Lot Editor a taste of what the BAT's interface
will be like?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> I imagine that it would be
  really different, but we will try to make it as user friendly as we can.</p>
<p><strong>EmergentFungus:</strong> Will we ever be able to change the angles on buildings and
even turn the upside down, that would be fun!?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> So the lot editor won't do
  that. It can only rotate buildings. It would be a BAT thing, done while you
  are creating the model.</p>
<p><strong>dpen2000:</strong> Hi again. Will the BAT allow us to edit building capacities and
prices?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> Yes, we are in discussions
  about allowing users to editing building/prop properties.</p>
<p><strong>Ascariss:</strong> To my understanding you can only modify the lots that are present
  only in the game, will there be a possibility to create new lots and add them
to the game individually?</p>
<p><font color="#B80000"><b>DoctorVu:</b></font> Try using the save as. It should
  work close to the same way.</p>
<p><strong>The_New_Vlad:</strong> Does the Lot editor allow us to confugure highways and roadways
as well? I wanted to add lights to the highways at night so they can turn on</p>
<p><font color="#B80000"><b>DoctorVu:</b></font> The lot editor won't let you
  edit network lots.</p>
<p><strong>EmergentFungus: </strong>Is stretching and squashing buildings at all possible in a
later version of the program?</p>
<p><font color="#B80000"><b>DoctorVu:</b></font> Not in the lot editor. Maybe
  in BAT.</p>
<p><strong>silverlightning81:</strong> Can we rename the prop items so it is more accessible?</p>
<p><font color="#B80000"><b>DoctorVu:</b></font> Also not in the lot editor at
  the moment.</p>
<p><strong>Alkaline:</strong> are you a real doctor?</p>
<p>  <font color="#B80000"><b>Lucky:</b></font> LOL</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> Hahaha. It's a mystery I know...
      More on this in Rush Hour. =-)</p>
<p><strong>thy451:</strong> Can we see a feature to change the colour of the props/building in
the future?</p>
<p><font color="#B80000"><b>DoctorVu:</b></font> That would be a BAT functionality.</p>
<p><strong>Buggi:</strong> Question: Will it be (or is it) possible to change the button of a
building? Or is that pre-set</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> You mean the image? I believe
  that is taken from the Lot Editor 3D window.</p>
<p><strong>Tropod:</strong> Will it be possible to import items into the LotEditor, for example;
our own made props?</p>
<p><font color="#B80000"><b>DoctorVu:</b></font> This would also be a BAT function.</p>
<p><strong>rybolton:</strong> What is your favorite prop, why is it you favorite?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> I really like the burger buddah
  prop. It's in a couple of pieces, so you'll have to put it together to see.
  I also like the muscle billboard
  guy.</p>
<p><strong>cheese89: </strong>Is it possible to delete or duplicate buildings?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> You can't duplicate a building,
  only props. If you delete your building, you won't get it in the menu, and
  the game won't read the lot.</p>
<p><strong>Larsz: </strong>Is there a way to add more than 1 Building to a lot?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> Some buildings as you notice
  are set up as props. Only one building can be put on a lot.</p>
<p><strong>Dargor:</strong> Does the lot-editor allow you to build a parking field on the top
of a building then? or maybe under it?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> Not under it, but feel free
  to raise your parking garage props and put them over your buildings. The lot
  editor won't let you raise textures,
  but you can raise your cars and put them on those buildings.</p>
<p><strong>The_New_Vlad:</strong> Is there a way to undo a selected prop upon putting on the lot
pending for editing?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> There isn't an undo feature
  right now for the LE, you will just have to delete the prop.</p>
<p>  <strong>RodneyMullen03:</strong> Can you edit zoned buildings?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> Yes, but be careful when you
  change their sizes, that can really change the way things develop, or not develop
  at all.</p>
<p><strong>thy451:</strong> With regards to the water-land tabs. I was hoping that it may be possible
  in the future to create a building completely in the water and not be held
back by part of it being in the land</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> True, I suppose you can also
  make little lot-size islands in the middle of the water to place them.</p>
<p><strong>Karybdis:</strong> Question: Is the current lot editor all you had wished it would
  be then, or are there some individual things you wish you could have had time
for that just got left out due to a lack of time or help?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> There's always features that
  we wished could go in, but because of time, resources, or even technical difficulties
  can cause features to be left
    out. We wanted to make it both user friendly, so that it doesn't fustrate
  people, while also making it in a way so that users don't really mess up their
  cities
  unintentionally.</p>
<p><strong>rybolton:</strong> Did any members of the community help test the lot editor? </p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> HAHA, you did, tropod, ralph..
    these guys gave us great feed back.</p>
<p><strong>thy451:</strong> Is it possible to 'chop' the prop into smaller pieces. For example
if you only want a fence that is half as long</p>
<p><font color="#B80000"><b>DoctorVu:</b></font> Not with the LE, more of a BAT
  thing.</p>
<p><strong>Tropod</strong>: To what extent do you hope to allow users to customise SimCity 4,
with using tools like LotEditor and BAT?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> Ideally, for me personally,
  it would be really cool to have Simcity 4 similar to many of the FPS out there,
  where people make mods that essentially
  create a whole new game.</p>
<p><font color="#B80000"><b>DoctorVu:</b></font> At the moment though, our web team is working on a lot exchange.</p>
<p><font color="#B80000"><b>DoctorVu:</b></font> so that people can grab the lots that others have made to make truely
  unique cities.</p>
<p><font color="#B80000"><b>Lucky:</b></font> That's true. We are working on
  a lot exchange currently</p>
<p><strong>Yellowlab: </strong>Is a LE Tutorial possible anytime soon?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> Not currently in the plans</p>
<p><font color="#B80000"><b>DoctorVu:</b></font> Faqs should take care of these I think.</p>
<p><strong>Buggi:</strong> Question, has anyone ever created a 64x64 lot? &lt;g&gt;</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> I don't think so. That sounds
  scary, but really cool at the same time.</p>
<p><strong>Buggi:</strong> Question: In how many places are stage settings stored? I was told
stages are data driven, not hard coded.</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> They are data driven yes, something
    I think you will be able to edit in the BAT.</p>
<p><strong>sahbaun7:</strong> I notice a passenger rail station seating prop in the Lot Editor
  that I never saw before in the game. Is that new? and are there other new props
included in the Lot Editor?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> You might find some art that
  might not have been used, or used so few times that it's new to you. The orginal
  train station had that prop in,
    but due to some issues, we couldn't put it in. It might make a return during
  Rush Hour.</p>
<p><strong>Jhipolito:</strong> can lots eventually be at unconventional shapes? Perhaps in the
future? A good example would be a large park complex</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> Unconventional shapes? You
  mean like not square or retangular? Right now the lot editor won't let you
  do that.</p>
<p><strong>Yellowlab:</strong> Can Lot Editor be used to scrunch several buildings until they
share a wall, much like downtowns in small cities?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> At the moment, you can't do
  that, but you can get pretty close by having tight lots with buildings close
  to their edges and placed next to each
  other.</p>
<p><strong>Buggi: </strong>Question: Are they're plans to enable people to both a) set their own
  button image, and b) edit that lots buildings setting (like students, radius,
etc)?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> Since the button image is
  taken from the 3D view of the LE, I would say not at the moment. As for building
  settings, it would also be a BAT functionality.</p>
<p><strong>RobledoRessainance: </strong>what kind of lots aren't let to be modified by LET?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> All lots should be modifiable.
  Farm fields might be something you can't change the size of though.</p>
<p><strong>Stardog13: </strong>Are you planning on allowing us to create new reward buildins?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> Sure, with the BAT, you should
  be able to specify if the building is a reward.</p>
<p><strong>toroca: </strong>Many people have noticed extra City Halls in the Lot Editor. What's
the story on those?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> Interesting, the halls should
  be triggered to update on certain conditions. I don't have the information
  ready at the moment.</p>
<p><strong>silverlightning81: </strong>hypothetically, i customised a lot like the Opera House.
If i wished the Lot to be the way it originally was, how can i do that?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> You can do a save as to have
  a copy, or you can remove the opera house from the plugin folder.<br>
  hunter has left the room.</p>
<p><strong>fourXX:</strong> I'm impressed with the lot editor can do. what have you used it for?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> I used it to design and make
  all those lots you see in the game. =-)</p>
<p><strong>the7trumpets: </strong>In order to create realistic things with this lot editor, we
  need to know the altitude scale. What is the altitude scale in the city map
  (per RGB value when you import a greyscale image) as well as the lot editor
itself?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> I'm not sure what the question
  is exactly asking. Sounds like your talking about importing region maps...
  I don't think we have numbers for altitude
  scale in the city map.</p>
<p><strong>tlannister: </strong>Will they add any more fun props to the avaible props for Lot
Editor?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> We are thinking right now,
  what if you had fun props to download instead of landmarks for Simcity days...</p>
<p><strong>Larsz: </strong>Any tips or tricks you can share, keyboard shortcuts, any way to flood
fill, etc.?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> These should be in the FAQ.
  Some of my favorite things in this version of the lot editor include multiple
  selection of items, zoom and paning...</p>
<p><strong>RodneyMullen03: </strong>How will I be able to change the appearance for night and
day?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> The info for individual props
  should include these properties. For instance, animated sim props may only
  appear during the day in set hours.</p>
<p><strong>rybolton: </strong>What he the7trumpets means is what is the height difference per
  pixel. As an example, in grayscale, what is the real world difference between
96,96,96 and 97,97,97?</p>
<p><font color="#B80000"><b>DoctorVu:</b></font> Ah, info that I don't have on
  hand right now unfortunatly.</p>
<p><strong>The_New_Vlad:</strong> Can the lot editor allow you to actually build two buildings?
  Let say hypothetically I modified Bell Towers and I also wanted to keep the
  original modification will the modified building and the original both, together
show up in the city?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> I believe save as will allow
  you to do that. If you notice that we have the same buildings on mulitple lots.</p>
<p><strong>SIMpleton: </strong>I love you all. What are those Sims-esque diamonds floating around
many of the lots?</p>
<p><font color="#B80000"><b>DoctorVu:</b></font> These represent effects such
  as seagulls, fireworks, etc</p>
<p><strong>The_New_Vlad: </strong>Will there be an option in the later version of the Lot Editor
that allows us to edit network systems?</p>
<p><font color="#B80000"><b>DoctorVu:</b></font> That would be really cool. Right
  now, we are focused on BAT though.</p>
<p><font color="#B80000"><b><font color="#B80000"><b>MaxisShorty:</b></font></b></font> With our last remaining breaths, we're going to talk about the
  BAT briefly</p>
<p><strong>Yellowlab: </strong>How long is a good general estimate of when the BAT could arrive?</p>
<p>  <font color="#B80000"><b>DoctorVu:</b></font> Hard to estimate, especially
  with testing and all that. Definitely before the end of the year I think.</p>
<p><font color="#B80000"><b><font color="#B80000"><b>MaxisShorty:</b></font></b></font> And that's unfortunately all the time we have. Thank you, Doctor
  Vu!</p>
<p><font color="#B80000"><b><font color="#B80000"><b>MaxisShorty:</b></font></b></font> Let's all give the good doctor a round of applause!</p>
<p><font color="#B80000"><b>DoctorVu:</b></font> Thanks everyone.</p>
<p><font color="#B80000"><b>Lucky:</b></font> Thanks to the Simtropolis guys for hosting the chat, too!</p>
<p><font color="#B80000"><b><font color="#B80000"><b>MaxisShorty:</b></font></b></font> Yes, yes thank you Simtropolis!</p>
<p><font color="#B80000"><b><font color="#B80000"><b>MaxisShorty:</b></font></b></font> Ok, now talk amongst yourselves</p>
<p align="center">---</p>
<p align="center"><strong>Chat Event Officially Ends, 11:58AM PDT, June 25, 2003</strong></p>
							  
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
		