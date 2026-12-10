
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "DTD/xhtml1-transitional.dtd">
<html>
<head>
	<title></title>
	<link href="/css/main.css" rel="stylesheet" type="text/css"></link>
	<meta http-equiv="content-type" content="application/xhtml+xml; charset=UTF-8" /> 
	<meta http-equiv="expires" content="0" />
	<meta http-equiv="last-modified" content="Saturday, 13-Sep-2008 17:52:03 PDT" /> 
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="Cache-Control" content="no-cache" />
	<link rel="stylesheet" type="text/css" href="/css/style.css">
	
	
	<!-- jQuery lib -->
	<script type="text/javascript" src="/jscript/jquery-1.2.3.min.js"></script>
	
	<!-- lightbox -->
	<link rel="stylesheet" href="/css/jquery.lightbox-0.5.css" type="text/css" media="screen" />
	<script src="/jscript/jquery.lightbox-0.5.js" type="text/javascript"></script>
	
	
	<!-- js scrollbar scripts -->
	<link rel="stylesheet" href="/css/jScrollPane.css" type="text/css" media="screen" />
	<script type="text/javascript" src="/jscript/jquery.dimensions.min.js"></script>
	<script type="text/javascript" src="/jscript/jquery.mousewheel.min.js"></script>
	<script type="text/javascript" src="/jscript/jScrollPane.js"></script>
	
	<!-- misc scripts -->
	<script src="/jscript/AC_OETags.js" language="javascript"></script>
	<script src="/jscript/confirmlegal.js" language="javascript"></script>
	
	


			<script type="text/javascript">
			
			$(function()
			{
				// this initialises the demo scollpanes on the page.
				$('#creatorwiicopy').jScrollPane({showArrows:true, scrollbarWidth: 11, arrowSize: 2});
				$('#creatordscopy').jScrollPane({showArrows:true, scrollbarWidth: 11, arrowSize: 2});
				
			});
			
		</script>
			<!-- image carousel scripts -->
	<script type="text/javascript" src="/jscript/stepcarousel.js">

	/***********************************************
	* Step Carousel Viewer script- (c) Dynamic Drive DHTML code library (www.dynamicdrive.com)
	* Visit http://www.dynamicDrive.com for hundreds of DHTML scripts
	* This notice must stay intact for legal use
	***********************************************/
	
	</script>
	<script type="text/javascript">
	
	stepcarousel.setup({
		galleryid: 'screengallery', //id of carousel DIV
		beltclass: 'belt', //class of inner "belt" DIV containing all the panel DIVs
		panelclass: 'panel', //class of panel DIVs each holding content
		statusvars: ['statusA', 'statusB', 'statusC'], //register 3 variables that contain current panel (start), current panel (last), and total panels
		contenttype: ['inline'] //content setting ['inline'] or ['external', 'path_to_external_file']
	})
	
	</script>
	<script>
		$(function() {
        	$('.lightbox').lightBox();
			$('.lightbox2').lightBox();
			$('#dspics a').lightBox();
    	});

	</script>
	<script type="text/javascript">
    $(function() {
       
    });
    </script>
	<style>
	#nav li a.first {
		background-image: url(/images/es/flag.gif);
	}
	</style>
	<script>
	var menu1=new Array()
menu1[0]="<a class=\"first en\" href=\"/order.php?languageCode=1\">&nbsp;&nbsp;United States</a>"
menu1[1]="<a class=\"uk\" href=\"/order.php?languageCode=2\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;United Kingdom</a>"
menu1[2]="<a class=\"be\" href=\"/order.php?languageCode=3\">Belgique</a>"
menu1[3]="<a class=\"be\" href=\"/order.php?languageCode=7\">Belgi&#235;</a>"
menu1[4]="<a class=\"bp\" href=\"/order.php?languageCode=35\">Brasil</a>"
menu1[5]="<a class=\"cs\" href=\"/order.php?languageCode=26\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Cesk&#225; republika</a>"
menu1[6]="<a class=\"da\" href=\"/order.php?languageCode=8\">Danmark</a>"
menu1[7]="<a class=\"de\" href=\"/order.php?languageCode=4\">&nbsp;Deutschland</a>"
menu1[8]="<a class=\"fi\" href=\"/order.php?languageCode=11\">Finland</a>"
menu1[9]="<a class=\"fr\" href=\"/order.php?languageCode=3\">France</a>"
menu1[10]="<a class=\"hu\" href=\"/order.php?languageCode=28\">&nbsp;&nbsp;&nbsp;Magyarorsz&#225;g</a>"
menu1[11]="<a class=\"it\" href=\"/order.php?languageCode=5\">Italia</a>"
menu1[12]="<a class=\"ja\" href=\"/order.php?languageCode=15\">Japan</a>"
menu1[13]="<a class=\"nl\" href=\"/order.php?languageCode=7\">Nederland</a>"
menu1[14]="<a class=\"no\" href=\"/order.php?languageCode=10\">Norge</a>"
menu1[15]="<a class=\"pl\" href=\"/order.php?languageCode=16\">Polska</a>"
menu1[16]="<a class=\"pt\" href=\"/order.php?languageCode=14\">Portugal</a>"
menu1[17]="<a class=\"ru\" href=\"/order.php?languageCode=13\">Russia</a>"
menu1[18]="<a class=\"es\" href=\"/order.php?languageCode=6\">Espa&#241;a</a>"
menu1[19]="<a class=\"sv\" href=\"/order.php?languageCode=9\">Sverige</a>"
menu1[20]="<a class=\"tw\" href=\"/order.php?languageCode=18\">&nbsp;&nbsp;&nbsp;&nbsp;Trad. Chinese</a>"

