		<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
		
		<html>
		<head>
			<title>Teleport Lot - SimCity.com</title>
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
		<body onload="Initiate();OnLoad();" onmouseout="OnMouseEvent()" onmousemove="OnMouseEvent()" onmouseover="OnMouseEvent()" onclick="OnClick()">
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
										<td id="menuBar7_frame"><img src="/images/nav/play_background_off.gif" width="134" height="50"></td>
									</tr>
									<tr>
										<td id="menuBar6_frame"><img src="/images/nav/exchange_background_on.gif" width="134" height="50"></td>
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
																		<form action="/exchange/lots/teleport/up/ul_browse.php?" method="post">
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
												<td class="PageTitle">Teleport Lot</td>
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
					<script language="Javascript">

var g_jail = ""; // path to which they are restricted

var kDeprecatedFileVersion	= 4; // from SimCity4Lot.h

// ------ begin translation functions ------

// these all come from SC4 constants

// APP for now, assume zone = zone bitset
function TranslateZoneCompatibility(zone) {
	switch (zone) {
		case 1:
			return "Undefined";
		case 2: // Unlikely to exist, use or'ed bitset
			return "Low density";
		case 14:
			return "Low density";
		case 4: // Unlikely to exist, use or'ed bitset
			return "Medium density";
		case 12:
			return "Medium density";
		case 8:
			return "High density";
		case 16: // Unlikely to exist, use or'ed bitset
			return "Low density";
		case 112:
			return "Low density";
		case 32: // Unlikely to exist, use or'ed bitset
			return "Medium density";
		case 96:
			return "Medium density";
		case 64:
			return "High density";
		case 896: // This case is likely a bug in the SimCity 4 game but does occur
			return "Light";
		case 128:
			return "Resource";
		case 256: // Unlikely to exist, use or'ed bitset
			return "Light";
		case 768:
			return "Light";
		case 512:
			return "Heavy";
		case 1024:
			return "Military";
		case 2048:
			return "Airport";
		case 4096:
			return "Seaport";
		case 8192:
			return "Spaceport";
		case 16384:
			return "Landfill";
		case 32768:
			return "N/A";
		case 64512:
			return "Protected";
		case 38912:
			return "Plopped";
		default:
			return "Unknown";
	}
}

function TranslateWealthCompatibility(wealth) {
	switch (wealth) {
		case 2:
			return "$";
		case 4:
			return "$$";
		case 8:
			return "$$$";
		default:
			return "N/A";
	}
}

function TranslatePurposeCompatibility(purpose) {
	switch (purpose) {
		case 0:
			return "Ploppable";
		case 2:
			return "Residential";
		case 4:
			return "Commercial service";
		case 8:
			return "Commerical office";
		case 16:
			return "Unused";
		case 32:
			return "Industrial agriculture";
		case 64:
			return "Industrial processing";
		case 128:
			return "Industrial manufacturing";
		case 256:
			return "Industrial high tech";
		default:
			return "Unknown";
	}
}

function TranslateGroup(group) {
	switch (group) {
		case 4096:
			return "Residential";
		case 4097:
			return "Commercial";
		case 4098:
			return "Industrial";
		case 4099:
			return "Transportation";
		case 4100:
			return "Utility";
		case 4101:
			return "Civic";
		case 4102:
			return "Park";
		case 4864:
			return "Rail";
		case 4865:
			return "Bus";
		case 4866:
			return "Subway";
		case 5120:
			return "Power";
		case 5121:
			return "Water";
		case 5376:
			return "Police";
		case 5377:
			return "Jail";
		case 5378:
			return "Fire";
		case 5379:
			return "School";
		case 5380:
			return "College";
		case 5381:
			return "Library";
		case 5382:
			return "Museum";
		case 5383:
			return "Health";
		case 5384:
			return "Airport";
		case 5385:
			return "Seaport";
		case 5386:
			return "Landmark";
		case 5387:
			return "Reward";
		default:
			return "Unknown";
	}
}

function TranslateUserLotType(type) {
	switch (type) {
		case 0:
			return "Modified";
		case 1:
			return "Unique";
		default:
			return "Unknown";
	}
}
// ------ end translation functions ------


