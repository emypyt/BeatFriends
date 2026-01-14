window.socket = new WebSocket("ws://localhost:8080") ;
window.socket.addEventListener('open', (event)=>{
    let data ={
        "pseudo" : pseudoUtilisateur,
        "type" : "auth"
    };
    socket.send(JSON.stringify(data)) ;
}) ;

window.socket.addEventListener('message', (event)=>{
    let data = JSON.parse(event.data) ;
    console.log(data.content.includes(pseudoUtilisateur)) ;
    if(data.type==="notif" && !data.content.includes(pseudoUtilisateur)){
        if(document.URL.includes("home")){
            paintNotif(data) ;
        }
        else{
            //TODO : changer le header pour voir qu'il y a eu des notificaitons dans la page home
        }
    }

}) ;