var menu2=new Array()
menu2[0]="<a class=\"first\" href=\"/aboutdest.php\">Destinos de SimCity Societies</a>"
menu2[1]="<a  href=\"/aboutcreator.php\">SimCity Creator</a>"

menu2[2]="<a  href=\"/aboutdeluxe.php\">SimCity Societies Deluxe Edition</a>"

menu2[3]="<a  href=\"/aboutscs.php\">SimCity Societies</a>"

menu2[4]="<a href=\"/mobile.php\">Mobile</a>"


var menu3=new Array()
menu3[0]="<a class=\"first\" href=\"/exchange/mod/index.php\">Modificaciones</a>"
menu3[1]="<a href=\"/exchange/stories/index.php\">Historias</a>"

var menu4=new Array()
menu4[0]="<a class=\"first\" target=\"_blank\" href=\"/help/readme/readme_es.pdf\">Ayuda del Juego (pdf)</a>"

menu4[1]="<a href=\"/mobile.php\">Mobile</a>"

	</script>
	<script type="text/javascript" language="JavaScript"><!--
function HideContent(d) {
if(d.length < 1) { return; }
document.getElementById(d).style.display = "none";
}
function ShowContent(d) {
if(d.length < 1) { return; }
document.getElementById(d).style.display = "block";
}
function ReverseContentDisplay(d) {
if(d.length < 1) { return; }
if(document.getElementById(d).style.display == "none") { document.getElementById(d).style.display = "block"; }
else { document.getElementById(d).style.display = "none"; }
}
//--></script>

	
	
	<script type="text/javascript" src="/jscript/dropdown.js"></script>
	<style>#content {background-color: #362E39;background-image: url(/images/bg_order.jpg);background-position: 0px -125px;}</style>
	<!--[if IE]>
	<link rel="stylesheet" type="text/css" href="/css/iepng.css">
	<![endif]-->
	<!--[if lt IE 7]>
	<script defer type="text/javascript" src="/jscript/pngfix.js"></script>
	<![endif]-->
	
</head>
<body>
		<div style='position:absolute; visibility:hidden;'><!-- SiteCatalyst code version: H.2.
		Copyright 1997-2005 Omniture, Inc. More info available at
		http://www.omniture.com -->
		<script type='text/javascript' language='JavaScript' src='/jscript/s_code_scs.js'></script>
		<script type='text/javascript' language='JavaScript'><!--
		/* You may give each page an identifying name, server, and channel on
		the next lines. */
		var s_pageName="Order";
		s.pageName="Order";
		var s_pageURL="http://simcitysocieties.ea.com/order.php";
		s.pageURL="http://simcitysocieties.ea.com/order.php";
		s.server="";
		s.channel="Order";
		s.pageType="Community";
		s.prop1="Logged Out";
		s.prop2="Order?languageCode=6";
		s.prop3="";
		s.prop4="languageCode=6";
		s.prop5="";
		/* E-commerce Variables */
		s.campaign="";
		s.state="";
		s.zip="";
		s.events="";
		s.products="";
		s.purchaseID="";
		s.eVar1="";
		s.eVar2="";
		s.eVar3="";
		s.eVar4="";
		s.eVar5=""; //-->
		/************* DO NOT ALTER ANYTHING BELOW THIS LINE ! **************/
		var s_code=s.t();if(s_code)document.write(s_code)//--></script>
		<script language='JavaScript' type='text/javascript'><!--
		if(navigator.appVersion.indexOf('MSIE')>=0)document.write(unescape('%3C')+'\!-'+'-')
		//--></script><!--/DO NOT REMOVE/-->
		<!-- End SiteCatalyst code version: H.2. --></div>