function IsNetscape()
{
	var browser = navigator.appName;
	if ( 0 <= browser.search( "Nav" ) || 0 <= browser.search( "nav" ))
	{
		return true;
	}
	if ( 0 <= browser.search( "Netsc" ) || 0 <= browser.search( "netsc" ))
	{
		return true;
	}	
	return false;
}

function Initiate()
{
	// alert("initiating...");
	if ( IsNetscape())
	{
		var msg = "The Simcity 4 Lot Exchange requires Internet Explorer.";
		window.alert( msg );
		return;
	}

	// APP removing this restriction pending word from Em/Wren on whether or not we need it
	if ( ! document.Teleporter.IsReasonableCharacterSet() )
	{
		var msg = "Your language's character set is not supported for upload at this time.\n"
		window.alert( msg );
		return;
	}

	if ( !document.Teleporter.IsSimCity4There())
	{
		window.alert( "SimCity 4 must be installed to use the Exchange." );
		return;
	}
	// alert ("sc4 is there");
	
	var simsDir = document.Teleporter.GetSimCity4PluginPath();
	if ( !simsDir || simsDir.length < 4 )
	{
		window.alert( "Can't find plugin directory." );
		return;
	}
	g_jail = simsDir;
	ScanDir( g_jail );
}

function ScanDir( dirPath )
{
	// alert("scanning " + dirPath);
	if ( !dirPath || dirPath.length < 2 )
	{
		window.alert("Error! Scandir(" + dirPath + ")");
		return;
	}
	
	LotDetail.innerHTML = "<html><head><title>White Out</title></head><body style=\"background-color: White;\"></body></html>";

	dirPath = NoEndingSlash( dirPath );

	if ( !InJail( dirPath ))
	{
		window.alert( "Error: " + dirPath + " is not contained by " + g_jail + "." );
		return;
	}

	var scanDir = document.Teleporter.SelectDir( dirPath );
	if ( scanDir < 1 )
	{
		// alert("scan dir failed, returned " + scanDir);
		StatusBox.innerHTML = "";
		CurPath.innerHTML = "";
		DirList.innerHTML = "";
		FileList.innerHTML = "";
		return;
	}
	
	// 'e' is "escaped", 'q' is "double quoted"
	var parentDir = ParentDir( dirPath );
	var qParentDir = Quote( parentDir );
	var eParentDir = escape( parentDir );
	var qeParentDir = Quote( eParentDir );
	
	var dirs = ""; // list of directory anchors
	if ( dirPath != g_jail )
	{
		dirs = "<a href='javascript:ScanDir(" + qeParentDir
					+ ")'> <img src='../../../../images/exchange/upfoldericon.gif' border='0'></a><br>";
	}

	// alert("scan dir succeeded, getting first dir...");
	var dir = document.Teleporter.GetFirstDir();
	while ( dir )
	{
		if ( dir != "." && dir != ".." )
		{
			var qeDirPath = Quote( escape( dirPath + "/" + dir ));
			var scanDirCall = "javascript:ScanDir(" + qeDirPath + ")";
			var qDirPath = Quote( dirPath + "/" + dir );
			// var scanDirCall = "javascript:ScanDir(" + qDirPath + ")";
			dirs += "<nobr><a href='" + scanDirCall + "'><img src='../../../../images/exchange/foldericon.gif' border='0' align=middle></a>";
			dirs += "<a href='" + scanDirCall + "'> " + dir + "</a></nobr><br>";
		}

		dir = document.Teleporter.GetNextDir();
	}
	
	// alert("done w/ dir loop, entering file loop");
	if ( dirs.length < 1 ) { dirs = "<b>No directories found.</b>"; }

	var files = ""; // list of file anchors
	var file = document.Teleporter.GetFirstFile();
	var containsDeprecatedFiles = false;
	while ( file )
	{
		var lotFilePath = dirPath + "/" + file;
		// alert("lotFilePath:" + lotFilePath);
		var scan = document.Teleporter.SelectLot( lotFilePath );
		if ( !scan )
		{
			if (!containsDeprecatedFiles && document.Teleporter.GetErrorCode() == kDeprecatedFileVersion)
			{
				containsDeprecatedFiles = true;
				alert("Plugins folder contains lot files that were created with an old version of the Lot Editor.  These files will not be displayed.")
			}
			else 
				// alert("unknown error, code = " + document.Teleporter.GetErrorCode());
			file = document.Teleporter.GetNextFile();
			continue;
		} 
		else 
		{
			var lotName = document.Teleporter.GetName();
			// alert("valid file found, name = " + lotName);
			// put link to file in files
			files += "<a href='javascript:DisplayFileInfo(" + Quote(escape(lotFilePath)) + ")'>" + lotName + "</a><br>";
			file = document.Teleporter.GetNextFile();
		}
	}
	
	// alert("done with file loop, dirpath, dirs, files = " + dirPath + dirs + files);
	if ( files.length < 1 ) { files = "<b>No files found.</b>"; }
		
	CurPath.innerHTML = dirPath;
	DirList.innerHTML = dirs;
	FileList.innerHTML = files;
}

