// position.js
//
/* Notes on creating menus

* When making a new menu, use the ID attribute to name: 1. The DIV which surrounds the entire menu, for example, "<div class='MenuPart' id='menu2'>" and 2. the "connector" piece of the menu, for example, "<img src='/images/nav2/cross_bar.gif' width='15' height='22' vspace='20' id='menu2_1_connector'>".

* In the tables that define the menu, only define the WIDTH attribute for images.  Avoid a line like "<table WIDTH='131'>".  The table will figure out its width by looking at the widths of the images within the table.

* The menu parts must be tables.  Using a <SPAN> or <DIV> to hold a menu choice will confuse the menu system.
*/
// Notes on code
// * I place menu bar buttons over menu bar buttons frames because NS6 only detects
//   mouse movement on the edge of an image.  If this was just IE6, it wouldn't be needed.
// * NS doesn't have onscroll events.

// * The menu system is stored as a tree and g_menuBar is the root.
//   Each node of the tree is a Menu.  Each leaf is a MenuButton.
//   The MenuButtons that are attached directory to the root (level 1)
//   have hilites and urls, the rest do not.

// browser identifcation
var g_isIE6 = document.all ? true : false // document.all is actually supported by IE5
var g_isNS7 = !g_isIE6 && document.getElementById ? true : false // also applies to NS6

var g_content
var g_debug = false

var g_menuBar = new Menu()
g_menuBar._menuCount = 8 // for detecting when onload is complete in MenuState._Set()
g_menuBar._state = new MenuState( g_menuBar )
g_menuBar._prevState = new MenuState( g_menuBar )
// "sticky" means displayed menus don't disappear until mouse moves off root menu button
g_menuBar._sticky = false


g_menuBar._Reset = function()
{
	this._state = new MenuState( g_menuBar )
	this._prevState = new MenuState( g_menuBar )
}

g_menuBar._Place = function()
{
	var leftEdge = GetLeftEdge()
	var topEdge = GetTopEdge()
	var leftAdjust = 0
	var topAdjust = 0
	
	var menuButton1 = this._subMenus[0]._button
	if ( g_isIE6 )
	{
		leftAdjust = 59
		topAdjust = 6
	}
	else if ( g_isNS7 )
	{
		leftAdjust = 57
		topAdjust = 5
	}
	menuButton1.style.left = leftEdge + leftAdjust
	menuButton1.style.top = topEdge + topAdjust

	var menuButton2 = this._subMenus[1]._button
	if ( g_isIE6 )
	{
		leftAdjust = 44
		topAdjust = 8
	}
	else if ( g_isNS7 )
	{
		leftAdjust = 42
		topAdjust = 11
	}
	menuButton2.style.left = leftEdge + leftAdjust
	menuButton2.style.top = parseInt( menuButton1.style.top )
								+ menuButton1.offsetHeight + topAdjust

	var menuButton3 = this._subMenus[2]._button
	if ( g_isIE6 )
	{
		leftAdjust = 31
		topAdjust = 8
	}
	else if ( g_isNS7 )
	{
		leftAdjust = 29
		topAdjust = 11
	}
	menuButton3.style.left = leftEdge + leftAdjust
	menuButton3.style.top = parseInt( menuButton2.style.top )
								+ menuButton2.offsetHeight + topAdjust

	var menuButton4 = this._subMenus[3]._button
	if ( g_isIE6 )
	{
		leftAdjust = 26
		topAdjust = 8
	}
	else if ( g_isNS7 )
	{
		leftAdjust = 24
		topAdjust = 11
	}
	menuButton4.style.left = leftEdge + leftAdjust
	menuButton4.style.top = parseInt( menuButton3.style.top )
								+ menuButton3.offsetHeight + topAdjust

	var menuButton5 = this._subMenus[4]._button
	if ( g_isIE6 )
	{
		leftAdjust = 26
		topAdjust = 8
	}
	else if ( g_isNS7 )
	{
		leftAdjust = 24
		topAdjust = 11
	}
	menuButton5.style.left = leftEdge + leftAdjust
	menuButton5.style.top = parseInt( menuButton4.style.top )
								+ menuButton4.offsetHeight + topAdjust

	var menuButton6 = this._subMenus[5]._button
	if ( g_isIE6 )
	{
		leftAdjust = 31
		topAdjust = 8
	}
	else if ( g_isNS7 )
	{
		leftAdjust = 29
		topAdjust = 11
	}
	menuButton6.style.left = leftEdge + leftAdjust
	menuButton6.style.top = parseInt( menuButton5.style.top )
								+ menuButton5.offsetHeight + topAdjust

	var menuButton7 = this._subMenus[6]._button
	if ( g_isIE6 )
	{
		leftAdjust = 44
		topAdjust = 8
	}
	else if ( g_isNS7 )
	{
		leftAdjust = 42
		topAdjust = 11
	}
	menuButton7.style.left = leftEdge + leftAdjust
	menuButton7.style.top = parseInt( menuButton6.style.top )
								+ menuButton6.offsetHeight + topAdjust

	var menuButton8 = this._subMenus[7]._button
	if ( g_isIE6 )
	{
		leftAdjust = 60
		topAdjust = 8
	}
	else if ( g_isNS7 )
	{
		leftAdjust = 58
		topAdjust = 11
	}
	menuButton8.style.left = leftEdge + leftAdjust
	menuButton8.style.top = parseInt( menuButton7.style.top )
								+ menuButton7.offsetHeight + topAdjust

	// make menu bar visible
	for ( var i = 0; i < this._subMenus.length; ++i )
	{
		this._subMenus[i]._button.style.visibility = "visible"
	}
}

