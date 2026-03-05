const div = document.querySelector(".listeNotifs");
const button = document.querySelector("header div.droite").children[1];
const id = new URL(button.href).pathname.split('/').filter(Boolean).pop();

function paintNotif(notification){
    //console.log("Painting notif :", notification) ;
    let idNotif = "notif-"+notification.id_notif ;
    if(document.getElementById(idNotif)){
        return ;
    }

    let divNotif = document.createElement("div") ;
    let paragraphe = document.createElement("p") ;
    let date = document.createElement("span") ;
    paragraphe.textContent = notification["content"] ;
    date.textContent = window.timeAgoEnglish(notification["date_notification"]) ;
    divNotif.appendChild(paragraphe) ;
    divNotif.appendChild(date) ;
    divNotif.className = notification["vue"] ? "vue" : "new" ;
    divNotif.id = "notif-"+notification["id_notif"] ;
    //console.log(notification["type"]) ;
    if(notification["redirection"]){
        divNotif.style.cursor = "pointer";
        divNotif.addEventListener("click", () => {
            console.log("cliquee")
            window.location.href = notification["redirection"];
        });
    }
    if(notification["type"]==="notif"){
        div.insertBefore(divNotif, div.firstChild) ;
        return ;
    }
    div.appendChild(divNotif) ;
}

async function checkNotifs(){
    try {
        const res = await fetch(`/getNotif/${id}`, { method: "GET" });
        const data = await res.json();
        data.forEach(notification => {
            paintNotif(notification) ; 
        })
    } catch (e) {
        //console.error("Erreur notifications :", e);
    }
}
checkNotifs() ;

