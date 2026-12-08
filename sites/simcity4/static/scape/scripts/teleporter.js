//	teleport.js
//
//	Used to support the teleport interface for the GUI
//

var g_jail = ""; // path to which they are restricted
var g_serial = ""; // serial number of active player's city
var g_script = "/scape/teleport/up/ul_manager.php";
var g_selectedCity = "";


function getPath(){
	return NoEndingSlash( document.Teleporter.GetSimCity4RegionPath())
}

function selectDir(dir){
	return document.Teleporter.SelectDir(dir)
}

function getFirstDir(){
	return document.Teleporter.GetFirstDir()
}

function getNextDir(){
	return document.Teleporter.GetNextDir()
}

function getFirstFile(){
	return document.Teleporter.GetFirstFile()
}

function getNextFile(){
	return document.Teleporter.GetNextFile()
}

// Browser functions start here

// sets the starting directory and scans it
function InitializeBrowser( serial ){
	setEltVisibility( getElt("EmptyCityInfo"), "visible" )
	g_serial = serial;
	var scDir = getPath();
	if ( !scDir || scDir.length < 4 ){
		window.alert( "Can't find starting directory." );
		return;
	}
	g_jail = scDir;
	ScanDir( g_jail );
}

function ScanDir( dirPath ){
	if ( !dirPath || dirPath.length < 2 ){
		alert("Error in selecting " + dirPath );
		return;
	}
	
	dirPath = NoEndingSlash( dirPath );

	if( !InJail( dirPath )){
		alert( "Error: " + dirPath + " is not contained by " + g_jail + "." );
		return;
	}

	var scanDir = selectDir(dirPath);
	if ( scanDir < 1 ){
		setEltContent(getElt("teleMsg"),"",false);
		setEltContent(getElt("telePath"),"",false);
		setEltContent(getElt("teleDirs"),"",false);
		setEltContent(getElt("teleFiles"),"",false);
		return;
	}
	
	// 'e' is "escaped", 'q' is "double quoted"
	var parentDir = ParentDir( dirPath );
	var qParentDir = Quote( parentDir );
	var eParentDir = escape( parentDir );
	var qeParentDir = Quote( eParentDir );
	var dirs = ""; // list of directory anchors

	if ( dirPath != g_jail ){
		dirs = "<a href='javascript:ScanDir(" + qeParentDir + ")'> <img src='images/gui/upfoldericon.gif' border='0'></a><br>";
	}

	var dir = getFirstDir();
	while ( dir ){
		if ( dir != "." && dir != ".." ){
			var qeDirPath = Quote( escape( dirPath + "/" + dir ));
			var scanDirCall = "javascript:ScanDir(" + qeDirPath + ")";
			var qDirPath = Quote( dirPath + "/" + dir );
			dirs += "<nobr><a href='" + scanDirCall + "'><img src='images/gui/foldericon.gif' border='0' align=middle></a>";
			dirs += "<a href='" + scanDirCall + "'> " + dir + "</a></nobr><br>";
		}
		dir = getNextDir();
	}

	if ( dirs.length < 1 ) { dirs = "<b>No directories found.</b>"; }

	var files = ""; // list of file anchors
	var file = getFirstFile();
	while ( file ){
		var qeFilePath = Quote( escape( dirPath + "/" + file ));
		
		// put link to file in files
		files += "<a href='javascript:DisplayCityInfo(" + qeFilePath + ")'>" + file + "</a><br>";
		file = getNextFile();
	}
	
	if ( files.length < 1 ) { files = "<b>No files found.</b>"; }
		
	setEltContent(getElt("telePath"),dirPath,false);
	setEltContent(getElt("teleDirs"),dirs,false);
	setEltContent(getElt("teleFiles"),files,false);
}

function DisplayCityInfo( filePath )
{
	if ( !filePath || filePath.length < 1
			|| filePath == "." || filePath == ".." )
	{
		alert( "Error in DisplayCityInfo(" + filePath + ")");
	}
	
	dirPath = NoEndingSlash( filePath );

	if ( !InJail( filePath ))
	{
		alert( filePath + " is not contained by " + g_jail + "." );
		return; // revisit
	}
	
	var sel = document.Teleporter.SelectCity( filePath );
	if ( !sel ) { alert("Error in SelectCity("+filePath+")"); return }

	var thumbPath = document.Teleporter.GetThumbnailPath()
	var cityName = document.Teleporter.GetCityName();
	var mayorName = document.Teleporter.GetMayorName();
	var population = document.Teleporter.GetPopulation();
	var cityWidth = document.Teleporter.GetCitySizeWidth();
	var cityFileSizeInBytes = document.Teleporter.GetCityFileSize();
	var cityFileSizeInKB = parseInt( cityFileSizeInBytes / 1024 );
	// I assume that all cities are square, so I check the width and not height
	var citySize = "Unknown";
	switch ( cityWidth )
	{
		case 1: citySize = "Small"; break;
		case 2: citySize = "Medium"; break;
		case 4: citySize = "Large"; break;
	}

	var d = "";
	d += "<html>";
	d += "<head>";
	d += "	<title>City Detail</title>";
	d += "</head>";
	d += "<body>";
	d += "<table border=0 cellpadding=6 cellspacing=0>";
	d += "	<tr>";
	d += "	    <td width=\"90\"><img src=\"" + thumbPath + "\" width=\"78\" height=\"53\" border=0 alt=\"City\"></td>";
	d += "		<td width=\"100\">";
	d += "			<font size=\"2\" face=\"Arial,Helvetica,sans-serif\"><b>City:</b> " + cityName + "</font><br>";
	d += "			<font size=\"2\" face=\"Arial,Helvetica,sans-serif\"><b>Mayor:</b> " + mayorName + "</font><br>";
	d += "			<font size=\"2\" face=\"Arial,Helvetica,sans-serif\"><b>Size:</b> " + citySize + "</font><br>";
	d += "		</td>";
	d += "		<td width=\"80\">";
	d += "			<font size=\"2\" face=\"Arial,Helvetica,sans-serif\"><b>Population:</b> " + population + "</font><br>";
	d += "			<font size=\"2\" face=\"Arial,Helvetica,sans-serif\"><b>File Size:</b> " + ( cityFileSizeInKB + " K" ) + "</font><br>";
	d += "		</td>";
	d += "	</tr>";
	d += "</table>";
	d += "</body>";
	d += "</html>";
	
	setEltVisibility( getElt("EmptyCityInfo"), "hidden" )
	setEltContent( getElt("CityInfo"), d, false )
	setEltVisibility( getElt("uploadButton"), "visible" )

	g_selectedCity = filePath;
}