g_menuBar._DisplayMenus = function()
{
	var stateLen = this._state._choices.length
	var prevStateLen = this._prevState._choices.length

	if ( prevStateLen == 0 && stateLen == 0 )
	{
		return
	}
	
	if ( prevStateLen < stateLen )
	{
		for ( var i = prevStateLen + 1; i <= stateLen; ++i )
		{
			var menu = this._state._GetMenu( i )
			if ( menu )
			{
				this._DisplayMenu( menu, i )
			}
		}
	}
	else if ( stateLen < prevStateLen )
	{
		if ( stateLen == 0 && this._sticky )
		{
			this._HideAllMenus()
		}
		else 
		{
			for ( var i = stateLen + 1; i <= prevStateLen; ++i )
			{
				var menu = this._prevState._GetMenu( i )
				if ( menu && ( !this._sticky || menu._hilite ))
				{
					menu._Hide()
				}
				
				// Fix the case (illustrated by this example) where:
				// this._state._choices is 1, 1
				// this._prevState._choices is 1, 0, 3
				// We have to hide this._prevState._choices[1] and display
				// this._state._choices[1]
				var x = i - 1
				if ( 0 < x && this._state._choices[x] != this._prevState._choices[x] )
				{
					var prevMenu = this._prevState._GetMenu( x )
					if ( prevMenu )
					{
						prevMenu._Hide()
						
						var newMenu = this._state._GetMenu( x )
						if ( newMenu )
						{
							this._DisplayMenu( newMenu, x )
						}
					}
				} 
			}
		}
	}
	else
	{
		var recentChoice = stateLen - 1
		
		// Fix the case (illustrated by this example) where the states are
		// 1. 3, 1
		// 2. 3
		// 3. 2
		// The menu specified by 3, 1 is not hidden, if we're in sticky. 
		if ( recentChoice == 0 && this._sticky )
		{
			this._HideAllMenus()
		}
		
		if ( this._prevState._choices[ recentChoice ] != this._state._choices[ recentChoice ])
		{
			// hide previous menu
			var menu = this._prevState._GetMenu()
			if ( menu )
			{
				menu._Hide()
			}

			// show current menu
			menu = this._state._GetMenu()
			if ( menu )
			{
				this._DisplayMenu( menu, stateLen )
			}
		}
	}
}

