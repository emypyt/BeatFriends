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
            let notif = await fetch(`/creerNotif/like/${id}`, {method : "POST"}) ;
            if(!notif.ok){
                console.log("Erreur notif") ;
            }
            else{
                let data = {
                    "type" : "like",
                    "to" : document.getElementById("10").querySelector("h3").textContent ,
                    "contenu" : `${pseudoUtilisateur} liked your publication`
                } ;
                window.socket.send(JSON.stringify(data)) ;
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
