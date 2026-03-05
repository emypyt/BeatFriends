let nbFollowers = parseInt(document.querySelector("#nbFollowers").textContent.split(" ")[0]);
const sabonner = async (e) => {
    const bouton = e.currentTarget;
    const id = document.documentURI.split("/")[4];

    let response;
    try {
        response = await fetch(`/sabonner/${id}`, { method: "POST" });
    } catch (err) {
        console.error("Erreur réseau :", err);
        return;
    }

    if (!response.ok) {
        console.error("Erreur HTTP", response.status);
        return;
    }

    const text = (await response.text()).trim();
    switch (text) {
        case "ami":
            if(bouton.textContent==="Accept the invitation"){
                let response = await fetch(`/creerNotif/accept/${id}`, {method : "POST"}) ;
                if(!response.ok){
                    console.log("Erreur notif") ;
                }
                else{
                    let data = {
                        "id_notif" : (await response.text()).trim(),
                        "type" : "notif",
                        "to" : id ,
                        "date_notification" : new Date().toLocaleString(),
                        "content" : `${pseudoUtilisateur} accept your invitation`,
                        "redirection" : `/profil/${pseudoUtilisateur}`
                    } ;
                    window.socket.send(JSON.stringify(data)) ;
                }
            }
            else if(bouton.textContent==="Follow"){
                let response = await fetch(`/creerNotif/ami/${id}`, {method : "POST"}) ;
                if(!response.ok){
                    console.log("Erreur notif") ;
                }
                else{
                    let data = {
                        "id_notif" : (await response.text()).trim(),
                        "type" : "notif",
                        "to" : id ,
                        "date_notification" : new Date().toLocaleString(),
                        "content" : `${pseudoUtilisateur} is now your friend`,
                        "redirection" : `/profil/${pseudoUtilisateur}`
                    } ;
                    window.socket.send(JSON.stringify(data)) ;
                }
            }
            bouton.textContent = "Unfollow";
            document.querySelector("#nbFollowers").textContent = `${nbFollowers+1} Followers` ;
            nbFollowers++;
            bouton.removeEventListener("click", sabonner);
            bouton.addEventListener("click", desabonner);
            break;

        case "en_attente":
            let response = await fetch(`/creerNotif/attente/${id}`, {method : "POST"}) ;
            if(!response.ok){
                console.log("Erreur notif") ;
            }
            else{
                let data = {
                    "id_notif" : (await response.text()).trim(),
                    "type" : "notif",
                    "to" : id ,
                    "date_notification" : new Date().toLocaleString(),
                    "content" : `${pseudoUtilisateur} wants to become your friend`,
                    "redirection" : `/profil/${pseudoUtilisateur}`
                } ;
                window.socket.send(JSON.stringify(data)) ;
                bouton.textContent = "En attente…";
                bouton.disabled = true;
            }

            break;

        default:
            console.log("Réponse inconnue :", text);
    }
};

const desabonner = async (e) => {
    const bouton = e.currentTarget;
    const id = document.documentURI.split("/")[4];

    let response;
    try {
        response = await fetch(`/desabonner/${id}`, { method: "POST" });
    } catch (err) {
        console.error("Erreur réseau :", err);
        return;
    }

    if (!response.ok) return;
    if((await response.text()).trim()!=="ok"){
        bouton.textContent = "Accept the invitation" ;
    }
    else{
        bouton.textContent = "Follow";
    }

    document.querySelector("#nbFollowers").textContent = `${nbFollowers-1} Followers` ;
    nbFollowers--;
    bouton.removeEventListener("click", desabonner);
    bouton.addEventListener("click", sabonner);
};

try{
    document.querySelector("button#sabonner").addEventListener("click", sabonner);
}
catch (e){
    console.log(e.textContent) ;
}

try{
    document.querySelector("button#desabonner").addEventListener("click", desabonner);
}
catch (e) {
    console.log(e.textContent) ;
}
