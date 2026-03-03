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
    date.textContent = timeAgoEnglish(notification["date_notification"]) ;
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

function timeAgoEnglish(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const secondsAgo = Math.floor((now - date) / 1000);

    if (secondsAgo < 60) {
        return `${secondsAgo} seconds ago`;
    }
    const minutesAgo = Math.floor(secondsAgo / 60);
    if (minutesAgo < 60) {
        return `${minutesAgo} minutes ago`;
    }
    const hoursAgo = Math.floor(minutesAgo / 60);
    if (hoursAgo < 24) {
        return `${hoursAgo} hours ago`;
    }
    const daysAgo = Math.floor(hoursAgo / 24);
    if (daysAgo < 7) {
        return `${daysAgo} days ago`;
    }
    if(daysAgo < 365){

    const strDate = date.toLocaleDateString('en-US', {day: 'numeric',  month: 'long' });
    return strDate;
    }
    const strDate = date.toLocaleDateString('en-US', { day: 'numeric', month: 'long',  year: 'numeric' });
    return strDate;
}