function DisplayFileInfo( filePath )
{
	if ( !filePath || filePath.length < 1
			|| filePath == "." || filePath == ".." )
	{
		window.alert( "DisplayFileInfo(" + filePath + ")");
	}
	
	dirPath = NoEndingSlash( unescape(filePath) );

	if ( !InJail( filePath ))
	{
		window.alert( "Hey! " + filePath + " is not contained by " + g_jail + "." );
		return; // revisit
	}

	// Upload button
	var content = "<table border='0' cellpadding='0' cellspacing='0' width='210' bgcolor='#FFFFFF'>";
	content += "<tr>";
	content += "<td colspan='3' align='right'>";
	content += "<br><right><a href='javascript:GoToNext(" + Quote(escape(filePath)) + ")' >";
	content += "<img name='uploadbtn' src='../../../../images/exchange/icon_next.gif' border='0' alt='Next'></a></center></td>";
	content += "</tr>";
	content += "</table>";
	
	StatusBox.innerHTML = content;

	DisplayLotDetail( filePath );
}

function DisplayLotDetail( filePath )
{
	var scan = document.Teleporter.SelectLot( filePath );
	if ( !scan ) { return; }
	
	var name = document.Teleporter.GetName();
	var zone = TranslateZoneCompatibility( document.Teleporter.GetZoneCompatibility() );
	var wealth = TranslateWealthCompatibility( document.Teleporter.GetWealthCompatibility() );
	var usertype = TranslateUserLotType( document.Teleporter.GetUserLotType() );
	var width = document.Teleporter.GetWidth();
	var depth = document.Teleporter.GetDepth();
	var propcount = document.Teleporter.GetPropCount();
	var numplugins = document.Teleporter.GetNumDependantPlugins();
	var purpose = TranslatePurposeCompatibility( document.Teleporter.GetPurposeCompatibility() );
	//var document.Teleporter.GetPlugin(long index);
	var group = TranslateGroup( document.Teleporter.GetGroup() );
	var growth = document.Teleporter.GetGrowthStage();
	var thumbPath = document.Teleporter.GetThumbnailPath();
	var customBuildingName = document.Teleporter.GetCustomBuildingName();
	//alert("thumbPath is " + thumbPath);

	var d = "";
	d += "<html><head><title>Lot Detail</title>";
	d += "</head>";
	d += "<body bgcolor=\"white\" link=\"#113399\" alink=\"#113399\" vlink=\"#113399\">";
	d += "<table border=0 cellpadding=3 cellspacing=0 bgcolor=\"#FFCC00\">";
	d += "<tr align=\"center\"><td width=\"175\">";
	d += "<table border=0 cellpadding=0 cellspacing=0 width=40>";
	d += "<tr><td colspan=\"3\"></td></tr>";
	d += "<tr><td colspan=3></td></tr>";
	d += "<tr><td><img src='/images/spacer.gif' width=5 height=10 border=0></td>";
	d += "<td><img src=\"" + thumbPath + "\" width=150 height=150 border=0 alt=\"lot\"></td>";
	d += "<td></td></tr>";
	d += "<tr></td></tr>";
	d += "</table>";
	d += "</tr></td>";
	d += "<tr><td width=\"150\">";
	d += "<table border=0 cellpadding=0 cellspacing=0 width=140>";
	d += "<tr><td><img src='/images/spacer.gif' width=10 height=10 border=0></td>";
	d += "<td>";
	d += "<font color=\"#0033CC\"><b>" + name + "</b></font><br>";
	d += "<span class=\"ExchangeItem\"><b>Lot Usage:</b></span> " + usertype + "<br>";
	d += "<span class=\"ExchangeItem\"><b>Tile Size:</b></span> " + width + " x " + depth + "<br>";
	d += "<span class=\"ExchangeItem\"><b>Lot Type:</b></span> " + group + "<br>";
	d += "<span class=\"ExchangeItem\"><b>Zone Compatibility:</b></span> " + zone + "<br>";
	d += "<span class=\"ExchangeItem\"><b>Purpose:</b></span> " + purpose + "<br>";
	d += "<span class=\"ExchangeItem\"><b>Lot Wealth:</b></span> " + wealth + "<br>";
	d += "<span class=\"ExchangeItem\"><b>Prop Count:</b></span> " + propcount + "<br>";
	d += "<span class=\"ExchangeItem\"><b>Plugin Count:</b></span> " + numplugins + "<br>";
	if (numplugins > 0) {
		d += "<span class=\"ExchangeItem\"><b>Plugins used: </b>";
		for (var i = 0; i < numplugins; i++) {
			d+= document.Teleporter.GetPlugin(i);
			d+= " ";
		}
		d += "<br>";
	}
	d += "<span class=\"ExchangeItem\"><b>Growth:</b></span> " + growth + "<br>";
	if (customBuildingName != "")
	
		d += "<span class=\"ExchangeItem\"><b>Building Name:</b></span> " + customBuildingName + "<br>";
		
	d += "<img src=\"onepixel.gif\" width=1 height=8><br></td></tr>";
	d += "</table>";
	d += "</tr></table>";
	d += "</body></html>";

	LotDetail.innerHTML = d;
}

