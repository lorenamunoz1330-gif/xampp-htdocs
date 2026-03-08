jQuery(document).ready(function($){
    var avatarDiv   = $("#avatar-asistente");
    var convaiID    = avatarDiv.data("convai");
    var avatarType  = avatarDiv.data("avatar-type");

    console.log("ConvaiID:", convaiID, "AvatarType:", avatarType);

    window.addEventListener("message", function(e){
        if(e.data === "UnityLoaded"){ 
            if(convaiID){
                SendMessage("GameManager", "SetConvaiID", convaiID);
            }
            if(avatarType){
                SendMessage("GameManager", "SetAvatarType", avatarType);
            }
        }
    });
});
