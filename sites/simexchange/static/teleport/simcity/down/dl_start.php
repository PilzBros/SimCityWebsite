<?php
// Source created by Maxis and is copyright 2002 by Electronic Arts

include_once "$common_path/teleport/htdocs/simcity/_dl_manager.php"; 

//Start an asset download and call ActiveX

//Inputs:
//asset id and asset type	: passed from search results page
//script, SERVER_NAME	: determined from site environment

/********************************************************/
/*	Initialization										*/
/********************************************************/
$script		= "dl_manager.php";

/********************************************************/
/*	Page Auth. Check:  Require login and PRI status  	*/
/********************************************************/
//Session
$session_avatar_name = $session->get("avatar_name");
$myrights = $session->get("rights");
$myauth= new Webauth ($myrights);

//Login
if ($session->get("is_logued_in") != "yes") {
	$login = "true";
	include "$common_path/login/_login.php";
	exit;
}

//Check session for PRI
if ( !($myauth->has("PROD_REG")) ) {
	Header("Location: /registration/note_prodreg.php");
	exit;
}

Param($asset_type, "SC3");
/********************************************************/
/* Display 	Page										*/
/********************************************************/
?>
<html>
<head>
	<title>Teleport</title>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<link rel="stylesheet" href="./stylesheet.css">

</head>

<body bgcolor="white" link="#113399" alink="#113399" vlink="gray">
	<table width="580" border="0" cellspacing="0" cellpadding="0" align="center">
		<tr align="left" valign="top">
			<td width="120" height="280" colspan="1" rowspan="3" align="left" valign="top">
			<!-- <img src="images/logo.gif" width=120 height=80 hspace=0 vspace=0 border=0 align="left" alt="The Sims"> -->
			</td>
			<td width="460" height="280" colspan="1" rowspan="1" align="left" valign="top">
				<table width="460" border="0" cellspacing="0" cellpadding="0" align="left">
					<tr align="left" valign="top">
						<td width="460" height="50" colspan="1" rowspan="1" align="left" valign="top">
							<!--<img src="images/top_bar.gif" width=450 height=50 hspace=0 vspace=0 border=0 align="left" alt="Publishing Tool"> -->
						</td>
					</tr>
					<tr align="left" valign="top">
						<td width="460" height="230" colspan="1" rowspan="1" align="left" valign="top">
							<table width="460" border="0" cellspacing="0" cellpadding="0" align="left">
								<tr align="left" valign="top">
									<td width="25" colspan="1" rowspan="1" align="left" valign="top">
										<br>
									</td>
									<td width="435" colspan="1" rowspan="1" align="left" valign="top">
										<img src="images/spacer.gif" width=1 height=5 hspace=0 vspace=0 border=0 alt=""><br>
										<?php
										switch ($asset_type){
											case ("SC3"):
												$asset_type_text = "City";
												break;
											case ("BLD"):
												$asset_type_text = "Building";
												break;
											case ("SNR"):
												$asset_type_text = "Scenario";
												break;
										}
										?>
										<span class="ExchangeTitle"><b>Download <?php echo $asset_type_text?></b></span>

<?php
	echo("<p><b>Click Next to begin Download ...</b></p>");

	echo ("<p><a href=dl_begin.php?asset_id=$asset_id&asset_type=$asset_type>Next</a> ");
?>

										<a href="javascript:close()">Cancel</a></p>
										<p><!-- Begin copyright and privacy information -->
               							 <a href="http://www.ea.com/legal.html" target="_new"><font size="1">&copy;2000 Electronic Arts. All rights reserved </font></a><font size="1">- <a href="http://www.ea.com/privacy.html" target="_blank">Privacy Policy</a></font>
										<!-- End copyright and privacy information --></p>
									</td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
			</td>
		</tr>
	</table>
<?php //test_dl_manager($asset_type, $asset_id);  //TODO: remove this FUNCTION CALL ?>
</body>
</html>
<?php
function test_dl_manager($asset_type, $asset_id) {  //TODO: REMOVE THIS FUNCTION
	global $asset_storage_root;
	$this_file = "test_ul_manager.php"; 
	
	Param($asset_id, -1);
?>
		<?php
	switch ($asset_type) {

		case "SC3":
			$primaryAssetTable = "SCEXCH_CITIES";
			$assetIDColumn = "CITY_ID";
			$assetIDSequenceCurrval = "SEQ_SCEXCH_CITIES.CURRVAL";
			$assetIDSequenceNextval = "SEQ_SCEXCH_CITIES.NEXTVAL";
			$voteTable = "SCEXCH_CITY_VOTE_TRACKER";
			//$asset_prod_columNum_expected = 36;
			$assetFileExt = "sc3";			
			break;

		case "BLD":
			
			$primaryAssetTable = "SCEXCH_BUILDINGS";
			$assetIDColumn = "BUILDING_ID";
			$assetIDSequenceCurrval = "SEQ_SCEXCH_BUILDINGS.CURRVAL";
			$assetIDSequenceNextval = "SEQ_SCEXCH_BUILDINGS.NEXTVAL";
			$voteTable = "SCEXCH_BUILDING_VOTE_TRACKER";
			//$asset_prod_columNum_expected = 20;
			$assetFileExt = "bld";
			break;

		case "SNR":
			$primaryAssetTable = "SCEXCH_SCENARIOS";
			$assetIDColumn = "SCENARIO_ID";
			$assetIDSequenceCurrval = "SEQ_SCEXCH_SCENARIOS.CURRVAL";
			$assetIDSequenceNextval = "SEQ_SCEXCH_SCENARIOS.NEXTVAL";
			$voteTable = "SCEXCH_SCENARIO_VOTE_TRACKER";
			$asset_prod_row_sql = "insert into FAMEXCH_assets\n";
			//$asset_prod_columNum_expected = 18;
			$assetFileExt = "snr";
			break;
	} //end switch		

			$query	= new DBQuery("sce");
			$query->execute ("
				select 
					DESCRIPTOR, 
					AVATAR_NAME,
					FILE_NAME, 
					FILE_NAME_CLIENT 
				from $primaryAssetTable
				where $assetIDColumn =" . $asset_id	."
			");


	?>
	Download Manually:
	<TABLE BORDER=1>
	<TR>
		<TD>THUMBNAIL </TD>
		<TD><CENTER>DOWNLOAD ACTION(S)</CENTER></TD>
	</TR>
		<TR>
		<?php
		$db_entry["NAME"] 						= $query->get("NAME"); 
		$db_entry[$assetIDColumn]	 			= $asset_id;
		$db_entry["AVATAR_NAME"] 				= $query->get("AVATAR_NAME");
		$db_entry["DESCRIPTOR"] 				= $query->get("DESCRIPTOR"); 
		$db_entry["FILE_NAME"] 					= $query->get("FILE_NAME");
		$db_entry["FILE_NAME_CLIENT"] 			= $query->get("FILE_NAME_CLIENT"); 
		$file_path = $asset_storage_root				. "/" .
						$db_entry["AVATAR_NAME"][0] 		. "/" .
						$db_entry["AVATAR_NAME"] 		. "/" .
						$db_entry["DESCRIPTOR"];
		?>
		<TD><IMG SRC = "<?php echo ("$file_path".  "/".  $db_entry["DESCRIPTOR"] ."-thumb.jpg" );?>"></TD>
		<TD>
				<A HREF="dl_manager.php?asset_type=<?php echo $asset_type?>&asset_id=<?php echo $db_entry[$assetIDColumn];?>"><?php echo $db_entry["FILE_NAME"] ; ?></A><BR>
		</TR>		
	</TABLE>
<?php
}

?>

