const divRec = document.querySelector(".recherche");
const divRes = document.querySelector(".resultatsRecherche");

function paintPeopleRes(resultat){
    const article = document.createElement("article");
    article.classList.add("postRecherche");

    const img = document.createElement("img");
    img.src = `/img/${resultat.pseudo}`;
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
    img.src = resultat.picture_small || resultat.cover_small || resultat.album?.cover_small || '';
    img.style.width = '100px';
    img.style.height = '100px';
    img.style.objectFit = 'cover';
    img.alt = `Image for ${resultat.title || resultat.name}`;   
    h3.textContent = resultat.title || resultat.name ;
    if(resultat.type==="track" || resultat.type==="album"){
        span.textContent = `by ${resultat.artist.name}`;
    }
    if(resultat.type==="track"){
        audio.controls = true ;
        audio.src = resultat.preview?resultat.preview : '' ;
    }
    

    article.appendChild(img);
    article.appendChild(h3);
    article.appendChild(span);
    article.appendChild(a);
    article.appendChild(audio) ;
    if(resultat.type!=="track"){
        article.appendChild(buttonListTrack);
        buttonListTrack.addEventListener('click', async ()=>printTrackList(resultat.type, resultat.id, article));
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
            if(resultat.type==="utilisateur"){
                paintPeopleRes(resultat) ;

            }
            else {
                paintAPIRes(resultat) ;
            }

        });

    }
    divRes.style.display = "block" ;
}
const rechercher = async function (event){
    divRes.innerHTML = "";
    let inputValue = encodeURIComponent(searchInput.value) ;
    let typeRec = "All" ;
    console.log(inputValue) ;
    console.log(typeRec) ;
    let res = await fetch(`/recherche/${inputValue}/${typeRec}`, { method: "POST" }) ;
    if(!res.ok){
        console.log(res.statusText) ;
    }
    const data = await res.json()
    paintResultatRec(data, typeRec);
}

// Clear input when cross icon is clicked
const clearIcon = document.querySelector('.fa-xmark');
const searchInput = document.querySelector('.icone-annuler input[type="text"]');

let timerRecherche = null;

searchInput.addEventListener("input", () => { //dès qu'on tape
    const value = searchInput.value.trim();

    clearTimeout(timerRecherche);
    if (!value) { //champ vide
        divRes.innerHTML = "";
        return;
    }
    timerRecherche = setTimeout(() => {rechercher();}, 150);
});

searchInput.addEventListener('keydown', function(event) { //quand on appuie sur entrer
    if(event.key === "Enter") {
        rechercher({ target: searchInput });
    }
});

function toggleClearIcon() {
    if (searchInput && searchInput.value.trim() !== '') {
        clearIcon.style.display = 'block';
    } else {
        clearIcon.style.display = 'none';
    }
}

if (clearIcon && searchInput) {
    clearIcon.addEventListener('click', function() {
        searchInput.value = '';
        searchInput.focus();
        divRes.innerHTML = '';
        divRes.style.display = 'none';  
        toggleClearIcon();
    });

    searchInput.addEventListener('input', toggleClearIcon);
    searchInput.addEventListener('focus', toggleClearIcon);
    searchInput.addEventListener('blur', function() {
        setTimeout(() => toggleClearIcon(), 100); // delay to allow click on icon
    });
}