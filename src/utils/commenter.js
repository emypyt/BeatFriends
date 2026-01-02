const commentairePosts = document.querySelectorAll(".commenter");

const commenter = (evt) => { //pas besoin de async car on manipule juste le dom, pas de await
    evt.preventDefault();

    //creation des elements du formulaire de commentaire
    const btCommenter = evt.currentTarget;
    const publication = btCommenter.parentElement;
    const id = publication.id;

    //toggle de la partie commentaires
    const commentairesExiste = publication.querySelector('.partieCommentaires');
    if (commentairesExiste) {
        commentairesExiste.remove();
        return;
    }


    const divCommentaires = document.createElement("div"); //div pour toute la partie commentaires
    divCommentaires.setAttribute("class", "partieCommentaires");

    const texteCommentaires = document.createElement("p"); //titre
    texteCommentaires.textContent = "Comments";

    const zoneAffichageCommentaires = document.createElement("div"); //affichage des commentaires existants

    const zoneCommentaire = document.createElement("input"); //input pour ecrire un commentaire
    zoneCommentaire.setAttribute("type", "text");
    zoneCommentaire.setAttribute("placeholder", "comment here");
    zoneCommentaire.setAttribute("class", "inputCommentaires");

    const btPublier = document.createElement("button"); //bouton envoyer
    btPublier.setAttribute("class", "commenter");
    btPublier.setAttribute("id", "btEnvoyer");
    btPublier.innerHTML = "<i class='fa-regular fa-paper-plane'></i>";

    divCommentaires.appendChild(texteCommentaires); //on ajoute tout dans la grande div des commentaires
    divCommentaires.appendChild(zoneCommentaire);
    divCommentaires.appendChild(btPublier);

    texteCommentaires.appendChild(zoneAffichageCommentaires); //on ajoute les commentaires existants sous le titre

    publication.appendChild(divCommentaires); //on ajoute tout sous la publication

    chargerCommentaires(id, zoneAffichageCommentaires);

    //quand le bouton envoyer est cliqué
    btPublier.addEventListener('click', async() => {
        const contenu = zoneCommentaire.value.trim();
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

async function chargerCommentaires(id, zoneAffichageCommentaires) {
    try{
        const reponse = await fetch(`/getCommentaires/${parseInt(id)}`);
        if (!reponse.ok) {
            console.error("Erreur serveur");
            return;
        }
        const commentaires = await reponse.json();
        /*
        for(let i = 0; i < 4; i++){
            console.log(commentaires[i])
            const commentaire = commentaires[i];
            const divComm = document.createElement("div");
            divComm.setAttribute("class", "commentaires");
            const pseudo = document.createElement("p");
            pseudo.textContent = commentaire.pseudo;
            const date = document.createElement("p");
            date.textContent = commentaire.date_commentaire;
            const contenu = document.createElement("p");
            contenu.textContent = commentaire.contenu;
            divComm.appendChild(pseudo);
            divComm.appendChild(date);
            divComm.appendChild(contenu);
            zoneAffichageCommentaires.appendChild(divComm);
        }
        const btVoirtout = document.createElement("button");
        btVoirtout.setAttribute("class", "btVoirTout");
        btVoirtout.textContent = "see all comments";
        zoneAffichageCommentaires.appendChild(btVoirtout);
        */
        commentaires.forEach(commentaire =>{
            const divComm = document.createElement("div");
            divComm.setAttribute("class", "commentaires");
            const pseudo = document.createElement("p");
            pseudo.textContent = commentaire.pseudo;
            const date = document.createElement("p");
            date.textContent = commentaire.date_commentaire;
            const contenu = document.createElement("p");
            contenu.textContent = commentaire.contenu;
            divComm.appendChild(pseudo);
            divComm.appendChild(date);
            divComm.appendChild(contenu);
            zoneAffichageCommentaires.appendChild(divComm);
        })
        
    }
    catch (e) {
        console.error("Erreur réseau", e);
    }

}

commentairePosts.forEach(post => {
    post.addEventListener('click', commenter);
});