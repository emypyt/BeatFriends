const likesPosts = document.querySelectorAll(".like");

const like = async (evt) => {
    evt.preventDefault();

    const boutonLike = evt.currentTarget;
    const id = boutonLike.parentElement.id;
    console.log(boutonLike) ;
    console.log(id) ;
    try {
        const reponse = await fetch(`/liker/${parseInt(id)}`, { method: 'POST' });

        if (!reponse.ok) {
            console.error("Erreur serveur");
            return;
        }

        const resultat = (await reponse.text()).trim();
	console.log(resultat);
        const icon = boutonLike.querySelector("i");

        if (resultat === "like") {
            icon.className = "fa-solid fa-heart";
    console.log("like");        
} else {
            icon.className = "fa-regular fa-heart";
         console.log("dislike") ;  }

    } catch (e) {
        console.error("Erreur réseau", e);
    }
};

likesPosts.forEach(post => {
    post.addEventListener('click', like);
});