g_menuBar._DisplayMenu = function( menu, level )
{
	if ( !menu || !menu._button || !level ) { Error( "g_menuBar._DisplayMenu()" ); return }
	
	var left = GetAbsLeft( menu._button.id )
	var top =  GetAbsTop( menu._button.id )

	if ( level == 1 )
	{
		var leftNudge = 0
		if ( g_isIE6 )
		{
			leftNudge = 4
		}
		else if ( g_isNS7 )
		{
			leftNudge = 2
		}

		left = GetLeftEdge() + leftNudge
		top -= 6
	}
	else if ( 1 < level && menu._table )
	{
		left += menu._button.offsetWidth

		if ( menu._button.id == "menuButton2_1" )
		{
			top += 12
		}
		else
		{
			top += 3
		}
	}
	else { Error("_DisplayMenu()"); return }
	
	menu._Place( left, top )
	menu._Display()
}

g_menuBar._HideAllMenus = function()
{
	if ( !this._subMenus || this._subMenus.length == 0 ) { return }
	for ( var i = 0; i < this._subMenus.length; ++i )
	{
		this._subMenus[i]._Hide(true)
	}
}
		
// MenuState constructor
// menuState is optional
function MenuState( menuBar, menuState )
{
	if ( !menuBar ) { Error( "MenuState 1" ); return }

	this._menuBar = menuBar
	this._choices = new Array()
	
	// make up for browsers that don't have Array().push() and pop()
	if ( !this._choices.push )
	{
		this._choices.push = function( el )
		{
			this[ this.length ] = el
		}
	}
	if ( !this._choices.pop )
	{
		this._choices.pop = function()
		{
			if ( this.length == 0 ) { Error( "MenuState._choices.pop" ); return }
			--this.length
		}
	}

	if ( menuState && 0 < menuState.length )
	{
		this._choices = menuState.slice( 0, menuState.length )
	}
	
	this._GetMenu = function( menuDepth )
	{
		if ( !this._menuBar || !this._choices )
			{ Error( "GetMenu 1"); return null }
	
		if ( this._choices.length == 0 ) { return null }
	
		if ( !menuDepth )
		{		
			menuDepth = this._choices.length
		}
		else if ( menuDepth <= 0 || this._choices.length < menuDepth )
			{ Error( "GetMenu 2" ); return null }
		
		var menu = this._menuBar
		for ( var i = 0; i < menuDepth; ++i )
		{
			var choice = this._choices[ i ]
			if ( choice < 0 || menu._subMenus.length <= choice )
				{ Error( "GetMenu 3" ); return null }
		
			menu = menu._subMenus[ choice ]
			if ( !menu ) { Error( "GetMenu 4" ); return null }
		}
		
		return menu
	}

	this._Set = function( x, y )
	{
		if ( this._menuBar._subMenus.length != this._menuBar._menuCount )
		{
			// onload hasn't fired yet
			return false
		}
		
		// savedState ensure that this._menuBar._prevStat is only set once (avoid redundant memory allocation)
		var savedState = false
					
		while ( 0 < this._choices.length )
		{
			var menu = this._GetMenu()
			if ( !menu ) { Error( "_Set 1" ); return false }
			if ( menu._subMenus )
			{
				for ( var i = 0; i < menu._subMenus.length; ++i )
				{
					var subMenu = menu._subMenus[ i ]
					if ( subMenu._InButton( x, y ))
					{
						if ( !savedState )
						{
							this._menuBar._prevState = new MenuState( this._menuBar, this._choices )
						}
						this._choices.push( i )
						return true
					}
				}
			}

			if ( menu._InButton( x, y ) || menu._InMenu( x, y ))
			{
				return true
			}

			if ( !savedState )
			{
				this._menuBar._prevState = new MenuState( this._menuBar, this._choices )
				savedState = true
			}

			this._choices.pop()
		}
		
		// check the menu bar
		for ( var i = 0; i < this._menuBar._subMenus.length; ++i )
		{
			var menu = this._menuBar._subMenus[ i ]
			if ( !menu ) { Error("_Set 2"); continue }
			if ( !menu._subMenus && !menu._hilite ) { continue }
			
			if ( menu._InButton( x, y ))
			{
				if ( !savedState )
				{
					this._menuBar._prevState = new MenuState( this._menuBar, this._choices )
				}
				this._choices.push( i )
				return true
			}
		}
		
		return false
	}
}

