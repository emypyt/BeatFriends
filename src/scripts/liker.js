const like = async (evt) => {
    const target = evt.target;
    const boutonLike = target.closest('.like');
    if (!boutonLike) return;
    const article = boutonLike.closest("article");
    const id = article.id;

    if (boutonLike.disabled) return;
    boutonLike.disabled = true;

    try {
        const reponse = await fetch(`/liker/${parseInt(id)}`, { method: 'POST' });

        if (!reponse.ok) {
            console.error("Erreur serveur");
            return;
        }

        const resultat = (await reponse.text()).trim();
        const icon = boutonLike.querySelector("i");
        const compteur = boutonLike.nextElementSibling;
        //const auteur = article.querySelector("h3").textContent;
        const auteurElement = article.querySelector("h3") ||document.getElementById("pseudoUtilisateur");
        const auteur = auteurElement?.textContent?.replace("@", "");
        let nbLike = parseInt(compteur.textContent);
        if (Number.isNaN(nbLike)) nbLike = 0;



        if (resultat === "like") {
            icon.className = "fa-solid fa-heart";
            compteur.textContent = nbLike + 1;

            if(auteur !== pseudoUtilisateur){
                let notif = await fetch(`/creerNotif/like/${id}`, {method : "POST"}) ;
                

                if(notif.ok && window.socket?.readyState === WebSocket.OPEN){
                    const data = {
                        "id_notif" : (await notif.text()).trim(),
                        "type" : "notif",
                        "to" : auteur,
                        "date_notification" : new Date().toLocaleString(),
                        "content" : `${pseudoUtilisateur} liked your publication`,
                        "redirection" : `/profil/${auteur}/${id}`
                    } ;
                    console.log("🚀 ~ like ~ data:", data)
                    window.socket.send(JSON.stringify(data)) ;
                }
            }

        } else {
            icon.className = "fa-regular fa-heart";
            compteur.textContent = Math.max(0, nbLike - 1);
        }

    } catch (e) {
        console.error("Erreur réseau", e);
    } finally {
        boutonLike.disabled = false;
    }
};

// Event delegation: handle clicks on current and future .like buttons
document.addEventListener('click', like);
