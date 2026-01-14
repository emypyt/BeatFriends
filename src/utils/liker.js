const likesPosts = document.querySelectorAll(".like");

const like = async (evt) => {
    evt.preventDefault();

    const boutonLike = evt.currentTarget;
    const id = boutonLike.parentElement.id;
    try {
        const reponse = await fetch(`/liker/${parseInt(id)}`, { method: 'POST' });

        if (!reponse.ok) {
            console.error("Erreur serveur");
            return;
        }

        const resultat = (await reponse.text()).trim();
        const icon = boutonLike.querySelector("i");

        if (resultat === "like") {
            icon.className = "fa-solid fa-heart";
            if(document.getElementById(id).querySelector("h3").textContent !== pseudoUtilisateur){
                let notif = await fetch(`/creerNotif/like/${id}`, {method : "POST"}) ;
                if(!notif.ok){
                    console.log("Erreur notif") ;
                }
                else{
                    let data = {
                        "id_notif" : (await notif.text()).trim(),
                        "type" : "notif",
                        "to" : document.getElementById(id).querySelector("h3").textContent ,
                        "date_notification" : new Date().toLocaleString(),
                        "content" : `${pseudoUtilisateur} liked your publication`
                    } ;
                    console.log(data) ;
                    window.socket.send(JSON.stringify(data)) ;
                }
            }

        } else {
            icon.className = "fa-regular fa-heart";
        }

    } catch (e) {
        console.error("Erreur réseau", e);
    }
};

likesPosts.forEach(post => {
    post.addEventListener('click', like);
});