/*	IMenuPart
	_Place(x,y)
	_Display()
	_Hide(hideSubMenus)
	_InButton()
	_InMenu()
	_Describe()
	
	Menu and MenuButton instantiate IMenuPart
*/


// Menu constructor
function Menu( buttonName, tableName, connectorName )
{
	this._button = document.getElementById( buttonName )
	this._table = document.getElementById( tableName )
	this._connector = document.getElementById( connectorName )
	this._subMenus = new Array()

	if ( !this._subMenus.push )
	{
		this._subMenus.push = function( el )
		{
			this[ this.length ] = el
		}
	}
	
	// this function assumes that _table  exists, but not connector
	this._Place = function( x, y )
	{
		if ( !this._table ) { Error( "_Place\n" + this._Describe() ); return }
	
		var left = x
		var top = y
		if ( this._connector )
		{
			top -= this._connector.offsetTop
		}
		else if ( this._button )
		{
			top -= this._button.offsetTop
		}

		this._table.style.left = left
		this._table.style.top = top
	}
	
	this._Display = function()
	{
		// do not display _button, assume that _connector is contained by _table
		if ( this._table )
		{
			this._table.style.visibility = "visible"
		}
		else if ( this._connector )
		{
			this._connector.style.visibility = "visible"
		}
	}
	
	this._Hide = function( hideSubMenus )
	{
		if ( hideSubMenus )
		{
			if ( this._subMenus && 0 < this._subMenus.length )
			{
				for ( var i = 0; i < this._subMenus.length; ++i )
				{
					this._subMenus[i]._Hide( hideSubMenus )
				}
			}
		}
		
		// do not hide _button, assume that _connector is contained by _table
		if ( this._table )
		{
			this._table.style.visibility = "hidden"
		}
		else if ( this._connector )
		{
			this._connector.style.visibility = "hidden"
		}
		else if ( this._button )
		{
			this._button.style.visibility = "hidden"	
		}
	}
	
	this._InMenu = function( x, y )
	{
		// mouse is over connector or table

		if ( !this._table ) { return false }

		// This first if part implements functionality requested by Caryl.
		// It allows a user to go from a first level menu to a second level menu
		// while not keeping the mouse pointer over the _connector.  All that is
		// required is that the pointer remain over the _table.
		if ( this._button && 0 <= this._button.id.indexOf( "_" ))
		{
			var left = GetAbsLeft( this._table.id )
			var top = GetAbsTop( this._table.id )
			var right = left + this._table.offsetWidth
			var bottom = top + this._table.offsetHeight
			return left <= x && x <= right && top <= y && y <= bottom
		}
		else if ( this._connector )
		{
			var left = GetAbsLeft( this._connector.id )
			var top = GetAbsTop( this._connector.id )
			var right = left + this._connector.offsetWidth
			if ( g_isIE6 )
			{
				++right
			}
			var bottom = top + this._connector.offsetHeight
			if ( left <= x && x <= right && top <= y && y <= bottom )
			{
				return true
			}
			var oldLeft = left
			left = right
			right = oldLeft + this._table.offsetWidth
			top = GetAbsTop( this._table.id )
			bottom = top + this._table.offsetHeight
			return left <= x && x <= right && top <= y && y <= bottom
		}
		else if ( this._button )
		{
			var left = GetAbsLeft( this._button.id )
			var top = GetAbsTop( this._button.id )
			var right = left + this._button.offsetWidth
			var bottom = top + this._button.offsetHeight
			if ( left <= x && x <= right && top <= y && y <= bottom )
			{
				return true
			}
			var oldLeft = left
			left = right
			right = oldLeft + this._table.offsetWidth
			top = GetAbsTop( this._table.id )
			bottom = top + this._table.offsetHeight
			return left <= x && x <= right && top <= y && y <= bottom
		}

		return false
	}
	
	this._InButton = function( x, y )
	{
		if ( !this._button ) { Error("Menu._InButton"); return false }
		var left = GetAbsLeft( this._button.id )
		var top = GetAbsTop( this._button.id )
		var right = left + this._button.offsetWidth
		var bottom = top + this._button.offsetHeight
		return left <= x && x <= right && top <= y && y <= bottom
	}	
	
	this._Describe = function( suppressAlert )
	{
		var s = "Menu object:\n"
		if ( this._button )
		{
			s += "_button: " + this._button.id +" ("
				+ parseInt( this._button.style.left ) +","+ parseInt( this._button.style.top ) +") ("
				+ this._button.offsetWidth +","+ this._button.offsetHeight +") ("
				+ GetAbsLeft( this._button.id ) +","+ GetAbsTop( this._button.id ) +")\n"
		}
		else
		{
			s += "Root Menu\n"
		}
		if ( this._table )
		{
			s += "_table: " + this._table.id + " ("
				+ parseInt( this._table.style.left ) +","+ parseInt( this._table.style.top ) +") ("
				+ this._table.offsetWidth +","+ this._table.offsetHeight +") ("
				+ GetAbsLeft( this._table.id ) +","+ GetAbsTop( this._table.id ) +")\n"
		}
		if ( this._connector )
		{
			s += "_connector: " + this._connector.id + " ("
				+ parseInt( this._connector.style.left ) +","
				+ parseInt( this._connector.style.top ) +") ("
				+ this._connector.offsetWidth +","+ this._connector.offsetHeight +") ("
				+ GetAbsLeft( this._connector.id ) +","+ GetAbsTop( this._connector.id ) +")\n"
		}
		if ( 0 < this._subMenus.length )
		{
			s += "_subMenus:\n"
			var i = 0
			while ( i < this._subMenus.length )
			{
				s += this._subMenus[i]._Describe( true )
				++i
			}
		}
		if ( !suppressAlert )
		{
			alert( s )
		}
		return s
	}
}


