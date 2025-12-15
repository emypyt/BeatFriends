const likesPosts = document.querySelectorAll(".like");

const like = async (evt) => {
    evt.preventDefault();

    const boutonLike = evt.currentTarget;
    const id = boutonLike.parentElement.id;

    try {
        const reponse = await fetch(`/liker/${id}`, { method: 'POST' });

        if (!reponse.ok) {
            console.error("Erreur serveur");
            return;
        }

        const resultat = (await reponse.text()).trim();

        const icon = boutonLike.querySelector("i");

        if (resultat === "like") {
            icon.className = "fa-solid fa-heart";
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
