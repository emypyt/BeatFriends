const divRec = document.querySelector(".recherche");
const buttons = divRec.getElementsByTagName("BUTTON") ;

const divRes = document.querySelector(".resultatsRecherche");

function paintPeopleRes(resultat){
    const article = document.createElement("article");
    article.classList.add("postRecherche");

    const img = document.createElement("img");
    img.src = resultat.photo ? resultat.photo : "/img/pp1.png";
    img.alt = `Photo of ${resultat.pseudo}`;

    const h3 = document.createElement("h3");
    h3.textContent = resultat.pseudo;

    const a = document.createElement("a");

    const pseudo = encodeURIComponent(resultat.pseudo);
    a.href = `profil/${pseudo}`;
    a.textContent = "Profil";

    article.appendChild(img);
    article.appendChild(h3);
    article.appendChild(a);

    divRes.appendChild(article);
}

function paintAPIRes(resultat){
    const article = document.createElement("article");
    article.classList.add("postRecherche");
    const img = document.createElement("img");
    const h3 = document.createElement("h3");
    const span = document.createElement("span") ;
    const a = document.createElement("a");
    const audio = document.createElement("audio");
    const divListTrack = document.createElement("div");
    divListTrack.style.display = "none" ;
    const buttonListTrack = document.createElement("button") ;
    buttonListTrack.classList.add("boutonResultat")
    buttonListTrack.textContent="See more" ;
    buttonListTrack.addEventListener('click', ()=>{
        if(divListTrack.style.display==="none"){
            divListTrack.style.display="block";
        }
        else{
            divListTrack.style.display="none";
        }

    })


    a.href = resultat.link;
    a.textContent = "Link";
    switch (resultat.type){
        case "artist" :
            img.src = resultat.picture_small ? resultat.picture_small : "/img/pp1.png";
            img.alt = `Photo of ${resultat.name}`;
            h3.textContent = resultat.name;
            fetch(`/callDeezerAPI/artist+${resultat.id}+top?limit=1`)
                .then(res=>res.json())
                .then(data => {
                    console.log(data)
                    data.forEach(track => {
                        const divTrack = document.createElement("div") ;
                        const titreTrack = document.createElement("h4") ;
                        const audioTrack = document.createElement("audio") ;
                        audioTrack.controls = true;
                        audioTrack.src = track.preview;

                        titreTrack.textContent = track.title;

                        divTrack.appendChild(titreTrack);
                        divTrack.appendChild(audioTrack);

                        divListTrack.appendChild(divTrack);
                    });
                })
            break ;
        case "track" :
            img.src = resultat.album.cover_small;
            img.alt = `Photo of ${resultat.artist.name}`;
            span.textContent = resultat.artist.name;
            h3.textContent = resultat.title;
            audio.controls = true ;
            audio.src = resultat.preview;
            break;
        case "album" :
            img.src = resultat.cover_small;
            img.alt = `Photo of ${resultat.artist.name}`;
            span.textContent = resultat.artist.name;
            h3.textContent = resultat.title
            fetch(`/callDeezerAPI/album+${resultat.id}+tracks`)
                .then(res=>res.json())
                .then(data => {
                    console.log(data)
                    data.forEach(track => {
                        const divTrack = document.createElement("div") ;
                        const titreTrack = document.createElement("h4") ;
                        const audioTrack = document.createElement("audio") ;
                        audioTrack.controls = true;
                        audioTrack.src = track.preview;

                        titreTrack.textContent = track.title;

                        divTrack.appendChild(titreTrack);
                        divTrack.appendChild(audioTrack);

                        divListTrack.appendChild(divTrack);
                    });
                })
            break;
        default:
            break;
    }

    article.appendChild(img);
    article.appendChild(h3);
    article.appendChild(span);
    article.appendChild(a);
    article.appendChild(audio) ;
    if(resultat.type!=="track"){
        article.appendChild(buttonListTrack);
    }

    article.appendChild(divListTrack);

    divRes.appendChild(article);
}

function paintResultatRec(tabRes, type){
    if(tabRes.length===0){
        const p = document.createElement("p") ;
        p.textContent = "No results" ;
        divRes.appendChild(p) ;
    }
    else{
        if (!Array.isArray(tabRes)) {
            tabRes = Object.values(tabRes);
        }

        tabRes.forEach(resultat => {
            if(type==="People"){
                paintPeopleRes(resultat) ;

            }
            else {
                paintAPIRes(resultat) ;
            }

        });

    }
}
const rechercher = async function (event){
    divRes.innerHTML = "";
    let inputValue = encodeURIComponent(divRec.querySelector("input").value) ;
    let typeRec = encodeURIComponent(event.target.textContent) ;
    console.log(inputValue) ;
    console.log(typeRec) ;
    let res = await fetch(`/recherche/${inputValue}/${typeRec}`, { method: "POST" }) ;
    if(!res.ok){
        console.log(res.statusText) ;
    }
    const data = await res.json()
    paintResultatRec(data, typeRec);
}

for(let element of buttons){
    element.addEventListener('click', rechercher) ;
};