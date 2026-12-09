// 
function showCopyright(xiNum) {
       vsThePath = "";
       
       for(i=0;i<xiNum;i++) {
       		vsThePath = vsThePath + "../";
       }
       
       vsTheURL = vsThePath + "home/copyright.html";
       
       window.open(vsTheURL,"TheSims","toolbar=no,location=no,status=no,menubar=no,scrollbars=no,width=300,height=150,resizable=no");
}

function writeCopyright(xsWhich, xiHowDeep) {
	switch(xsWhich) {
		case "basic":
			writeBasicCopyright(xiHowDeep);
			break;
		case "downloads":
			writeDownloadsCopyright(xiHowDeep);
			break;
		case "privacy":
			writePrivacyCopyright(xiHowDeep);
			break;
		case "home":
			writeHomeCopyright();
			break;
	    case "contest":
			writeContestCopyright();
			break;
	}
}

function writeBasicCopyright(xiHowDeep) {
	vsImagePath = buildCopyrightImagesPath(xiHowDeep);
	vsHTML = "";

//		<!-- basic one for every page -->
	vsHTML = vsHTML + "<p><table width='605' border='0' cellspacing='0' cellpadding='0'>";
	vsHTML = vsHTML + "		<tr width='605'>";
	vsHTML = vsHTML + "			<td colspan='3' width='605'><IMG SRC='" + vsImagePath + "global/footerh.gif' ALT='' WIDTH='605' HEIGHT='1'></td>";
	vsHTML = vsHTML + "		</tr>";
	vsHTML = vsHTML + "		<tr>";
	vsHTML = vsHTML + "			<td width='1' valign='top'>";
	vsHTML = vsHTML + "				<IMG SRC='"  + vsImagePath + "global/footerv.gif' ALT='' WIDTH='1' HEIGHT='23'></td>";
	vsHTML = vsHTML + "			<td width='4' valign='top'>";
	vsHTML = vsHTML + "				<IMG SRC='"  + vsImagePath + "global/onepixel.gif' ALT='' WIDTH='4' HEIGHT='23'></td>";
	vsHTML = vsHTML + "			<td width='603'>";
	vsHTML = vsHTML + "				<span class='Legal'>";
	vsHTML = vsHTML + "				<a href='http://www.ea.com/global/legal/legalnotice.jsp' target='_blank'>&copy;2001 Electronic Arts Inc. All rights reserved</a>&nbsp;&nbsp;&nbsp;";
	vsHTML = vsHTML + "				<a href='http://www.ea.com/global/legal/tos.jsp' target='_blank'>Terms of Service</a>&nbsp;&nbsp;&nbsp;";
	vsHTML = vsHTML + "				<a href='http://www.ea.com/global/legal/privacy.jsp' target='_blank'>Privacy Policy</a></td>";
	vsHTML = vsHTML + "			</span>";
	vsHTML = vsHTML + "		</tr>";
	vsHTML = vsHTML + "</table>";
		
	document.write(vsHTML);
}

function writeDownloadsCopyright(xiHowDeep) {
	vsImagePath = buildCopyrightImagesPath(xiHowDeep);
	vsHTML = "";

//	<!-- downloads policy -->
	vsHTML = vsHTML + "<p><table width='605' border='0' cellspacing='0' cellpadding='0'>";
	vsHTML = vsHTML + "	<tr width='605'>";
	vsHTML = vsHTML + "		<td colspan='5' width='605'><IMG SRC='" + vsImagePath + "global/footerh.gif' ALT='' WIDTH='605' HEIGHT='1'></td>";
	vsHTML = vsHTML + "	</tr>";
	vsHTML = vsHTML + "	<tr>";
	vsHTML = vsHTML + "		<td width='1' valign='top'><IMG SRC='"  + vsImagePath + "global/footerv.gif' ALT='' WIDTH='1' HEIGHT='23'></td>";
	vsHTML = vsHTML + "		<td width='4' valign='top'><IMG SRC='"  + vsImagePath + "global/onepixel.gif' ALT='' WIDTH='4' HEIGHT='23'></td>";
	vsHTML = vsHTML + "		<td width='480' valign='top'>";
	vsHTML = vsHTML + "			<IMG SRC='"  + vsImagePath + "global/onepixel.gif' ALT='' WIDTH='480' HEIGHT='4'><br>";
	vsHTML = vsHTML + "			<span class='Legal'>";
	vsHTML = vsHTML + "			<nobr><a href='http://www.ea.com/global/legal/legalnotice.jsp' target='_blank'>&copy;2001 Electronic Arts Inc. All rights reserved</a>&nbsp;&nbsp;&nbsp;";
	vsHTML = vsHTML + "			<a href='http://www.ea.com/global/legal/tos.jsp' target='_blank'>Terms of Service</a>&nbsp;&nbsp;&nbsp;";
	vsHTML = vsHTML + "			<a href='http://www.ea.com/global/legal/privacy.jsp' target='_blank'>Privacy Policy</a></nobr><br>";
	vsHTML = vsHTML + "			<IMG SRC='"  + vsImagePath + "global/onepixel.gif' ALT='' WIDTH='1' HEIGHT='10'><br>All downloads on this page and/or otherwise available through SimCity.com are copyright &copy;2001 by Electronic Arts Inc. These downloads may not be redistributed without the express prior written permission of Electronic Arts Inc.";
	vsHTML = vsHTML + "			</span></td>";
	vsHTML = vsHTML + "		<td width='65' valign='top'><a href='http://www.esrb.com' target='_blank'><IMG SRC='" + vsImagePath + "local/esrbe.gif' vspace='5' hspace='10' ALT='Everyone' WIDTH='48' HEIGHT='68' BORDER='0' align='top'></a></td>";
	vsHTML = vsHTML + "		<td width='40'><IMG SRC='"  + vsImagePath + "global/onepixel.gif' ALT='' WIDTH='55' HEIGHT='20'></td>";
	vsHTML = vsHTML + "	</tr>";
	vsHTML = vsHTML + "</table>";
	
	document.write(vsHTML);
}