function ParentDir( folderPath )
{
	if ( !folderPath || folderPath.length < 1 )
	{
		//window.alert( "ParentDir(" + folderPath + ")");
		return "";
	}
	
	if ( folderPath == "." || folderPath == ".."
			|| !g_jail || ( 0 < g_jail.length && folderPath == g_jail ))
	{
		return folderPath;
	}

	var i = folderPath.length;
	if ( i <= 3 )
		return folderPath;
		
	--i;

	// Skip the ending slashes, if any
	while ( i > 3 && folderPath.charAt(i) != '\\' && folderPath.charAt(i) != '/' )
	{
		--i;
	}

	return folderPath.substr( 0, i );
}

function NoEndingSlash( s )
{
	if ( !s || s.length < 1 ) { return ""; }

	var len = s.length;
	if ( s.charAt( len-1 ) == '\\' || s.charAt( len-1 ) == '/' )
	{
		s = s.slice( 0, len - 1 );
	}
	return s;
}

function Quote( s )
{
	if ( !s ) { return ""; }
	return "\"" + s + "\"";
}

function InJail( path )
{
	return path && 2 <= path.length && path.substr( 0, g_jail.length ) == g_jail;
}

function HasEndingColon( s )
{
	if ( !s ) { return ""; }
	return s.charAt( s.length - 1 ) == ":";
}

function GoToNext( filePath )
{
  	var assetType = "LOT";
 	var url = "ul_details.php?filePath=" +  filePath;
	window.location = url;
}

</script>

<table width="100%" border="0" cellspacing="0" cellpadding="0">
  	<tr>
      <td><img src="/images/spacer.gif" width="5" height="10"></td>
  	</tr>	
  	<tr>
	   
    <td> <span class="ItemHeader"> Exchange : <a href="../../index.php">Lot Exchange</a> : Teleport Lot </span> </td>
  	</tr>
	<tr>
      <td><img src="/images/spacer.gif" width="5" height="10"></td>
  	</tr>	
