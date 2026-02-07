const suppBtn = document.querySelectorAll(".btsSuppPost");
let currentPost = null;


suppBtn.forEach(btn => {
        btn.addEventListener("click", async() => {
            currentPost = btn.closest(".posts"); 
            const idPublication = parseInt(currentPost.id);
            try{
                const reponse = await fetch(`/suppPost/${parseInt(idPublication)}`);
                if (!reponse.ok) {
                    console.error("Erreur serveur");
                    return;
                }
                else {
                    console.log("publicaton supprimée");
                    console.log("ca fonctionne la publication est toujours dans la bd")
                    currentPost.remove();
                }

            } catch (e) {
                console.error("Erreur réseau", e);
            }
        });
    });

