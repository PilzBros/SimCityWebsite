function writeBannerHTML(xiHowDeep) {
	vsImagesPath = buildBannerImagesPath(xiHowDeep);
	vsHTML = "";
	
	vsHTML = vsHTML + "		<!-- Begin banner row-->";
	
	// if 1 deep (section header page) we need a colspan of 3, if 2 deep - no colspan
	
	if(xiHowDeep == 1) 
		vsColspanHTML = "colspan='3'";
	else
		vsColspanHTML = ""
		
	vsHTML = vsHTML + "			<td " + vsColspanHTML + "align='center' valign='top'>";
	vsHTML = vsHTML + "				<table border='0' cellpadding='0' cellspacing='0' width='588'>";
	vsHTML = vsHTML + "					<tr>";
	vsHTML = vsHTML + "						<td align='center'>";
	vsHTML = vsHTML + "							<table width='496' border='0' cellpadding='0' cellspacing='0'>";
	vsHTML = vsHTML + "								<tr>";
	vsHTML = vsHTML + "									<td colspan='3'><img src='" +  vsImagesPath +  "global/bannertop.gif' border='0' alt=''></td>";
	vsHTML = vsHTML + "								</tr>";
	vsHTML = vsHTML + "								<tr>";
	vsHTML = vsHTML + "									<td width='18'><img src='" +  vsImagesPath +  "global/bannerleft.gif' border='0' alt=''></td>";
	vsHTML = vsHTML + "									<td><a href='http://www.thesims.com' target='_blank'><img src='" +  vsImagesPath +  "banners/banner.gif' border='0' alt=''></a></td>";
	vsHTML = vsHTML + "									<td width='10'><img src='" +  vsImagesPath +  "global/bannerright.gif' border='0' alt=''></td>";
	vsHTML = vsHTML + "								</tr>";
	vsHTML = vsHTML + "								<tr>";
	vsHTML = vsHTML + "									<td colspan='3'><img src='" +  vsImagesPath +  "global/bannerbottom.gif' border='0' alt=''></td>";
	vsHTML = vsHTML + "								</tr>";
	vsHTML = vsHTML + "							</table>";
	vsHTML = vsHTML + "						</td>";
	vsHTML = vsHTML + "					</tr>";
	vsHTML = vsHTML + "				</table>";
	vsHTML = vsHTML + "			</td>";
	vsHTML = vsHTML + "		<!-- End banner row -->";
	
	document.write(vsHTML);
}

// build the images path
function buildBannerImagesPath(xiHowDeepCurrentPage) {
	vsPath = "../";
	for(i=0; i<xiHowDeepCurrentPage; i++ ) {
		vsPath = vsPath +  "../";
	}
	vsPath = vsPath +  "images/";
	
	return vsPath;
}
