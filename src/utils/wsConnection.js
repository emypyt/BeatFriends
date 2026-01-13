window.socket = new WebSocket("wss://beatfriends.sachapitalot.dev/ws") ;
window.socket.addEventListener('open', (event)=>{
    let data ={
        "pseudo" : pseudoUtilisateur,
        "type" : "auth"
    };
    socket.send(JSON.stringify(data)) ;
}) ;

window.socket.addEventListener('message', (event)=>{
    let data = JSON.parse(event.data) ;
    console.log(data) ;
    if(data.type==="notif"){
        if(document.URL.includes("home")){
            paintNotif(data) ;
        }
        else{
            //TODO : changer le header pour voir qu'il y a eu des notificaitons dans la page home
        }
    }

}) ;
