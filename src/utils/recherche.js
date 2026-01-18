const divRec = document.querySelector("#recherche");
const buttons = divRec.getElementsByTagName("BUTTON") ;

const divRes = document.querySelector(".resultatsRecherche");

function paintPeopleRes(resultat){
    const article = document.createElement("article");
    article.classList.add("recherche");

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

function paintArtistRes(resultat){
    const article = document.createElement("article");
    article.classList.add("recherche");

    const img = document.createElement("img");
    img.src = resultat.picture_small ? resultat.picture_small : "/img/pp1.png";
    img.alt = `Photo of ${resultat.name}`;

    const h3 = document.createElement("h3");
    h3.textContent = resultat.name;

    const a = document.createElement("a");

    a.href = resultat.link;
    a.textContent = "Link";

    article.appendChild(img);
    article.appendChild(h3);
    article.appendChild(a);

    divRes.appendChild(article);
}

function paintResultatRec(tabRes, type){
    console.log("Type reçu :", tabRes);
    console.log("Est un array :", Array.isArray(tabRes));
    divRes.innerHTML = "";
    if(tabRes.length===0){
        const p = document.createElement("p") ;
        p.textContent = "No results" ;
        divRes.appendChild(p) ;
    }
    else{
        if (!Array.isArray(tabRes)) {
            tabRes = Object.values(tabRes);
            console.log(tabRes) ;
        }

        tabRes.forEach(resultat => {
            console.log("Résultat actuel :", resultat);
            if(type==="People"){
                paintPeopleRes(resultat) ;

            }
            else if(type==="Artists"){
                paintArtistRes(resultat) ;
            }
        });

    }
}
const rechercher = async function (event){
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