const div = document.querySelector(".listeNotifs");
const button = document.querySelector("header div.droite").children[2];
const id = new URL(button.href).pathname.split('/').filter(Boolean).pop();

function paintNotif(notification){
    let idNotif = "notif-"+notification.id_notif ;
    if(document.getElementById(idNotif)){
        return ;
    }

    let divNotif = document.createElement("div") ;
    let paragraphe = document.createElement("p") ;
    let date = document.createElement("span") ;
    paragraphe.textContent = notification["content"] ;
    date.textContent = notification["date_notification"] ;
    divNotif.appendChild(paragraphe) ;
    divNotif.appendChild(date) ;
    divNotif.className = notification["vue"] ? "vue" : "new" ;
    divNotif.id = "notif-"+notification["id_notif"] ;
    div.appendChild(divNotif) ;
    while(div.children.length > 10){
        div.removeChild(div.firstChild) ;
    }
}

async function checkNotifs(){
    try {
        const res = await fetch(`/getNotif/${id}`, { method: "POST" });
        const data = await res.json();
        data.forEach(notification => {
            paintNotif(notification) ;
        })
    } catch (e) {
        console.error("Erreur notifications :", e);
    }
}
checkNotifs() ;