// MenuButton constructor
// The only MenuButtons that should have hilites or urls are the level 1 menus
// that have no submenus.
function MenuButton( buttonName, hiliteName, url )
{
	this._button = document.getElementById( buttonName )
	this._hilite = document.getElementById( hiliteName )
	this._url = url
	
	// this function assumes that _table and _connector exist
	this._Place = function( x, y )
	{
		if ( !this._hilite || !this._hilite.style ) { return }
		this._hilite.style.left = x
		this._hilite.style.top = y
	}
	
	this._Display = function()
	{
		if ( !this._hilite || !this._hilite.style ) { return }
		this._hilite.style.visibility = "visible"
	}
	
	this._Hide = function()
	{
		if ( !this._hilite || !this._hilite.style ) { return }
		this._hilite.style.visibility = "hidden"
	}
	
	this._InMenu = function( x, y )
	{
		return false
	}
	
	this._InButton = function( x, y )
	{
		if ( !this._button ) { Error("MenuButton._InButton"); return false }
		var left = GetAbsLeft( this._button.id )
		var top = GetAbsTop( this._button.id )
		var right = left + this._button.offsetWidth
		var bottom = top + this._button.offsetHeight
		return left <= x && x <= right && top <= y && y <= bottom
	}
	
	this._Describe = function( suppressAlert )
	{
		var s = "MenuButton object:\n"
		s += "_button: " + this._button.id +" ("
			+ parseInt( this._button.style.left ) +","+ parseInt( this._button.style.top ) +") ("
			+ this._button.offsetWidth +","+ this._button.offsetHeight +") ("
			+ GetAbsLeft( this._button.id ) +","+ GetAbsTop( this._button.id ) +")\n"
		if ( this._hilite )
		{
			s += "_hilite: " + this._hilite.id +" ("
				+ parseInt( this._hilite.style.left ) +","+ parseInt( this._hilite.style.top ) +") ("
				+ this._hilite.offsetWidth +","+ this._hilite.offsetHeight +") ("
				+ GetAbsLeft( this._hilite.id ) +","+ GetAbsTop( this._hilite.id ) +")\n"
		}
		if ( this._url )
		{
			s += "_url: " + this._url + "\n"
		}
		if ( !suppressAlert )
		{
			alert( s )
		}
		return s
	}
}