<table id="container" align="center" border="0" cellpadding="0" cellspacing="0">
	<tr><td colspan="3"><img src="/images/shadow_top.png" width="100%" height="19" alt=""></td></tr>
	<tr>
		<td height="27" width="24" valign="top" id="topleftshadow"><img src="/images/spacer.gif" width="24"></td>
		
		<td rowspan="2" id="content">
		<div id="header">
			<div id="login">
			<p><a href='?loginForm=true'>Login / Registro</a></p>
			</div>
			
			
			<div id="logo"><a href="/index.php"><img src="/images/logo_sc.png" width="275" height="55"></a></div>
			
			<div id="nav">
				<ul>
				<li><a id="nav0" onMouseover="dropdownmenu(this, event, menu1, '125px')" onMouseout="delayhidemenu()" class="first" href="">&nbsp;</a></li>
				<li><a id="nav1" onMouseover="dropdownmenu(this, event, menu2, '85px')" onMouseout="delayhidemenu()" href="/index.php">Sobre El Juego</a></li>
				
				
								<li><a id="nav3" href="javascript:void(0)" onclick="window.open('https://account.ea.com/reg/entry/subscribe-entry.jsp?site=eaeu&locale=es&ProdId=116439DF8980001BFE86269F&surl=http%3A%2F%2Fsimcitysocieties.ea.com%2Fthankyou.php%3FlanguageCode%3D6&curl=','newsletter','height=600, width=615,scrollbars=no')">Registrarse</a></li>
								<li id="nav4li"><a id="nav4" onMouseover="dropdownmenu(this, event, menu3, '85px')" onMouseout="delayhidemenu()" href="/exchange/mod/index.php">exchange</a></li>
												</ul>
			</div>
			
																							<div id="headerlink"><a target="_blank" href="http://eastore.ea.com/store/eaemea/es_ES/DisplayProductDetailsPage/productID.80737000/pgm.13417800/Currency.EUR">Ordenar por</a></div>
																																		
		</div>
		<div id="contentcontainer">
