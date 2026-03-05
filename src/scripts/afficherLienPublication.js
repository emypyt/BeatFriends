const posts = document.querySelectorAll('.posts');
const idPublication = parseInt(document.URL.split("/").pop());

const focus = (idPublication) => {
    const publication = document.getElementById(idPublication); 
    if (publication) {
        publication.scrollIntoView({ behavior: "smooth", block: "center" , });
        publication.focus({  focusVisible: true });
        publication.classList.add("highlight");
        setTimeout(() => {
            publication.classList.remove("highlight");
        }, 10000);
    }

}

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
        voirPlus.addEventListener('click', async () => {
            const isOpen = await printTrackList(resultat.type, resultat.id, divText);
            console.log(isOpen)
            if (isOpen) {
                voirPlus.textContent = "See less";
            } else {
                voirPlus.textContent = "See more";
            }
        });
        divResLien.appendChild(voirPlus);

    }
    divText.insertBefore(divInfo, divText.firstChild);
    divResLien.appendChild(divText);


    article.insertBefore(divResLien, linkEl);
}

function getResultatLienPublication(urlLien) {
    return new Promise((resolve) => {
        try {
            const u = new URL(urlLien, window.location.origin);
            const parts = u.pathname.split('/').filter(Boolean);
            const type = parts[0];
            const id = parts[1];
            if (!type || !id) { resolve(null); return; }

            fetch(`/callDeezerAPI/${type}+${id}`)
                .then(response => {
                    if (!response.ok) throw new Error('Bad response');
                    return response.json();
                })
                .then(data => resolve(data))
                .catch(err => {
                    console.error('Error fetching Deezer API:', err);
                    resolve(null);
                });
        } catch (e) {
            console.error('Invalid URL:', urlLien, e);
            resolve(null);
        }
    });
}

async function afficherPosts(posts) {
    const promises = Array.from(posts).map(post => {
        const linkEl = post.querySelector('a.lienPublicationDeezer') 
            || Array.from(post.querySelectorAll('a')).find(a => a.href?.includes('deezer.com'));
        if (!linkEl) return Promise.resolve();

        return getResultatLienPublication(linkEl.href).then(resultat => {
            afficherLienPublication(post, resultat);
            if (resultat && post.id === idPublication.toString()) {
                focus(idPublication);
            }
        });
    });

    await Promise.all(promises);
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
        return false;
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
    return true;
}

afficherPosts(posts) ;