function OnMouseEvent( ev )
{
	var x = 0
	var y = 0
	
	if ( g_isIE6 )
	{
		x = event.x + document.body.scrollLeft
		y = event.y + document.body.scrollTop
	}
	else if ( g_isNS7 )
	{
		x = ev.pageX
		y = ev.pageY
	}

	g_menuBar._state._Set( x, y )
	g_menuBar._DisplayMenus()
}


function OnResize()
{
	g_menuBar._Reset()
	g_menuBar._HideAllMenus()
	g_menuBar._Place()
	PlaceContent()
	g_menuBar._DisplayMenus()
	
	if ( document.getElementById( "ticker" ))
	{
		var left = GetAbsLeft( "ticker" )
		var top = GetAbsTop( "ticker" ) + 4
		g_ticker._MoveTo( left, top )
	}
}

function GetLeftEdge()
{
	var leftEdge = ( document.body.offsetWidth - document.getElementById( "foreground" ).width ) / 2
	
	var adjust = 0
	if ( g_isIE6 )
	{
		adjust = 100
	}
	else if ( g_isNS7 )
	{
		adjust = 81
	}
	
	// compensate for IE6 at 800x600 resolution
	if ( adjust > leftEdge )
	{
		return 7
	}
	
	return leftEdge - adjust
}

function GetTopEdge()
{
	var topEdge = GetAbsTop( "menuBar1_frame" )
	
	var adjust = 0
	if ( g_isIE6 )
	{
		adjust = 0
	}
	else if ( g_isNS7 )
	{
		adjust = 1
	}
	
	return topEdge + adjust
}

function GetAbsLeft( elementName )
{
	var el = document.getElementById( elementName )
	if ( !el )
	{
		Error( "GetAbsLeft" )
		return 0
	}
	var left = 0
	while ( el )
	{
		left += el.offsetLeft
		el = el.offsetParent
	}
	return left
}

function GetAbsTop( elementName )
{
	var el = document.getElementById( elementName )
	if ( !el )
	{
		Error( "GetAbsTop" )
		return 0
	}
	var top = 0
	while ( el )
	{
		top += el.offsetTop
		el = el.offsetParent
	}
	return top
}

function PlaceContent()
{
	var foreground = document.getElementById( "foreground" )

	// set g_content.style.left
	var leftEdge = ( document.body.offsetWidth - foreground.width ) / 2
	var farthestLeft = 0

	if ( g_isIE6 )
	{
		leftEdge += 42
		farthestLeft = 150
	}
	else if ( g_isNS7 )
	{
		leftEdge += 61
		farthestLeft = 147
	}
		
	if ( leftEdge < farthestLeft )
	{
		leftEdge = farthestLeft
	}

	g_content.style.left = leftEdge
	
	// set g_content.style.top
	var topEdge = GetAbsTop( "menuBar1_frame" )
	var topAdjust =  15
	g_content.style.top = topEdge + topAdjust
	
	g_content.style.visibility = "visible"
	foreground.style.visibility = "visible"
}

