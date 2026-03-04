const convSelectionnee = document.querySelector('.convSelectionnee');
convSelectionnee.style.display = 'none';
const pseudoSelectionne = "";
const convs = document.querySelectorAll('.conv');
const btnNouvelleConv = document.querySelector('.conversations button');

convs.forEach(conv => {
    conv.addEventListener('click', () => {
        convSelectionnee.style.display = 'flex';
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
    afficherConversation(conversation, pseudo);
}

function afficherConversation(conversation, pseudo) {
    
    const headerConv = document.createElement('div');
    headerConv.classList.add('header-conv');

    const imgConvSelect = document.createElement('img') ;
    imgConvSelect.src = `/img/${pseudo}`;
    imgConvSelect.alt = `Photo of ${pseudo}`;
    headerConv.appendChild(imgConvSelect);

    const titreConv = document.createElement('h3');
    titreConv.textContent = pseudo;
    headerConv.appendChild(titreConv);

    convSelectionnee.appendChild(headerConv);

    const messagesContainer = document.createElement('div');
    messagesContainer.classList.add('messages-container');

    if (!Array.isArray(conversation)) {
        conversation = Object.values(conversation);
    }
    conversation.forEach(message => {
        const messageElement = document.createElement('div');
        messageElement.classList.add('message');
        
        if (message.pseudoExpe !== pseudo) {
            messageElement.classList.add('envoye');
        }
        else {
            messageElement.classList.add('recu');
        }

        const dateElement = document.createElement('span');
        dateElement.classList.add('date');
        dateElement.textContent = timeAgoEnglish(message.date);
        messageElement.appendChild(dateElement);

        const contentElem = document.createElement('p');
        contentElem.textContent = message.contenu ;
        messageElement.appendChild(contentElem);
        messagesContainer.appendChild(messageElement);
    });
    convSelectionnee.appendChild(messagesContainer);

    const inputContainer = document.createElement('div');
    inputContainer.classList.add('input-container');

    const inputMessage = document.createElement('input');
    inputMessage.type = 'text';

    const buttonEnvoyer = document.createElement('button');
    buttonEnvoyer.textContent = 'Send';

    inputContainer.appendChild(inputMessage);
    inputContainer.appendChild(buttonEnvoyer);
    convSelectionnee.appendChild(inputContainer);
    selectionnerConv(pseudo);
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
                        convSelectionnee.style.display = 'flex';
                        cherche.classList.toggle('hidden');
                        chargerConversdation(user.pseudo);

                        const newConv = document.createElement("div");
                        newConv.classList.add("conv");

                        const newImg = document.createElement('img');
                            newImg.src = `/img/${user.pseudo}`;
                            newImg.alt = `Photo of ${user.pseudo}`;
                        newConv.appendChild(newImg);

                        const newPseudo = document.createElement('h4');
                        newPseudo.textContent = user.pseudo;
                        newConv.appendChild(newPseudo);

                        newConv.appendChild(document.createElement('span'))
                        document.querySelector(".conversations").appendChild(newConv);

                    });
                    userElement.appendChild(img);
                    resultatContainer.appendChild(userElement);
                    
                });
            });

    });
});

function timeAgoEnglish(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const secondsAgo = Math.floor((now - date) / 1000);

    if (secondsAgo < 60) {
        return `${secondsAgo} seconds ago`;
    }
    const minutesAgo = Math.floor(secondsAgo / 60);
    if (minutesAgo < 60) {
        return `${minutesAgo} minutes ago`;
    }
    const hoursAgo = Math.floor(minutesAgo / 60);
    if (hoursAgo < 24) {
        return `${hoursAgo} hours ago`;
    }
    const daysAgo = Math.floor(hoursAgo / 24);
    if (daysAgo < 7) {
        return `${daysAgo} days ago`;
    }
    if(daysAgo < 365){

    const strDate = date.toLocaleDateString('en-US', {day: 'numeric',  month: 'long' });
    return strDate;
    }
    const strDate = date.toLocaleDateString('en-US', { day: 'numeric', month: 'long',  year: 'numeric' });
    return strDate;
}

