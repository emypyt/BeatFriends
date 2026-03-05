const eyes = document.querySelectorAll(".fa-eye, .fa-eye-slash");


for (e of eyes){
    e.addEventListener('click', afficherMdp); //on ajoute un listener sur tous les yeux
}



function afficherMdp(ev){
    console.log('afficherMdp() appelee');
    console.log(ev.target) //ce qui est cliqué

    ev.currentTarget.classList.toggle('fa-eye'); //on toggle ce qui est cliqué
    ev.currentTarget.classList.toggle('fa-eye-slash');
    const mdp = ev.currentTarget.parentNode.querySelector("input") //le frere de l'oeil cliqué
    if(mdp.getAttribute('type') == 'text'){
        mdp.setAttribute('type', 'password');
    }
    else{
        mdp.setAttribute('type', 'text');
    }
        
}