</table>
<table border=0 cellpadding=0 cellspacing=0 bgcolor="#ffffff" width="350">
    <tr> 
      <td width="350" height="30"><img src="/images/exchange/teleportlot_top350.gif" border=0 alt="Teleport" width="350" height="35"></td>
    </tr>
	<tr> 
      <td align="center" bgcolor="#999999" valign="top"> 
	  	<table border=0 cellpadding=0 cellspacing=0 bgcolor="#ffffff" width="348">
			<tr>
				<td><img src="/images/spacer.gif" width="5" height="10"></td>
			    <td>
				  <ol>
				  <li>Make sure you are in the My Documents\SimCity 4\Plugins folder in the box below.
				  <li>Click on the Lot you wish to upload from the box on the right.</li>
				  <li>The 'Next' button will appear at the bottom of the page.</li>
				  <li>Click on 'Next'.</li>
				  <li>On the next page, enter a title and description for your lot.</li>
				  <li>When done entering description, click 'Teleport' and your lot will be added to the exchange.</li>
				  </ol>
				</td>
				<td><img src="/images/spacer.gif" width="10" height="10"></td>
			</tr> 
			<tr>	 
      		  <td colspan="3">  
				<!-- The blank gif below controls the table height, don't EVEN mess with it -->
				<img src="/images/spacer.gif" height="250">
	  		  </td>
    		</tr>
		</table>
      </td>
    </tr>
	<tr> 
      <td><img src="/images/exchange/blurb_bottom350.gif" border=0 width="350" height="7"></td>
    </tr>
    <tr> 
      <td height="2"><img src="/images/spacer.gif" width=1 height=10></td>
    </tr>
  </table>
          <!-- End of Main Enclosing table -->
        </form>

<div align="center">
<table width="500" border="0">
	<tr>
	  <td align="right">
			<object
			name=Teleporter
			ID="MaxisSimCity4LotTeleX Control"
			classid="CLSID:BC18E6DF-BE57-4580-93E8-F228F9A133AA"
			codeBase="..\MaxisSimCity4LotTeleX.cab#version=1,0,0,2"
			width=50
			height=50>
			</object>
		</td>
	</tr>
</table>
</div>



<div id="CurPath" class="NoBorderBox" style="Z-INDEX: 2; LEFT: 24px; WIDTH: 341px; POSITION: absolute; TOP: 330px; HEIGHT: 35px; background-color: #FFFFFF;"> 
</div>

<div id="DirList" class="GrayBorderBox" style="PADDING-RIGHT: 2px; PADDING-LEFT: 2px; Z-INDEX: 2; LEFT: 25px; PADDING-BOTTOM: 2px; OVERFLOW: auto; WIDTH: 163px; PADDING-TOP: 2px; POSITION: absolute; TOP: 375px; HEIGHT: 158px; background-color: #FFFFFF;"> 
</div>

<div id="FileList" class="GrayBorderBox" style="PADDING-RIGHT: 2px; PADDING-LEFT: 2px; Z-INDEX: 2; LEFT: 196px; PADDING-BOTTOM: 2px; OVERFLOW: auto; WIDTH: 168px; PADDING-TOP: 2px; POSITION: absolute; TOP: 375px; HEIGHT: 158px; background-color: #FFFFFF;"> 
</div>

<div id="StatusBox" align="center" class="NoBorderBox" style="Z-INDEX: 2; LEFT: 25px; OVERFLOW: auto; WIDTH: 339px; POSITION: absolute; TOP: 550px; HEIGHT: 40px; background-color: #FFFFFF; layer-background-color: #FFFFFF; border: 0px none #000000"> 
</div>

<div id="LotDetail" align="center" class="BlueBorderBox" style="Z-INDEX: 2; LEFT: 375px; OVERFLOW: auto; WIDTH: 186px; POSITION: absolute; TOP: 80px; HEIGHT: 436px; background-color: #FFFFFF; layer-background-color: #FFFFFF; border: 0px none #000000"> 
</div>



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
						<img src="/images/nav/community_button_off.gif" width="65" height="39" border="0">
					</div>
					
					<div id="menuButton5" class="MenuPart">
						<img src="/images/nav/coolstuff_button_off.gif" width="65" height="39" border="0">
					</div>
					
					<div id="menuButton6" class="MenuPart">
						<img src="/images/nav/play_button_off.gif" width="65" height="39" border="0">
					</div>
					
					<div id="menuButton7" class="MenuPart">
						<img src="/images/nav/exchange_button_on.gif" width="65" height="39" border="0">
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
		