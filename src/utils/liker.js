const likesPosts = document.querySelectorAll(".like"); //prend tous les posts du feed

const like = async (evt) => {
    evt.preventDefault();
        console.log("liker")
        const boutonLike = evt.target;
        const id =  boutonLike.parentElement.id;
        fetch(`/liker/${id}`, {method:'POST'}) 
        .then(reponse => { 
            if(reponse.ok){
                if((await response.text()).trim()=="like"){
                    boutonLike.querySelector("li").className = "fa-solid fa-hearth" ;
                }
                else{
                    boutonLike.querySelector("li").className = "fa-regular fa-hearth" ;
                }
            }
            else{
                console.log("error")
            }
        }) 
};
//pour chaque post du feed
likesPosts.forEach(post => {
    post.addEventListener('click', like);
}) ;
