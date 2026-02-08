function selectionnerConv(pseudo) {
    const contenu = document.querySelector(".convSelectionnee input[type='text']");
    const button = document.querySelector(".convSelectionnee button");
    const pseudoSelectionne = document.querySelector(".convSelectionnee h3").textContent;
    button.disabled = true;
    console.log(button)
    contenu.addEventListener("input", () => {
        button.disabled = contenu.value.trim() === "";
    });
    button.addEventListener("click", async () => {
        fetch("/envoyerMessage", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                texte: contenu.value.trim(),
                pseudo: pseudoSelectionne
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
                messageElement.textContent = contenu.value.trim();
                document.querySelector(".convSelectionnee .messages-container").appendChild(messageElement);
                contenu.value = "";
                let dataSocket = {
                    "from": pseudoUtilisateur,
                    "type": "message",
                    "to": pseudo,
                    "content": messageElement.textContent,
                    "date": new Date().toLocaleString()
                };
                window.socket.send(JSON.stringify(dataSocket));
            }
            console.log(data);
        }).catch(err => console.error(err));
    });
}



