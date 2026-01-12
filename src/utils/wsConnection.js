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
    console.log(data) ;
}) ;