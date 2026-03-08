import Globals from "./globals.js";
function onResults(results) {
  Globals.tempCtx.save();
  if(Globals.drawingCanvas == null) Globals.drawingCanvas = Globals.runtime.objects.DrawingCanvas.getFirstInstance();
  const drawingCanvas = Globals.drawingCanvas;
  const canvasElement = Globals.tempCanvas;
  canvasElement.width = drawingCanvas.surfaceDeviceWidth;
  canvasElement.height = drawingCanvas.surfaceDeviceHeight;
  Globals.tempCtx.clearRect(0, 0, canvasElement.width, canvasElement.height);
  Globals.tempCtx.drawImage(
      results.image, 0, 0, canvasElement.width, canvasElement.height);
	  
  if (results.multiHandLandmarks) {
  	if(results.multiHandLandmarks.length < 1){
		Globals.runtime.globalVars.handVisible = false;
  		Globals.runtime.globalVars.posiHandX = 0;
		Globals.runtime.globalVars.posiHandY = 0;
	}
  	for (let index = 0; index < results.multiHandLandmarks.length; index++){
		const classification = results.multiHandedness[index];
      	const isRightHand = classification.label === 'Right';
		//if(isRightHand)
		{
			Globals.runtime.globalVars.handVisible = true;
			Globals.runtime.globalVars.posiHandX = results.multiHandLandmarks[index][0].x;
			Globals.runtime.globalVars.posiHandY = results.multiHandLandmarks[index][0].y;
			//console.log('Mano derecha', index, 'en',results.multiHandLandmarks[index][0].x);
		}
	}
    for (const landmarks of results.multiHandLandmarks) {
	  
      drawConnectors(Globals.tempCtx, landmarks, HAND_CONNECTIONS,
                     {color: '#00FF00', lineWidth: 5});
      drawLandmarks(Globals.tempCtx, landmarks, {color: '#FF0000', lineWidth: 2});
    }
  }
  else{
  	Globals.runtime.globalVars.handVisible = false;
  	Globals.runtime.globalVars.posiHandX = 0;
	Globals.runtime.globalVars.posiHandY = 0;
  }
  drawingCanvas.loadImagePixelData(Globals.tempCtx.getImageData(0, 0, canvasElement.width, canvasElement.height));
  Globals.tempCtx.restore();
}

export function StartCamera(){
	if(Globals.initialized)return;
	const hands = new Hands({locateFile: (file) => {
	  //return `https://cdn.jsdelivr.net/npm/@mediapipe/hands/${file}`;
	  //var url = window.location.href.replace(window.location.pathname, "");
	  //return `${url}/${file}`;
	  return `${location.href.replace(/[^/]*$/, '')}${file}`;
	}});
	hands.setOptions({
	  selfieMode: true,
	  maxNumHands: 1,
	  modelComplexity: 1,
	  minDetectionConfidence: 0.5,
	  minTrackingConfidence: 0.5
	});
	hands.onResults(onResults);
	const videoElement = Globals.videoElem;
	const camera = new Camera(videoElement, {
	  onFrame: async () => {
		await hands.send({image: videoElement});
	  },
	  width: 1280,
	  height: 720
	});
	camera.start();
	Globals.initialized = true;
}
