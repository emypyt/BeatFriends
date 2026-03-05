document.addEventListener("DOMContentLoaded", () => {
    const signalerBtns = document.querySelectorAll(".btSignaler");
    const favDialog = document.getElementById("favDialog");
    const reportReason = document.getElementById("reportReason");
    const cancelBtn = document.getElementById("cancelBtn");
    const confirmBtn = document.getElementById("confirmBtn");

    let currentPost = null; 

    signalerBtns.forEach(btn => {
        btn.addEventListener("click", () => {
            currentPost = btn.closest(".posts"); 
            favDialog.showModal();
        });
    });

    cancelBtn.addEventListener("click", () => {
        favDialog.close("cancel");
    });

    confirmBtn.addEventListener("click", async () => {
        const raison = reportReason.value;
        const outputBox = currentPost.querySelector("output");

        if (raison === "default") {
            outputBox.textContent = "Please select an option";
            return;
        }

        try {
            const idPublication = currentPost.id;

            const res = await fetch(`/signaler/${idPublication}`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ raison })
            });

            const data = await res.json();
            if (data.success) {
                outputBox.textContent = "Thank you for your report, we will take care of it as soon as possible";
            } else {
                outputBox.textContent = data.message || "Error while reporting";
            }
        } catch (e) {
            console.error("Network error", e);
            outputBox.textContent = "Network error";
        } finally {
            favDialog.close();
        }
    });

    favDialog.addEventListener("click", (event) => { //quand on clique ds le vide
        const rect = favDialog.getBoundingClientRect();

        const clickedInDialog =
            event.clientX >= rect.left &&
            event.clientX <= rect.right &&
            event.clientY >= rect.top &&
            event.clientY <= rect.bottom;

        if (!clickedInDialog) {
            favDialog.close();
        }
    });


});
