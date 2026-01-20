const posts = document.querySelectorAll('.posts');

function afficherLienPublication(article, resultat) {
    const divResLien = document.createElement('div');
    divResLien.className = 'resultat-lien-publication';
    const img = document.createElement('img');
    img.src = resultat.cover_medium || resultat.picture_medium || resultat.album?.cover_medium || '';
    img.alt = `Image for ${resultat.title || resultat.name}`;
    img.style.width = '20%';
    img.style.height = '50%';
    img.style.objectFit = 'cover';
    img.style.borderRadius = '30px';
    img.style.marginRight = '50px';
    divResLien.appendChild(img);

    const divText = document.createElement('div');
    divText.className = 'text';
    const divInfo = document.createElement('div');
    divInfo.className = 'info';
    const h3 = document.createElement('h3');
    h3.textContent = resultat.title || resultat.name;
    divInfo.appendChild(h3);
    if (resultat.type === "track" || resultat.type === "album") {
        const span = document.createElement('span');
        span.textContent = `by ${resultat.artist.name}`;
        divInfo.appendChild(span);
        
    }
    if (resultat.type === "track") {
        divInfo.classList.add("track");
        const audio = document.createElement('audio');
        audio.controls = true;
        audio.src = resultat.preview;
        divText.appendChild(audio);
    }
    else if (resultat.type === "album" || resultat.type === "artist") {
        const voirPlus = document.createElement('button');
        voirPlus.textContent = 'See more';
        voirPlus.classList = "voirPlus btSeeMore";
        voirPlus.addEventListener('click', (async () => {
            await printTrackList(resultat.type, resultat.id, divText);
        }));
        divText.appendChild(voirPlus);
    }
    divText.insertBefore(divInfo, divText.firstChild);
    divResLien.appendChild(divText);


    article.insertBefore(divResLien, article.querySelectorAll('a')[1]);
}

function getResultatLienPublication(urlLien, callback) {

    const type = urlLien.split('/')[3];
    const id = urlLien.split('/')[4];
    fetch(`/callDeezerAPI/${type + '+' + id}`)
        .then(response => response.json())
        .then(data => {
            console.log("Fetched lien publication data :", data) ;
            callback(data);
        })
        .catch(error => console.error('Error:', error));
}

posts.forEach(post => {
    const lien = post.querySelectorAll('a')[1].href;
    getResultatLienPublication(lien, (resultat) => {
        afficherLienPublication(post, resultat);
    });
});

async function getTracklist(type, id) {
    let urlParam = "";
    if (type === "artist") {
        urlParam = "artist+" + id + "+top?limit=5";
    }
    else if (type === "album") {
        urlParam = "album+" + id + "+tracks";
    }

    const res = await fetch(`/callDeezerAPI/${urlParam}`);
    const data = await res.json();


    return data;
}

async function printTrackList(type, id, divText) {
    const data = await getTracklist(type, id);
    console.log(data);
    const divListTrack = document.createElement("div");
    divListTrack.classList.add("listTrack");
    if (divText.nextSibling && divText.nextSibling.classList && divText.nextSibling.classList.contains("listTrack") ) {
        divText.nextSibling.remove();
        return;
    }
    data.forEach(track => {
        const divTrack = document.createElement("div");
        const titreTrack = document.createElement("h4");
        const audioTrack = document.createElement("audio");
        audioTrack.controls = true;
        audioTrack.src = track.preview;

        titreTrack.textContent = track.title;

        divTrack.appendChild(titreTrack);
        divTrack.appendChild(audioTrack);

        divListTrack.appendChild(divTrack);
    });
    divText.parentNode.insertBefore(divListTrack, divText.nextSibling);
}