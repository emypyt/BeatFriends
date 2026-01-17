const divRec = document.querySelector("#recherche");
const buttons = divRec.getElementsByTagName("BUTTON") ;

async function rechercher(event){
    let res = await fetch(`/recherche/${divRec.querySelector("input").value}/${event.target.textContent}`) ;

    console.log(await res.json()) ;
}