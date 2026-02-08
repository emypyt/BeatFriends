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
    if(data.type==="message" && document.URL.includes("messagerie")){
        if(document.querySelector(".convSelectionnee h3").textContent !== data.from){
            const convs = document.querySelectorAll(".conv") ;
            convs.forEach(conv => {
                if(conv.querySelector("h4").textContent === data.from){
                    conv.querySelector("span").textContent = data.content ;
                }
            }) ;
        }
        else{
            const messagesContainer = document.querySelector(".convSelectionnee .messages-container") ;
            const messageElement = document.createElement('div');       
            messageElement.classList.add('message', 'recu');
            messageElement.textContent = data.content ;
            const dateElement = document.createElement('span');
            dateElement.classList.add('date');
            dateElement.textContent = data.date;
            messageElement.appendChild(dateElement);
            messagesContainer.appendChild(messageElement);
        }        
    }

}) ;