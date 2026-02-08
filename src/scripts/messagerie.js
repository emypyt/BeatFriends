const convSelectionnee = document.querySelector('.convSelectionnee');
convSelectionnee.style.display = 'none';
const pseudoSelectionne = "";
const convs = document.querySelectorAll('.conv');
const btnNouvelleConv = document.querySelector('.conversations button');

convs.forEach(conv => {
    conv.addEventListener('click', () => {
        convSelectionnee.style.display = 'block';
        const pseudoSelectionne = conv.querySelector('h4').textContent;
        chargerConversdation(pseudoSelectionne);
    });
});

async function chargerConversdation(pseudo) {
    convSelectionnee.innerHTML = "";
    const data = await fetch(`/getConversation/${pseudo}`, {
        method: 'GET',
    });
    const conversation = await data.json();
    console.log(conversation);
    afficherConversation(conversation, pseudo);
}

function afficherConversation(conversation, pseudo) {
    const messagesContainer = document.createElement('div');
    messagesContainer.classList.add('messages-container');
    
    const titreConv = document.createElement('h3');
    titreConv.textContent = pseudo;
    convSelectionnee.appendChild(titreConv);
    if (!Array.isArray(conversation)) {
        conversation = Object.values(conversation);
    }
    conversation.forEach(message => {
        const messageElement = document.createElement('div');
        messageElement.classList.add('message');
        if (message.pseudoExpe === pseudoSelectionne) {
            messageElement.classList.add('envoye');
        }
        else {
            messageElement.classList.add('recu');
        }

        const dateElement = document.createElement('span');
        dateElement.classList.add('date');
        dateElement.textContent = message.date;
        messageElement.appendChild(dateElement);

        messageElement.textContent = message.contenu;
        messagesContainer.appendChild(messageElement);
    });
    convSelectionnee.appendChild(messagesContainer);

    const inputMessage = document.createElement('input');
    inputMessage.type = 'text';
    const buttonEnvoyer = document.createElement('button');
    buttonEnvoyer.textContent = 'Send';
    convSelectionnee.appendChild(inputMessage);
    convSelectionnee.appendChild(buttonEnvoyer);
    selectionnerConv(pseudo) ;
}

btnNouvelleConv.addEventListener('click', () => {
    const cherche = document.querySelector('.chercherUtilisateur');
    if (!cherche) return;
    cherche.classList.toggle('hidden');
    const input = cherche.querySelector('input[name="pseudo"]');
    if (input) input.focus();
    input.addEventListener('input', () => {
        const searchTerm = input.value.trim();
        const resultatContainer = cherche.querySelector('.resultat');
        if (searchTerm.length < 3) {
            resultatContainer.innerHTML = "";
            return;
        }
        fetch(`/recherche/${encodeURIComponent(searchTerm)}/People`, { method: "POST" })
            .then(async res => Object.values(await res.json()))
            .then(users => {
                resultatContainer.innerHTML = "";
                users.forEach(user => {
                    const userElement = document.createElement('div');
                    const img = document.createElement('img');
                    img.src = `/img/${user.pseudo}`;
                    img.alt = `Photo of ${user.pseudo}`;
                    
                    userElement.textContent = user.pseudo;
                    userElement.addEventListener('click', () => {
                        convSelectionnee.style.display = 'block';
                        cherche.classList.toggle('hidden');
                        chargerConversdation(user.pseudo);
                    });
                    userElement.appendChild(img);
                    resultatContainer.appendChild(userElement);
                });
            });
        
    });
});