function Initialize()
{
	g_content = document.getElementById( "content" )

	var menu2_1 = new Menu( "menuButton2_1", "menu2_1", "menu2_1_connector" )
	var menu2 = new Menu( "menuButton2", "menu2", "menu2_loop" )
	var menu2_3 = new Menu( "menuButton2_3", "menu2_3", "menu2_3_connector" )
	menu2._subMenus.push( menu2_1 )
	menu2._subMenus.push( menu2_3 )

	var menu4_1 = new Menu( "menuButton4_1", "menu4_1", "menu4_1_connector" )
	var menu4_3 = new Menu( "menuButton4_3", "menu4_3", "menu4_3_connector" )
	var menu4 = new Menu( "menuButton4", "menu4", "menu4_loop" )
	menu4._subMenus.push( menu4_1 )
	menu4._subMenus.push( menu4_3 )
	
	var menu5_1 = new Menu( "menuButton5_1", "menu5_1", "menu5_1_connector" )
	var menu5_2 = new Menu( "menuButton5_2", "menu5_2", "menu5_2_connector" )
	var menu5 = new Menu( "menuButton5", "menu5", "menu5_loop" )
	menu5._subMenus.push( menu5_1 )
	menu5._subMenus.push( menu5_2 )
	
	var menu6_1 = new MenuButton( "menuButton6_1" )
	var menu6_2 = new MenuButton( "menuButton6_2" )
	var menu6 = new Menu( "menuButton6", "menu6", "menu6_loop" )
	menu6._subMenus.push( menu6_1 )
	menu6._subMenus.push( menu6_2 )

	var menu8_1 = new MenuButton( "menuButton8_1" )
	var menu8_2 = new MenuButton( "menuButton8_2" )
	var menu8_3 = new MenuButton( "menuButton8_3" )
	var menu8_4 = new MenuButton( "menuButton8_4" )
	var menu8 = new Menu( "menuButton8", "menu8", "menu8_loop" )
	menu8._subMenus.push( menu8_1 )
	menu8._subMenus.push( menu8_2 )
	menu8._subMenus.push( menu8_3 )
	menu8._subMenus.push( menu8_4 )

	var menu1 = new MenuButton( "menuButton1", "menuButton1_hi", "/" )
	var menu3 = new MenuButton( "menuButton3", "menuButton3_hi", "/tipstricks/tipsntricks.php" )
	var menu7 = new MenuButton( "menuButton7", "menuButton7_hi", "/exchange/lots/" )

	g_menuBar._subMenus.push( menu1 )
	g_menuBar._subMenus.push( menu2 )
	g_menuBar._subMenus.push( menu3 )
	g_menuBar._subMenus.push( menu4 )
	g_menuBar._subMenus.push( menu5 )
	g_menuBar._subMenus.push( menu6 )
	g_menuBar._subMenus.push( menu7 )
	g_menuBar._subMenus.push( menu8 )

	if ( g_isNS7 )
	{
		document.body.addEventListener( "mouseover", OnMouseEvent, false )
		document.body.addEventListener( "mouseout", OnMouseEvent, false )
		document.body.addEventListener( "mousemove", OnMouseEvent, false )
		document.body.addEventListener( "click", OnClick, false )
		document.body.addEventListener( "resize", OnResize, false )
		//apparently, NS6 doesn't do onscroll events
	}
}

function Error( s )
{
	if ( g_debug ) { alert( "Error:\n" + s ) }
}

function OnClick()
{
	var menu = g_menuBar._state._GetMenu()
	if ( !menu || !menu._url ) { return }
	window.location.href = menu._url
}

function OnLoad()
{
	Initialize()
	g_menuBar._Place()
	PlaceContent()

	if ( document.getElementById( "ticker" ))
	{
		StartTheTicker()
	}
	
/* testing
	g_menuBar._Describe()
*/
}

function StartTheTicker()
{
	var left = GetAbsLeft( "ticker" )
	var top = GetAbsTop( "ticker" ) + 4
	var width = document.getElementById( "ticker" ).offsetWidth
	var height = document.getElementById( "ticker" ).offsetHeight - 7
	
	g_ticker = new Ticker( "g_ticker", left, top, width, height, 3, 60, 2000 )
	g_ticker._Append( "tickerMsg1" )
	g_ticker._Append( "tickerMsg2" )
	g_ticker._Append( "tickerMsg3" )
	g_ticker._Append( "tickerMsg4" )

	g_ticker._Start()
}


