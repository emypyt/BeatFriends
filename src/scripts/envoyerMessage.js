function selectionnerConv(pseudo) {
    const contenu = document.querySelector(".convSelectionnee input[type='text']");
    const button = document.querySelector(".convSelectionnee button");
    const input = document.querySelector(".convSelectionnee input");
    button.disabled = true;
    console.log(button)
    // Event listener pour activer/désactiver le bouton
    contenu.addEventListener("input", () => {
        button.disabled = contenu.value.trim() === "";
    });
    
    // Event listener pour le bouton
    button.addEventListener("click", () => {
        if (contenu.value.trim() !== "") {
            envoyerMessage(contenu.value.trim(), pseudo);
        }
    });
    
    // Event listener pour la touche Entrée
    contenu.addEventListener("keydown", (e) => {
        if (e.key === "Enter" && contenu.value.trim() !== "") {
            envoyerMessage(contenu.value.trim(), pseudo);
        }
    });
}

async function envoyerMessage(content, pseudo) {
    console.log("🚀 ~ envoyerMessage ~ pseudo:", pseudo)
    fetch("/envoyerMessage", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            texte: content,
            pseudo: pseudo
        })
    }).then(res => res.json()).then(data => {
        if (data.success) {
            const convs = document.querySelectorAll(".conv");
            convs.forEach(conv => {
                if (conv.querySelector("h4").textContent === document.querySelector(".convSelectionnee h3").textContent) {
                    conv.querySelector("span").textContent = data.contenu;
                }
            });
            const messageElement = document.createElement('div');
            messageElement.classList.add('message', 'envoye');

            const contentElem = document.createElement('p') ;
            contentElem.textContent = content;

            const dateElem = document.createElement("span");
            dateElem.classList.add('date')
            dateElem.textContent = new Date().toLocaleString() ;

            messageElement.appendChild(dateElem);
            messageElement.appendChild(contentElem);
            document.querySelector(".convSelectionnee .messages-container").appendChild(messageElement);
            document.querySelector(".convSelectionnee .messages-container").scrollTop = document.querySelector(".convSelectionnee .messages-container").scrollHeight ;
            document.querySelector(".convSelectionnee input[type='text']").value = "";
            let dataSocket = {
                "from": pseudoUtilisateur,
                "type": "message",
                "to": pseudo,
                "content": contentElem.textContent,
                "date": new Date().toLocaleString()
            };
            window.socket.send(JSON.stringify(dataSocket));
        }
        console.log(data);
    }).catch(err => console.error(err));
}

