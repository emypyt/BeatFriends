const commentairePosts = document.querySelectorAll(".commenter");
console.log("test")

const commenter = (evt) => { //pas besoin de async car on manipule juste le dom, pas de await
    console.log("btclique")
    evt.preventDefault();

    //creation des elements du formulaire de commentaire
    const btCommenter = evt.currentTarget;
    const publication = btCommenter.parentElement;
    console.log(publication)
    const id = publication.id;
    console.log(id)

    if (publication.querySelector('input')) return; //evite de creer plusieurs formulaires

    const texteCommentaires = document.createElement("p");
    texteCommentaires.textContent = "Comments";

    const zoneCommentaire = document.createElement("input");
    zoneCommentaire.setAttribute("type", "text");

    const btPublier = document.createElement("button");
    btPublier.setAttribute("class", "commenter");
    btPublier.innerHTML = "<i class='fa-regular fa-paper-plane'></i>";

    publication.appendChild(texteCommentaires);
    publication.appendChild(zoneCommentaire);
    publication.appendChild(btPublier);

    //quand le bouton envoyer est cliqué
    btPublier.addEventListener('click', async() => {
        const contenu = zoneCommentaire.value.trim();
        console.log(contenu)
        console.log(JSON.stringify({ contenu }));
        if(!contenu) return ; //ne rien faire si le commentaire est vide
        try{
            //appel du fetch pour envoyer le commentaire
            const reponse = await fetch(`/commenter/${parseInt(id)}`, { method: 'POST', headers: { 'Content-Type' : 'application/json' }, body: JSON.stringify({ contenu }) });
            
            if (!reponse.ok) {
                console.error("Erreur serveur");
                return;
            }
            const resultat = (await reponse.text()).trim();
            zoneCommentaire.value = "" ; 
        } catch (e) {
            console.error("Erreur réseau", e);
        }
    });
    
}

commentairePosts.forEach(post => {
    post.addEventListener('click', commenter);
});