<Base HRef="http://www.simcity.com/postcard/">
<HTML>
<HEAD>
<TITLE>SimCity3000 Postcard</TITLE>
<SCRIPT LANGUAGE="javascript">
function shots(desktopURL, shotpage)
{
    var newURL = 'http://www.simcity.com/postcard/' + desktopURL;
    desktop =window.open(newURL,shotpage,"toolbar=no,location=no,status=no,menubar=no,scrollbars=no,width=520,height=470,resizable=no");
}
</SCRIPT>

</HEAD>
<BODY TEXT="#000000" BGCOLOR="#CAD4F7" LINK="#000099" VLINK="#000000" BACKGROUND="../images/content_background.jpg">
<!--Not Submitted
No From Name
No From Email
No To Name
No To Email
No Face
No Message
-->

<FORM ACTION="http://www.simcity.com/cgi-bin/makepostcard.pl" METHOD="post">
<CENTER>
<TABLE>
<TR>
	<TD ALIGN="LEFT" VALIGN="TOP" ROWSPAN="20">
			<IMG SRC="../images/cleardot.gif" WIDTH="10" HEIGHT="200">
	</TD>
	<TD ALIGN="LEFT" VALIGN="TOP" COLSPAN="3">
	<IMG SRC="../images/postcard_subhead.gif" BORDER="0" WIDTH="540" HEIGHT="25" ALT="Postcards">
	<BR>
	Now you can send a SimCity 3000 postcard to a friend! It's Easy! Just choose from one of the Postcards below, enter the "From" and "To" info, enter a message and hit "Send Postcard." 
<P>
Click on any of the images to see the full-sized postcard.<BR>&nbsp;
	</TD>
</TR>
	
<TR>

	<TD><A HREF="javascript:shots('face1.html', 'first')"><IMG SRC="faces/smface1.jpg" BORDER="0" WIDTH="150" HEIGHT="105" ALT="Postcard 1"></A></TD>
	<TD><A HREF="javascript:shots('face2.html', 'second')"><IMG SRC="faces/smface2.jpg" BORDER="0" WIDTH="150" HEIGHT="105" ALT="Postcard 2"></A></TD>
	<TD><A HREF="javascript:shots('face3.html', 'third')"><IMG SRC="faces/smface3.jpg" BORDER="0" WIDTH="150" HEIGHT="105" ALT="Postcard 3"></A></TD>
</TR>
<TR>
	<TD><CENTER><INPUT TYPE="radio" NAME="postcardFace" CHECKED VALUE="face1.jpg" ></CENTER></TD>
	<TD><CENTER><INPUT TYPE="radio" NAME="postcardFace" VALUE="face2.jpg" ></CENTER></TD>
	<TD><CENTER><INPUT TYPE="radio" NAME="postcardFace" VALUE="face3.jpg" ></CENTER></TD>
</TR>
<TR>
	<TD><A HREF="javascript:shots('face4.html', 'fourth')"><IMG SRC="faces/smface4.jpg" BORDER="0" WIDTH="150" HEIGHT="105" ALT="Postcard 4"></A></TD>
	<TD><A HREF="javascript:shots('face5.html', 'fifth')"><IMG SRC="faces/smface5.jpg" BORDER="0" WIDTH="150" HEIGHT="105" ALT="Postcard 5"></A></TD>
	<TD><A HREF="javascript:shots('face6.html', 'six')"><IMG SRC="faces/smface6.jpg" BORDER="0" WIDTH="150" HEIGHT="105" ALT="Postcard 6"></A></TD>
</TR>
<TR>
	<TD><CENTER><INPUT TYPE="radio" NAME="postcardFace" VALUE="face4.jpg" ></CENTER></TD>
	<TD><CENTER><INPUT TYPE="radio" NAME="postcardFace" VALUE="face5.jpg" ></CENTER></TD>
	<TD><CENTER><INPUT TYPE="radio" NAME="postcardFace" VALUE="face6.jpg" ></CENTER></TD>
</TR>
</TABLE>

<BR>

<TABLE CELLPADDING="0" CELLSPACING="0">
<TR>
	<TD><CENTER><H2>From</H2></CENTER></TD>
	<TD><CENTER><H2>To</H2></CENTER></TD>
</TR>
<TR>
	<TD><INPUT TYPE="text" NAME="postcardFromName" SIZE="32" MAXLENGTH="64" VALUE=""></TD>
	<TD><INPUT TYPE="text" NAME="postcardToName" SIZE="32" MAXLENGTH="64" VALUE=""></TD>
</TR>
<TR>
	<TD VALIGN="top"><FONT SIZE="1" FACE="helvetica, arial"><B>NAME OF SENDER</B></FONT><BR><BR></TD>
	<TD VALIGN="top"><FONT SIZE="1" FACE="helvetica, arial"><B>NAME OF RECEIVER</B></FONT><BR><BR></TD>
</TR>
<TR>
	<TD><INPUT TYPE="text" NAME="postcardFromEmail" SIZE="32" MAXLENGTH="64" VALUE=""></TD>
	<TD><INPUT TYPE="text" NAME="postcardToEmail" SIZE="32" MAXLENGTH="64" VALUE=""></TD>
</TR>
<TR>
	<TD VALIGN="top"><FONT SIZE="1" FACE="helvetica, arial"><B>EMAIL OF SENDER</B></FONT><BR><BR></TD>
	<TD VALIGN="top"><FONT SIZE="1" FACE="helvetica, arial"><B>EMAIL OF RECEIVER</B></FONT><BR><BR></TD>
</TR>

</TABLE>

<TEXTAREA NAME="postcardMessage" COLS="40" ROWS="10"></TEXTAREA><BR>

<BR>

<INPUT TYPE="submit" NAME="submit-button" VALUE="Send Postcard"><BR>
</FORM>

</CENTER>
<P>
<CENTER><FONT SIZE="2"><B><A HREF="javascript:shots1('../copyright_info.html')">&copy; Electronic Arts. All Rights Reserved.</A></B></FONT></CENTER><P>
</BODY>
</HTML>

