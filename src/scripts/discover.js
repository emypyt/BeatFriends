let genre = null;
let pays = null;

const infoPanel = document.querySelector(".info-panel");



document.querySelectorAll("path.country").forEach(path => {
    path.addEventListener("click", function () {

        document.querySelectorAll("path.country").forEach(p => p.classList.remove("selected"));

        this.classList.add("selected");

        pays = this.dataset.country;

        console.log("Pays sélectionné :", pays);

        trySearch(); 
    });
});





document.querySelectorAll(".genre-link").forEach(link =>
    link.addEventListener("click", function (e) {
        e.preventDefault();
        genre = this.textContent.toLowerCase();
        document.querySelectorAll(".genre-link").forEach(l => l.classList.remove("active"));
        this.classList.add("active");
        trySearch();
    }));


function trySearch() {
    if (genre && pays) {
        searchArtists(genre, pays);
    }
}

async function searchArtists(genre, pays) {
    infoPanel.innerHTML = "Loading artists...";
    const url = `api/artists.php?genre=${genre}&country=${pays}`;
    try {
        const response = await fetch(url);
        const data = await response.json();
        displayArtists(data.artists);
    }
    catch (error) {
        infoPanel.innerHTML = "<p>Error loading artists.</p>";
        console.error(error);
    }
}

function displayArtists(artists) {
    if (!artists || artists.length == 0) {
        infoPanel.innerHTML = "No artists found";
        return;
    }
    let html = `
    <h3>${genre} artists from ${pays}</h3>
    <ul class="artist-list">
    `;
    artists.forEach(artist => {
        html += `
            <li>
                <strong>${artist.name}</strong>
            </li>
        `;
    });
    html += "</ul>";
    infoPanel.innerHTML = html;
}
















