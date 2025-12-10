let nbFollowers = document.querySelector("#nbFollowers").textContent.split(" ")[0] ;
const sabonner = async (e) => {
    const bouton = e.currentTarget; // le bouton qui a été cliqué
    const id = document.documentURI.split("/")[4];

    let response;
    try {
        response = await fetch(`/sabonner/${id}`, { method: "POST" });
    } catch (err) {
        console.error("Erreur réseau :", err);
        return;
    }

    if (!response.ok) {
        console.error("Erreur HTTP", response.status);
        return;
    }

    const text = (await response.text()).trim();

    switch (text) {
        case "ami":
            bouton.textContent = "Se désabonner";
            document.querySelector("#nbFollowers").textContent = `${nbFollowers+1} Followers` ;
            nbFollowers++;
            bouton.removeEventListener("click", sabonner);
            bouton.addEventListener("click", desabonner);
            break;

        case "en_attente":
            bouton.textContent = "En attente…";
            bouton.disabled = true;
            break;

        default:
            console.log("Réponse inconnue :", text);
    }
};

const desabonner = async (e) => {
    const bouton = e.currentTarget;
    const id = document.documentURI.split("/")[4];

    let response;
    try {
        response = await fetch(`/desabonner/${id}`, { method: "POST" });
    } catch (err) {
        console.error("Erreur réseau :", err);
        return;
    }

    if (!response.ok) return;

    bouton.textContent = "S’abonner";
    document.querySelector("#nbFollowers").textContent = `${nbFollowers-1} Followers` ;
    nbFollowers--;
    bouton.removeEventListener("click", desabonner);
    bouton.addEventListener("click", sabonner);
};

document.querySelectorAll("button#sabonner").forEach(btn => {
    btn.addEventListener("click", sabonner);
});
document.querySelectorAll("button#desabonner").forEach(btn => {
    btn.addEventListener("click", desabonner);
});

