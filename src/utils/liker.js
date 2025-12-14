const likesPosts = document.querySelectorAll(".like"); //prend tous les posts du feed

//pour chaque post du feed
likesPosts.forEach(form => {
    form.addEventListener('submit', function(evt){ //quand le formulaire est soumis=equivalent au click
        evt.preventDefault();
        console.log("form soumis")
        const boutonLike = form.querySelector(".boutonLike");
        const formulaire = new FormData(form); //recupere contenu du form
        fetch('/liker', {method:'POST', body: formulaire}) //envoie le formulaire au controleur
        .then(reponse => { //ensuite on agi en fonction de la reponse (succes ou pas)
            if(reponse.ok){
                console.log("like")
            }
            else{
                console.log("error")
            }
        })
    })
})