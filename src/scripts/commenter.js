const commentairePosts = document.querySelectorAll(".btCommenter");

async function chargerNbCommentaires(id, bouton){
    try{
        const reponse = await fetch(`/nbCommentaires/${parseInt(id)}`);
        if(!reponse.ok) return;

        const nb = await reponse.json();
        const nbCommentaires = document.createElement("p");
        nbCommentaires.textContent = nb;
        bouton.parentElement.appendChild(nbCommentaires)

    } catch(e){
        console.error("Erreur réseau", e);
    }
}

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
            else if(document.getElementById(id).querySelector("h3").textContent !== pseudoUtilisateur){
                let notif = await fetch(`/creerNotif/commentaire/${id}`, {method : "POST"}) ;
                if(!notif.ok){
                    console.log("Erreur lors de l'envoie de la notif") ;
                }
                else{
                    let data = {
                        "id_notif" : (await notif.text()).trim(),
                        "type" : "notif",
                        "to" : document.getElementById(id).querySelector("h3").textContent ,
                        "date_notification" : new Date().toLocaleString(),
                        "content" : `${pseudoUtilisateur} commented your post`
                    } ;
                    console.log(data) ;
                    window.socket.send(JSON.stringify(data)) ;
                }
            }
            const resultat = (await reponse.text()).trim();

            //vide le input et recharge les commentaires
            zoneCommentaire.value = "" ; 
            zoneAffichageCommentaires.innerHTML = "";
            chargerCommentaires(id, zoneAffichageCommentaires);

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
        const NB_MAX = 4 ;

        
        commentaires.slice(0, NB_MAX).forEach(commentaire => {
            afficherCommentaire(commentaire, zoneAffichageCommentaires);
        });
        
        /*
        for(let i = 4; i > 0; i--){
            afficherCommentaire(commentaires[i], zoneAffichageCommentaires); 
        }
        */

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
    date.textContent = commentaire.date_commentaire;

    const contenu = document.createElement("p");
    contenu.textContent = commentaire.contenu;

    const poubelle = document.createElement("button");
    poubelle.setAttribute("class", "btEnvoyer");
    poubelle.setAttribute("type", "button");
    poubelle.innerHTML = "<i class='fa-solid fa-trash'></i>";

    
    poubelle.addEventListener('click', async(evt) =>{
        const btCommenter = evt.currentTarget;
        const publication = btCommenter.closest(".posts");
        const id = publication.id;
        console.log(commentaire.id_commentaire)
         try{
            const reponse = await fetch(`/suppCommentaire/${parseInt(id)}/${parseInt(commentaire.id_commentaire)}`);
            if (!reponse.ok) {
                console.error("Erreur serveur");
                return;
            }
            else {
                console.log("ca marche")
            }

        } catch (e) {
            console.error("Erreur réseau", e);
        }
    })
    

    divComm.appendChild(pseudo);
    divComm.appendChild(date);
    divComm.appendChild(contenu);
    divComm.appendChild(poubelle);

    zoneAffichageCommentaires.appendChild(divComm);
}

commentairePosts.forEach(post => {
    const publication = post.parentElement;
    const id = publication.id;

    chargerNbCommentaires(id, post);
    post.addEventListener('click', commenter);
});