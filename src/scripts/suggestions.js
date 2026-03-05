const container = document.querySelector(".suggestions") ;

async function getSuggestions() {
    const res = await fetch("/suggestions");
    const data = await res.json();
    return data;
}