
// Import any other script files here, e.g.:
import Globals from './globals.js';
runOnStartup(async runtime =>
{

	const videoElem = Globals.videoElem;
	//document.body.appendChild(videoElem);
	videoElem.style.position = "absolute";
	videoElem.style.left = "0px";
	videoElem.style.top = "0px";
	
	const canvasElement = Globals.tempCanvas;
	
	// Note only setting the width will proportionately resize the video
	// down to show a 320px sized thumbnail, rather than taking up the full
	// size of the video, which could take up the whole screen.
	videoElem.style.width = "320px";
	
	// Code to run on the loading screen.
	// Note layouts, objects etc. are not yet available.
	
	runtime.addEventListener("beforeprojectstart", () => OnBeforeProjectStart(runtime));
});

async function OnBeforeProjectStart(runtime)
{
	// Code to run just before 'On start of layout' on
	// the first layout. Loading has finished and initial
	// instances are created and available to use here.
	Globals.drawingCanvas = runtime.objects.DrawingCanvas.getFirstInstance();
	Globals.runtime = runtime;
	runtime.addEventListener("tick", () => Tick(runtime));
}

function Tick(runtime)
{
	// Code to run every tick
}
