document.addEventListener('DOMContentLoaded', function() {
    const dialog = document.getElementById('processDialog');
    const btnProcess = document.querySelectorAll('.btProcess');
    const btnAvertir = document.querySelector('.btAvertir');
    const btnIgnorer = document.querySelector('.btIgnorer');
    const btnSupprimer = document.querySelector('.btSupprimer');
    const cancelBtn = document.getElementById('cancelBtn');
    
    let idPublication = null;
    let idSignalement = null;
    let auteur = null;
    let idAuteur = null;
    
    btnProcess.forEach(btn => {
        btn.addEventListener('click', function() {
            idPublication = this.getAttribute('data-id-publication');
            idSignalement = this.getAttribute('data-id-signalement');
            auteur = this.getAttribute('data-auteur');
            idAuteur = this.getAttribute('data-id-auteur');
            
            document.getElementById('modal-id-publication').textContent = idPublication;
            document.getElementById('input-id-publication').value = idPublication;
            document.getElementById('input-id-signalement').value = idSignalement;
            document.getElementById('input-auteur').value = auteur;
            document.getElementById('input-id-auteur').value = idAuteur;
            
            dialog.showModal();
        });
    });

    btnSupprimer.addEventListener('click', async () => {
        try {
            const reponseSuppression = await fetch(`/suppPost/${parseInt(idPublication)}`);
            if (!reponseSuppression.ok) {
                console.error("Error deleting post");
                return;
            }
            else{
                console.log("supp")
            }
            
            const reponseSignalement = await fetch(`/traiterSignalement/${parseInt(idSignalement)}`);
            if (!reponseSignalement.ok) {
                console.error("Error processing the report");
                return;
            }
            else{
                console.log("traite")
            }
            
            dialog.close();
            location.reload();
            
        } catch (e) {
            console.error("network error", e);
        }
    });

    btnIgnorer.addEventListener('click', async () => {
        try {
            const reponse = await fetch(`/traiterSignalement/${parseInt(idSignalement)}`);
            if (!reponse.ok) {
                console.error("server error");
                return;
            }
            else{
                console.log("traite")
            }
            
            dialog.close();
            location.reload();
            
        } catch (e) {
            console.error("network error", e);
        }
    });

    btnAvertir.addEventListener('click', async () => {
        try {

            let notif = await fetch(`/creerNotif/signalement/${idPublication}`, { method: "POST" });

            if(notif.ok && window.socket?.readyState === WebSocket.OPEN){
                const data = {
                    "id_notif": (await notif.text()).trim(),
                    "type": "notif",
                    "to": idAuteur,
                    "date_notification": new Date().toLocaleString(),
                    "content": "Warning : your post has been reported for violating the platform's rules."
                };
                window.socket.send(JSON.stringify(data));
            }

            const reponseSignalement = await fetch(`/traiterSignalement/${parseInt(idSignalement)}`);
            if (!reponseSignalement.ok) {
                console.error("Error processing the report");
                return;
            }
            else{
                console.log("traite")
            }
            
            dialog.close();
            location.reload();

        } catch(e) {
            console.error("Erreur réseau", e);
        }
    });
    
    cancelBtn.addEventListener('click', function() {
        dialog.close();
    });
    
    dialog.addEventListener('click', function(event) {
        if (event.target === dialog) {
            dialog.close();
        }
    });

    function setupPagination(tableSelector, paginationSelector, rowsPerPage = 5) {

        const table = document.querySelector(tableSelector);
        const container = document.querySelector(paginationSelector);

        if (!table || !container) return;

        const rows = Array.from(table.querySelectorAll('tbody tr'));

        const prevBtn = container.querySelector('.prevPage');
        const nextBtn = container.querySelector('.nextPage');
        const pageInfo = container.querySelector('.pageInfo');

        if (!prevBtn || !nextBtn || !pageInfo) return;

        let currentPage = 1;

        function render() {
            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;

            rows.forEach((row, index) => {
                row.style.display = (index >= start && index < end) ? "" : "none";
            });

            const totalPages = Math.max(1, Math.ceil(rows.length / rowsPerPage));
            pageInfo.textContent = `Page ${currentPage} / ${totalPages}`;

            prevBtn.disabled = currentPage === 1;
            nextBtn.disabled = currentPage === totalPages;
        }

        prevBtn.addEventListener('click', () => {
            currentPage--;
            render();
        });

        nextBtn.addEventListener('click', () => {
            currentPage++;
            render();
        });

        render();
}
    setupPagination('.signalementsNonTraites table', '.pagination[data-table="nonTraites"]');
    setupPagination('.signalementsTraites table', '.pagination[data-table="traites"]');
    setupPagination('.signalementsTous table', '.pagination[data-table="tous"]');

});