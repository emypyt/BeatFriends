window.socket = new WebSocket("wss://beatfriends.sachapitalot.dev/ws") ;
window.socket.addEventListener('open', (event)=>{
    let data ={
        "pseudo" : pseudoUtilisateur,
        "type" : "auth"
    };
    socket.send(JSON.stringify(data)) ;
}) ;

window.socket.addEventListener('message', (event)=>{
    let data = event.data ;
console.log(data);
    data = JSON.parse(data) ;
    if(data.type==="notif" && !data.content.includes(pseudoUtilisateur)){
        if(document.URL.includes("home")){
            console.log(data) ;
            paintNotif(data) ;
        }
        else{
           document.querySelector("header div.droite a:first-child").classList.add("nouvelle-notif") ;
           
        }
    }
    
    if(data.type==="message" && document.URL.includes("messagerie")){
            const convs = document.querySelectorAll(".conv") ;
            convs.forEach(conv => {
                if(conv.querySelector("h4").textContent === data.from){
                    conv.querySelector("span").textContent = data.content ;
                }
            }) ;
            const messagesContainer = document.querySelector(".convSelectionnee .messages-container") ;
            const messageElement = document.createElement('div');       
            messageElement.classList.add('message', 'recu');

            const contentElem = document.createElement("p");
            contentElem.textContent = data.content;
            
            const dateElement = document.createElement('span');
            dateElement.classList.add('date');
            dateElement.textContent = window.timeAgoEnglish(data.date);

            messageElement.appendChild(dateElement);
            messageElement.appendChild(contentElem) ;
            messagesContainer.appendChild(messageElement);
            messagesContainer.scrollTop = messagesContainer.scrollHeight ; 
               
    }
    else{
        document.querySelector("header div.droite a:first-child").classList.add("nouvelle-notif") ;
    }

}) ;