<div id="maincontent">
	<div id="podtop">&nbsp;</div>
	<div id="podmid"><div>
	
	<div style="width: 675px;">
		
			<img height='28' width='342' src='/images/text_order_scs_destinations.png'><br>
		
				<br>
				<p class="first">
				From unspoiled nature parks with campgrounds and hiking trails to tropical beach resorts with water sports and fine dining, from humble county fairs with hay rides and midway games, to sprawling modern theme parks with all the bells and whistles, you'll build an entire city based on attracting visitors, and keeping them entertained and satisfied.
				<br><br>
				REQUIRES SIMCITY SOCIETIES TO PLAY
				</p><div align="center"></div>
				<p align="center">
				Order the digital download exclusively from the EA Store.<br>
				<a target="_blank" href="http://eastore.ea.com/DRHM/servlet/ControllerServlet?Action=DisplayProductDetailsPage&SiteID=ea&Locale=en_US&Env=BASE&productID=104042800&sourceid=SMPCSD"><img width="380" height="60" border="0" src="/images/eastore_download.png"></a>
				</p>
				<br>
		</div>
		
		<div style="width: 675px;overflow:hidden;margin-top: 10px;background-image: url(/images/horizrule.gif);background-repeat: repeat-x;">&nbsp;</div>
					
	<div style="width: 675px;">
		
			<img height='28' width='220' src='/images/text_order_sc_box.png'><br>
		
				<br>
				<p class="first">
				Build amazing cities with the best of SimCity&trade;! Includes SimCity Societies, SimCity Societies Destinations, SimCity 4, SimCity 4 Rush Hour, Snap City and the Spore Creature Creator, Trial Version.
				</p>
				<br>
				
				<table align="center" id="ordertable"  width="650" border="0" cellpadding="0" cellspacing="0">
				<tr>
					
					<td>
					<h2 style="padding-left: 110px;">Online Retailers</h2>
					<div style="width: 600px;overflow:hidden;padding-left: 110px;"><img style="padding: 8px 0 2px 0" src="/images/horizrule.gif"></div>
					</td>
				</tr>
				</table>
				
				<table align="center" style="padding-left: 10px;" width="550" border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td style="text-align: center;">
							<a target="_blank" href="http://www.walmart.com/catalog/product.do?product_id=9188479"><img style="border: 1px solid white;" src="/images/logo_walmart.gif"></a><br><br>
							<a target="_blank" href="http://www.amazon.com/dp/B0014468XE"><img style="border: 1px solid white;" src="/images/logo_amazon.gif"></a><br><br>
							</td>	
					<td style="padding-left: 30px;text-align: center;" valign="top">
					<a target="_blank" href="http://www.gamestop.com/Catalog/ProductDetails.aspx?product_id=69504"><img style="border: 1px solid white;" src="/images/logo_gamestop.gif"></a><br><br>
					
							<a target="_blank" href="http://www.bestbuy.com/site/olspage.jsp?type=product&id=1210378662943"><img style="border: 1px solid white;" src="/images/logo_bestbuy.gif"></a>
							<br><br>
							
					</td>
				</tr>
				</table>
				
		</div>
		
		<div style="width: 675px;overflow:hidden;margin-top: 10px;background-image: url(/images/horizrule.gif);background-repeat: repeat-x;">&nbsp;</div>
			
	
		<div style="width: 675px;">
		<h1>About</h1>				<br>
				<p class="first">Featuring an all-new, revolutionary feature set, SimCity Societies allows players to create their own kinds of cities, shape their cultures, societal behaviors and environments. Build an artistic city, an Orwellian city, futuristic city, green city, spiritual community or any society you want! With more accessible and innovative choices than before, SimCity Societies is the most versatile city building game.</p>
				<br>
				
				<p align="center">
				
				<a target="_blank" href="http://eastore.ea.com/servlet/ControllerServlet?Action=DisplayPage&Locale=en_US&SiteID=ea&id=ProductDetailsPage&productID=80737000&sourceid=SMPCSS"><img width="380" height="60" border="0" src="/images/eastore_download.png"></a>
				</p>
				<table align="center" id="ordertable"  width="650" border="0" cellpadding="0" cellspacing="0">
				<tr>
					
					<td>
					<h2 style="padding-left: 110px;">Online Retailers</h2>
					<div style="width: 600px;overflow:hidden;padding-left: 110px;"><img style="padding: 8px 0 2px 0" src="/images/horizrule.gif"></div>
					</td>
				</tr>
				</table>
				
				<table align="center" style="padding-left: 10px;" width="550" border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td style="text-align: center;">
							<a target="_blank" href="http://www.walmart.com/catalog/product.do?product_id=6527126"><img style="border: 1px solid white;" src="/images/logo_walmart.gif"></a><br><br>
							<a target="_blank" href="http://www.amazon.com/dp/B000U88UVS"><img style="border: 1px solid white;" src="/images/logo_amazon.gif"></a><br><br>
							<a target="_blank" href="http://www.gamestop.com/Catalog/ProductDetails.aspx?sku=647063"><img style="border: 1px solid white;" src="/images/logo_gamestop.gif"></a>
					</td>	
					<td style="padding-left: 30px;text-align: center;" valign="top">
							<a target="_blank" href="http://www.bestbuy.com/site/olspage.jsp?skuId=8571725&st=simcity&lp=2&type=product&cp=1&id=1188562603999"><img style="border: 1px solid white;" src="/images/logo_bestbuy.gif"></a>
							<br><br>
							<a target="_blank" href="http://eastore.ea.com/servlet/ControllerServlet?Action=DisplayPage&Locale=en_US&SiteID=ea&id=ProductDetailsPage&productID=80737000&sourceid=SMPCSS"><img style="border: 1px solid white;" src="/images/logo_eastore.gif"></a>
					
					</td>
				</tr>
				</table>
				
		</div>
		


	</div></div>
	<div class="clear" id="podbot">&nbsp;</div>
</div>

<div class="clear">&nbsp;</div>
</div>
</td>
		
		
		
		<td height="27" valign="top" id="toprightshadow"><img src="/images/spacer.gif" width="24"></td>
	</tr>
	<tr>
		<td height="27" valign="bottom" id="bottomleftshadow">&nbsp;</td>
		<td height="27" valign="bottom" id="bottomrightshadow">&nbsp;</td>
	</tr>
	
	<tr><td colspan="3"><img src="/images/shadow_bot.png" width="990" height="24" alt=""></td></tr>
	
	<tr><td colspan="3">
	<div id="footer">
					<table align="center" border="0" cellpadding="0" cellspacing="0">
						<tr>
							<td style="vertical-align:middle;">
																							<a style="padding-right: 8px;" target="_blank" class="imglink" href="http://www.pegi.info/"><img alt="PEGI" src="/images/pegi7.gif"></a>
																						
							
														</td>
							
							
						<tr>
							<td style="vertical-align:middle;text-align:center;"><br>
							© 2008 Electronic Arts Inc. Todos los derechos reservados.<br>
							Todas las marcas son propiedad de sus respectivos propietarios<br>
							<a target='_blank' href='http://www.ea.com/global/legal/legalnotice.jsp'>Notas Legales</a> | <a target='_blank' href='http://www.ea.com/global/legal/tos.jsp'>Términos de Servicio</a> | <a target='_blank' href='http://www.ea.com/global/legal/privacy.jsp'>Política de Privacidad</a> | <a target='_blank' href='http://www.ea.com/global/popups/piracy.jsp'>Piratería</a>
							
														</td>
						</tr>
					</table>
					</div>
	
	</td></tr>
</table>


</body>
</html>