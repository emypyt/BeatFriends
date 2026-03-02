const posts = document.querySelectorAll('.posts');

function afficherLienPublication(article, resultat) {
    // trouver le lien deezer dans l'article
    const linkEl = article.querySelector('a.lienPublicationDeezer') || Array.from(article.querySelectorAll('a')).find(a => a.href && a.href.includes('deezer.com'));
    if (!linkEl || !resultat) return;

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
    const h3 = document.createElement('h3');
    h3.textContent = resultat.title || resultat.name;
    divText.appendChild(h3);
    if (resultat.type === "track" || resultat.type === "album") {
        const span = document.createElement('span');
        span.textContent = `by ${resultat.artist.name}`;
        divText.appendChild(span);
    }
    if (resultat.type === "track") {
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
    divResLien.appendChild(divText);


    article.insertBefore(divResLien, linkEl);
}

function getResultatLienPublication(urlLien, callback) {
    try {
        const u = new URL(urlLien, window.location.origin);
        const parts = u.pathname.split('/').filter(Boolean);
        const type = parts[0];
        const id = parts[1];
        if (!type || !id) {
            callback(null);
            return;
        }
        const param = `${type}+${id}`;
        fetch(`/callDeezerAPI/${param}`)
            .then(response => {
                if (!response.ok) throw new Error('Bad response');
                return response.json();
            })
            .then(data => callback(data))
            .catch(err => {
                console.error('Error fetching Deezer API:', err);
                callback(null);
            });
    } catch (e) {
        console.error('Invalid URL for Deezer link:', urlLien, e);
        callback(null);
    }
}

function afficherPosts(posts) {
    posts.forEach(post => {
        const linkEl = post.querySelector('a.lienPublicationDeezer') || Array.from(post.querySelectorAll('a')).find(a => a.href && a.href.includes('deezer.com'));
        if (!linkEl) return;
        const lien = linkEl.href;
        getResultatLienPublication(lien, (resultat) => {
            afficherLienPublication(post, resultat);
        });
    });
}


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

posts.forEach(post => {
    const linkEl = post.querySelector('a.lienPublicationDeezer') || Array.from(post.querySelectorAll('a')).find(a => a.href && a.href.includes('deezer.com'));
    if (!linkEl) return;
    const lien = linkEl.href;
    getResultatLienPublication(lien, (resultat) => {
        afficherLienPublication(post, resultat);
    });
});