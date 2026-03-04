const commentairePosts = document.querySelectorAll(".btCommenter");

const commenter = (evt) => { //pas besoin de async car on manipule juste le dom, pas de await
    evt.preventDefault();

    //récupération des éléments 
    const btCommenter = evt.currentTarget;
    const publication = btCommenter.closest(".posts");
    const id = publication.id;

    //toggle de la partie commentaires
    const commentairesExiste = publication.querySelector('.partieCommentaires');
    if (commentairesExiste) {
        commentairesExiste.remove();
        return;
    }



    //DOM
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
    btPublier.setAttribute("class", "btEnvoyer");
    btPublier.setAttribute("type", "button");
    btPublier.innerHTML = "<i class='fa-regular fa-paper-plane'></i>";

    divCommentaires.appendChild(texteCommentaires); //on ajoute tout dans la grande div des commentaires
    const inputWrapper = document.createElement("div");
    inputWrapper.style.cssText = "display:flex; gap:0.5rem; align-items:center;";

    inputWrapper.appendChild(zoneCommentaire);
    inputWrapper.appendChild(btPublier);
    divCommentaires.appendChild(texteCommentaires);
    divCommentaires.appendChild(inputWrapper);

    texteCommentaires.appendChild(zoneAffichageCommentaires); //on ajoute les commentaires existants sous le titre

    publication.appendChild(divCommentaires); //on ajoute tout sous la publication



    chargerCommentaires(id, zoneAffichageCommentaires);

    btPublier.addEventListener('click', async () => {
        const contenu = zoneCommentaire.value.trim();
        if (!contenu) return;

        try {
            const reponse = await fetch(`/commenter/${parseInt(id)}`, { 
                method: 'POST', 
                headers: { 'Content-Type': 'application/json' }, 
                body: JSON.stringify({ contenu }) 
            });

            if (!reponse.ok) throw new Error("Erreur lors de l'envoi du commentaire");

            zoneCommentaire.value = ""; 
            zoneAffichageCommentaires.innerHTML = "";
            await chargerCommentaires(id, zoneAffichageCommentaires); // On recharge tout de suite


            let auteurPost = document.getElementById("pseudoUtilisateur")?.textContent.replace('@', '');
            if(!auteurPost) {
                auteurPost = publication.querySelector("h3")?.textContent.replace('@', '') || null;
            };

            if (auteurPost !== pseudoUtilisateur) {
                let notif = await fetch(`/creerNotif/commentaire/${id}`, { method: "POST" });
                if (notif.ok) {
                    let id_notif_brut = await notif.text();
                    let data = {
                        "id_notif": id_notif_brut.trim(),
                        "type": "notif",
                        "to": auteurPost,
                        "date_notification": new Date().toLocaleString(),
                        "content": `${pseudoUtilisateur} commented your post`,
                        "redirection": `/profil/${auteurPost}/${id}`
                    };
                    window.socket.send(JSON.stringify(data));
                }
            }

        } catch (e) {
            console.error("Erreur :", e);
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
        const NB_MAX = 4 ;

        
        commentaires.slice(0, NB_MAX).forEach(commentaire => {
            afficherCommentaire(commentaire, zoneAffichageCommentaires);
        });
        

        if(commentaires.length > NB_MAX){ //si plus de 4 commentaires, on ajoute le bouton voir tout

            const btVoirtout = document.createElement("button");
            btVoirtout.setAttribute("class", "btAffichageCommentaires"); 
            btVoirtout.textContent = "show all comments";
            zoneAffichageCommentaires.appendChild(btVoirtout); //on ajoute le bouton voir tout au dom

            btVoirtout.addEventListener("click", () => { //quand on clique dessus, on voit tous les autres commentaires
                zoneAffichageCommentaires.innerHTML = "";

                commentaires.forEach(commentaire => {
                    afficherCommentaire(commentaire, zoneAffichageCommentaires);//appel de la fonction qui affiche le commentaire
                });

                /*
                const btCacher = document.createElement("button"); //on rajoute un bouton pour cacher les commentaires
                btCacher.setAttribute("class", "btAffichageCommentaires");
                btCacher.textContent = "hide comments";
                zoneAffichageCommentaires.appendChild(btCacher);
                */
            });
        }        
    }
    catch (e) {
        console.error("Erreur réseau", e);
    }

}

function afficherCommentaire(commentaire, zoneAffichageCommentaires){

    const divComm = document.createElement("div");
    divComm.setAttribute("class", "commentaires");

    //const photoProfil = document.createElement("img");
    //photoProfil.src = ;

    const pseudo = document.createElement("p");
    pseudo.textContent = commentaire.pseudo;

    const date = document.createElement("p");
    date.textContent = window.timeAgoEnglish(commentaire.date_commentaire);

    const contenu = document.createElement("p");
    contenu.textContent = commentaire.contenu;

    divComm.appendChild(pseudo);
    divComm.appendChild(date);
    divComm.appendChild(contenu);

    //affichage de la poubelle que si c'est le bon utilisateur
    if(commentaire.pseudo === pseudoUtilisateur){
        const poubelle = document.createElement("button");
        poubelle.setAttribute("class", "btEnvoyer");
        poubelle.setAttribute("type", "button");
        poubelle.innerHTML = "<i class='fa-solid fa-trash'></i>";
        poubelle.addEventListener('click', async(evt) =>{
            console.log(commentaire.id_commentaire)
            try{
                const reponse = await fetch(`/suppCommentaire/${parseInt(commentaire.id_commentaire)}`);
                if (!reponse.ok) {
                    console.error("Erreur serveur");
                    return;
                }
                else {
                    divComm.remove();
                    console.log("ca marche")
                }

            } catch (e) {
                console.error("Erreur réseau", e);
            }
        })
        divComm.appendChild(poubelle);
    }
    

    zoneAffichageCommentaires.appendChild(divComm);
}

/* commentairePosts.forEach(post => {
    const publication = post.parentElement;
    const id = publication.id;

    post.addEventListener('click', commenter);
}); */

document.addEventListener("click", (evt) => {
    const bouton = evt.target.closest(".btCommenter");
    if (!bouton) return;
    commenter({ currentTarget: bouton, preventDefault: () => {} });
});