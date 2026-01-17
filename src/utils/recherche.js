const divRec = document.querySelector("#recherche");
const buttons = divRec.getElementsByTagName("BUTTON") ;

const rechercher = async function (event){
    let inputValue = encodeURIComponent(divRec.querySelector("input").value) ;
    let typeRec = encodeURIComponent(event.target.textContent) ;
    console.log(inputValue) ;
    console.log(typeRec) ;
    let res = await fetch(`/recherche/${inputValue}/${typeRec}`, { method: "POST" }) ;
    if(!res.ok){
        console.log(res.statusText) ;
    }
    console.log(await res.json()) ;
}

for(let element of buttons){
    element.addEventListener('click', rechercher) ;
};