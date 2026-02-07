window.socket = new WebSocket("ws://localhost:8080") ;
window.socket.addEventListener('open', (event)=>{
    let data ={
        "pseudo" : pseudoUtilisateur,
        "type" : "auth"
    };
    socket.send(JSON.stringify(data)) ;
}) ;

window.socket.addEventListener('message', (event)=>{
    let data = event.data ;
    data = JSON.parse(data) ;
    if(data.type==="notif" && !data.content.includes(pseudoUtilisateur)){
        if(document.URL.includes("home")){
            console.log(data) ;
            paintNotif(data) ;
        }
        else{
           document.querySelector("header div.droite a:nth-child(1)").style.backgroundColor = "rgb(39, 5, 202)" ;
        }
    }
    if(data.type==="message"){

    }

}) ;