function writePrivacyCopyright(xiHowDeep) {
	vsImagePath = buildCopyrightImagesPath(xiHowDeep);
	vsHTML = "";

//	<!-- privacy policy -->
	vsHTML = vsHTML + "<p><table width='605' border='0' cellspacing='0' cellpadding='0'>";
	vsHTML = vsHTML + "	<tr width='605'>";
	vsHTML = vsHTML + "		<td colspan='7' width='605'><IMG SRC='" + vsImagePath + "global/footerh.gif' ALT='' WIDTH='605' HEIGHT='1'></td>";
	vsHTML = vsHTML + "	</tr>";
	vsHTML = vsHTML + "	<tr>";
	vsHTML = vsHTML + "		<td width='1' valign='top'><IMG SRC='" + vsImagePath + "global/footerv.gif' ALT='' WIDTH='1' HEIGHT='23'></td>";
	vsHTML = vsHTML + "		<td width='4' valign='top'><IMG SRC='" + vsImagePath + "global/onepixel.gif' ALT='' WIDTH='4' HEIGHT='23'></td>";
	vsHTML = vsHTML + "		<td width='400' valign='top'>";
	vsHTML = vsHTML + "			<IMG SRC='" + vsImagePath + "global/onepixel.gif' ALT='' WIDTH='400' HEIGHT='4'><br>";
	vsHTML = vsHTML + "			<span class='Legal'>";
	vsHTML = vsHTML + "			<nobr><a href='http://www.ea.com/global/legal/legalnotice.jsp' target='_blank'>&copy;2001 Electronic Arts Inc.  All rights reserved</a>&nbsp;&nbsp;&nbsp;";
	vsHTML = vsHTML + "			<a href='http://www.ea.com/global/legal/tos.jsp' target='_blank'>Terms of Service</a>&nbsp;&nbsp;&nbsp;";
	vsHTML = vsHTML + "			<a href='http://www.ea.com/global/legal/privacy.jsp' target='_blank'>Privacy Policy</a></nobr><br>";
	vsHTML = vsHTML + "			<IMG SRC='"  + vsImagePath + "global/onepixel.gif' ALT='' WIDTH='1' HEIGHT='10'>The content of this site may change due to interactive exchanges.";
	vsHTML = vsHTML + "			</span></td>";
	vsHTML = vsHTML + "		<td width='48'><a href='http://www.esrb.com' target='_blank'><IMG SRC='" + vsImagePath + "local/esrbe.gif' vspace='5' ALT='Everyone' WIDTH='48' HEIGHT='68' BORDER='0' align='top'></a></td>";
	vsHTML = vsHTML + "		<td width='6'><IMG SRC='" + vsImagePath + "global/onepixel.gif' ALT='' WIDTH='6' HEIGHT='20'></td>";
	vsHTML = vsHTML + "		<td width='88'><a href='http://www.esrb.com' target='_blank'><IMG SRC='"  + vsImagePath + "local/esrbrp.jpg' vspace='5' ALT='' WIDTH='88' HEIGHT='55' BORDER='0'></a></td>";
	vsHTML = vsHTML + "		<td width='58'><IMG SRC='" + vsImagePath + "global/onepixel.gif' ALT='' WIDTH='20' HEIGHT='20'></td>";
	vsHTML = vsHTML + "	</tr>";
	vsHTML = vsHTML + "</table>";
	
	document.write(vsHTML);
}