function ParentDir( folderPath ){
	if ( !folderPath || folderPath.length < 1 ){return "";}
	
	if ( folderPath == "." || folderPath == ".." || !g_jail || ( 0 < g_jail.length && folderPath == g_jail )){return folderPath;}

	var i = folderPath.length;
	if ( i <= 3 ){return folderPath;}
		
	--i;

	// Skip the ending slashes, if any
	while ( i > 3 && folderPath.charAt(i) != '\\' && folderPath.charAt(i) != '/' ){--i;}

	return folderPath.substr( 0, i );
}

// removes the ending slash
function NoEndingSlash( s ){
	if ( !s || s.length < 1 ) { return ""; }
	var len = s.length;
	if ( s.charAt( len-1 ) == '\\' || s.charAt( len-1 ) == '/' ){s = s.slice( 0, len - 1 );}
	return s;
}

// escapes any quotes in the string
function Quote( s ){
	if ( !s ) { return ""; }
	return "\"" + s + "\"";
}

// ensures that path is valid
function InJail( path ){
	return path && 2 <= path.length && path.substr( 0, g_jail.length ) == g_jail;
}

// end of Browsing functions

// ----- MISC -----
// updates the progress bar based on the current state


// called by the teleporter cancel button
function cancelTeleport(){
	setEltVisibility(getElt("updatePanel"),"hidden");
	setEltVisibility(getElt("infoPanel"),"visible");
	setEltVisibility(getElt("telePopup"),"hidden");
	setEltContent( getElt("CityInfo"), "" ,false )
	setEltVisibility( getElt("EmptyCityInfo"), "hidden" )
	setEltVisibility( getElt("uploadButton"), "hidden" )
	g_selectedCity = "";
}


////////////////////////////////////////////////////////////////////////////////////////////////////////
// Upload CODE BELOW

var upload_timerId = 0;

function UploadSelectedCity()
{
	if ( !g_selectedCity ) { return }
	UploadCity( g_selectedCity )
	g_selectedCity = ""
}

function UploadCity( filePath )
{
	setEltVisibility(getElt("telePopup"),"hidden");
	setEltVisibility( getElt("uploadButton"), "hidden" )

	// if upload_timerId is greater than zero, then an upload is already in progress
	if ( 0 < upload_timerId ) { return true }

	/* 
	var thisSerial = document.Teleporter.GetCitySerialNumber();
	if ( g_serial != thisSerial )
	{
		alert( "You are allowed only to upload the city you are playing.  The city you chose is not the city you are playing" )
		return false
	}
	*/

	var width = document.Teleporter.GetCitySizeWidth();
	var height = document.Teleporter.GetCitySizeHeight();
	
	if ( width != gridLayout || height != gridLayout )
	{
		var text = "You may only upload a "+ gridLayout +"x"+ gridLayout +" sized city to this region.  "
		text += "The city you tried to upload is of size "+ width +"x"+ height +".  "
		text += "Upload cancelled."
		showErrorMsg(text);
		cancelTeleport();
		return;
	}

	setEltVisibility(getElt("uploadBox"),"visible");
	setEltContent(getElt("uploadMsg"),"Contacting SimCityscape server.",false);

	var up = document.Teleporter.StartUploadCity( g_script, filePath );
	if ( up )
	{
		upload_timerId = setInterval( "UploadProgressing()", 500 );
	}
}

function UploadProgressing()
{
	var sComplete = document.Teleporter.GetPercentCompleteCity();
	var iComplete = parseInt( sComplete );
	updateUploadProgress(iComplete);

	if ( iComplete >= 100 )
	{
		clearInterval( upload_timerId );
		upload_timerId = 0;
		var outcome = document.Teleporter.GetOutcomeCity();
		if ( outcome != "Successful upload." )
		{
			setEltContent( getElt("uploadMsg"), "Upload failed.", false )
			return
		}
		var text = "<font size=\"2\" face=\"Arial,Helvetica,sans-serif\" color=\"#3f4967\"><p><strong>Upload completed successfully.</strong></font>"
		setEltContent( getElt("uploadMsg"), text, true);	
	}
}

function updateUploadProgress(pct)
{
	if ( pct >= 100 ) { pct = 100 }
	setEltWidth( getElt("uploadProgress"), pct*2 );
	setEltContent( getElt("uploadMsg"), "Upload " + pct + "% complete...", false );
}

function CloseUploadBox()
{
	if ( upload_timerId != 0 ) { return }
	setEltVisibility(getElt("uploadBox"),"hidden");
	// this setTimeout() trick is required to get the uploadBox to quickly vanish
	setTimeout( "doRefresh()", 0 )
}

