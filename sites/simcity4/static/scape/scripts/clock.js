// clock.js
//
// used to implement a timer in the form of DD:HH:MM that either measures elapsed time or remaining 
// time based on the values sent to the startClock function
//

var TIME_REMAINING = "-";
var TIME_ELAPSED = "+";		
var CLOCK_UPDATE_TIME_INTERVAL = 30000;	

var time = 0;
var lastUpdate = new Date().getTime();
var direction = TIME_ELAPSED;
var clockEltId;
var clockTimer = 0;

// called by the timer to update the display
function updateTimeDisplay()
{
	var now = new Date().getTime();
	var sinceLastCallToThisFunction = now - lastUpdate;
	
	if ( direction == TIME_REMAINING )
	{
		time -= sinceLastCallToThisFunction;
	} 
	else
	{
		time += sinceLastCallToThisFunction;
	}
	lastUpdate = now;
	
	// calculate the days
	var days = Math.floor(time/86400000.0);
	var daysStr = days.toString();
	if(days < 10){daysStr = "0" + daysStr;}
	
	// calculate the hours
	var hours = Math.floor((time/3600000.0) - (days*24.0));
	var hoursStr = hours.toString();
	if(hours < 10){hoursStr = "0" + hoursStr;}
	
	// calculate the minutes
	var mins = Math.floor((time/60000.0) - (hours*60.0) - (days*1440.0));
	var minsStr = mins.toString();
	if(mins < 10){minsStr = "0" + minsStr;}
	
	if ( 0 <= days && 0 <= hours && 0 <= mins )
	{
		setEltContent(getElt(clockEltId),daysStr + "d : " + hoursStr + "h : " + minsStr + "m",false);
		
		if ( direction == TIME_REMAINING && days == 0 && hours == 0 && mins == 0 )
		{
			usersCityTileNo = -1;
			
			// push "have joined" buttons back
			document.getElementById("m_join").style.zIndex = 5;
			
			setMayorMode(false);
		}
	}
	// else { alert( "updateTimeDisplay: "+ daysStr + "d : " + hoursStr + "h : " + minsStr + "m" ) }
}

// starts the clock with the specified time (ms), time direction and target element id
function startClock(t,dir,eltId){
	time = t;
	direction = dir;
	clockEltId = eltId;
	clockTimer = setInterval("updateTimeDisplay()",CLOCK_UPDATE_TIME_INTERVAL);
	updateTimeDisplay();
}

// stops the clock
function stopClock()
{
	if ( clockTimer != 0 )
	{
		clearInterval(clockTimer);
	}
}
