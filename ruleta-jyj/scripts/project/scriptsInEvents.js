import * as cameraUtils from "./camera_utils.js";
import * as controlUtils from "./control_utils.js";
import * as drawingUtils from "./drawing_utils.js";
import * as Hands from "./hands.js";

import * as HandPose from "./hand_pose.js";
import * as XLSX from "./xlsx.full.min.js";


const scriptsInEvents = {

		async Ruleta_Event1_Act1(runtime, localVars)
		{
			HandPose.StartCamera();
		},

		async Trivia_Event3_Act2(runtime, localVars)
		{
			var arrObject = runtime.objects.Array.getFirstInstance();
			const text = runtime.globalVars.csvText;
			const data = csvToArray(text);
			//var indexPreguntas = runtime.objects.IndexPreguntas.getFirstInstance();
			//document.write(JSON.stringify(data));
			arrObject.setSize(data.length, 6
			, 1);
			
			shuffle(data);
			//indexPreguntas.setSize(data.length, 1, 1);
			
			data.forEach(llenarArrayConstruct);
			
			function llenarArrayConstruct(item, index) {
			  arrObject.setAt(item["pregunta"], index, 0, 0);
			  arrObject.setAt(item["respuesta1"], index, 1, 0);
			  arrObject.setAt(item["respuesta2"], index, 2, 0);
			  arrObject.setAt(item["respuesta3"], index, 3, 0);
			  arrObject.setAt(item["respuesta4"], index, 4, 0);
			  arrObject.setAt(item["correcta"], index, 5, 0);
			  
			  ///console.log(index+". "+item["pregunta"] + "; " + item["respuesta1"]);
			  
			}
			
			function csvToArray(str, delimiter = ";") {
			  // slice from start of text to the first \n index
			  // use split to create an array from string by delimiter
			  const headers = str.slice(0, str.indexOf("\n")).split(delimiter);
			
			  // slice from \n index + 1 to the end of the text
			  // use split to create an array of each csv value row
			  const rows = str.slice(str.indexOf("\n") + 1).split("\n");
			
			  // Map the rows
			  // split values from each row into an array
			  // use headers.reduce to create an object
			  // object properties derived from headers:values
			  // the object passed as an element of the array
			  const arr = rows.map(function (row) {
			    const values = row.split(delimiter);
			    const el = headers.reduce(function (object, header, index) {
			      object[header] = values[index];
			      return object;
			    }, {});
			    return el;
			  });
			
			  // return the array
			  return arr;
			}
			function shuffle(arr){
				var actualIndex = arr.length, randomIndex;
				while(actualIndex != 0){
				randomIndex = Math.floor(Math.random() * actualIndex);
				actualIndex--;
				[arr[actualIndex], arr[randomIndex]] = [arr[randomIndex], arr[actualIndex]];
				}
				return Array;
			}
			
		}

};

self.C3.ScriptsInEvents = scriptsInEvents;