function writeHomeCopyright() {
	vsHTML = "";

	//<!-- homepage -->
	vsHTML = vsHTML + "	<p><table width='605' border='0' cellspacing='0' cellpadding='0'>";
	vsHTML = vsHTML + "		<tr >";
	vsHTML = vsHTML + "			<td colspan='3' width='605'><IMG SRC='/us/images/global/footerh.gif' ALT='' WIDTH='605' HEIGHT='1'></td>";
	vsHTML = vsHTML + "		</tr>";
	vsHTML = vsHTML + "		<tr width='605' colspan='3'>";
	vsHTML = vsHTML + "			<td valign='top' height='11' width='10'><IMG SRC='/us/images/global/footerv.gif' ALT='' WIDTH='1' HEIGHT='23'></td>";
	vsHTML = vsHTML + "			<td valign='top' height='11' width='604'><IMG SRC='/us/images/global/onepixel.gif' ALT='' WIDTH='600' HEIGHT='4'><br><span class='Legal'><a href='http://www.ea.com/global/legal/legalnotice.jsp' target='_blank'>&copy;2001 Electronic Arts Inc. All rights reserved</a>&nbsp;&nbsp;&nbsp; <a href='http://www.ea.com/global/legal/tos.jsp' target='_blank'>Terms of Service</a>&nbsp;&nbsp;&nbsp; <a href='http://www.ea.com/global/legal/privacy.jsp' target='_blank'>Privacy Policy</a><br>The content of this site may change due to interactive exchanges.</span></td>";
	vsHTML = vsHTML + "		</tr>";
	vsHTML = vsHTML + "		<tr width='600'>";
	vsHTML = vsHTML + " 	<td width='10'>&nbsp;</td>";
	vsHTML = vsHTML + "     	<td width='605'>";
	vsHTML = vsHTML + "			<div align='right'><a href='http://www.ea.com/global/legal/privacy.jsp' target='_blank'><img src='/us/images/local/priv.jpg' vspace='3' alt='Privacy Policy' width='116' height='43' border='0'></a><IMG SRC='/us/images/global/onepixel.gif' ALT='' WIDTH='5' HEIGHT='20'><a href='http://www.esrb.com' target='_blank'><img src='/us/images/local/esrbrp.gif' vspace='3' alt='' width='65' height='48' border='0'></a><img src='/us/images/global/onepixel.gif' alt='' width='6' height='20'><a href='http://www.esrb.com' target='_blank'><img src='/us/images/local/esrbe.gif' vspace='3' alt='Everyone' width='48' height='68' border='0'></a></div>";
	vsHTML = vsHTML + "		</div></tr>";
	vsHTML = vsHTML + "	</table>";
	
	document.write(vsHTML);
}

function writeContestCopyright() {
	vsHTML = "";

	//<!-- contest -->
	vsHTML = vsHTML + "	<p><table width='605' border='0' cellspacing='0' cellpadding='0'>";
	vsHTML = vsHTML + "		<tr width='605'>";
	vsHTML = vsHTML + "			<td colspan='9' width='605'><IMG SRC='/us/images/global/footerh.gif' ALT='' WIDTH='605' HEIGHT='1'></td>";
	vsHTML = vsHTML + "		</tr>";
	vsHTML = vsHTML + "		<tr>";
	vsHTML = vsHTML + "			<td width='1' valign='top'><IMG SRC='/us/images/global/footerv.gif' ALT='' WIDTH='1' HEIGHT='23'></td>";
	vsHTML = vsHTML + "			<td width='4' valign='top'><IMG SRC='/us/images/global/onepixel.gif' ALT='' WIDTH='4' HEIGHT='23'></td>";
	vsHTML = vsHTML + "			<td width='314' valign='top'>";
	vsHTML = vsHTML + "				<IMG SRC='/us/images/global/onepixel.gif' ALT='' WIDTH='400' HEIGHT='4'><br>";
	vsHTML = vsHTML + "				<span class='Legal'>";
	vsHTML = vsHTML + "				<nobr><a href='http://www.ea.com/global/legal/legalnotice.jsp' target='_blank'>&copy;2001 Electronic Arts Inc. All rights reserved</a>&nbsp;&nbsp;&nbsp;";
	vsHTML = vsHTML + "				<a href='http://www.ea.com/global/legal/tos.jsp' target='_blank'>Terms of Service</a>&nbsp;&nbsp;&nbsp;";
	vsHTML = vsHTML + "				<a href='http://www.ea.com/global/legal/privacy.jsp' target='_blank'>Privacy Policy</a></nobr><br>";
	vsHTML = vsHTML + "				</span></td>";
	vsHTML = vsHTML + "			<td width='60'><a href='http://www.ea.com/global/legal/privacy.jsp' target='_blank'><IMG SRC='/us/images/local/priv.jpg' vspace='3' ALT='Privacy Policy' WIDTH='116' HEIGHT='43' BORDER='0'></a></td> ";
	vsHTML = vsHTML + "			<td width='6'><IMG SRC='/us/images/global/onepixel.gif' ALT='' WIDTH='6' HEIGHT='20'></td>";
	vsHTML = vsHTML + "		</tr>";
	vsHTML = vsHTML + "	</table>";
	
	document.write(vsHTML);
}

// build the images path
function buildCopyrightImagesPath(xiHowDeepCurrentPage) {
	vsPath = "../";
	for(i=0; i<xiHowDeepCurrentPage; i++) {
		vsPath = vsPath + "../";
	}
	vsPath = vsPath + "images/";
	
	return vsPath;
}
