let dateDebut = document.getElementById("debut_session");
let dateFin = document.getElementById("fin_session");

dateDebut.addEventListener("change",(e)=>{
    e.preventDefault();
    let dateLimite = dateDebut.value;
    dateFin.setAttribute("min", dateLimite);
});

dateFin.addEventListener("change",(e)=>{
    e.preventDefault();
    let dateLimite = dateFin.value;
    dateDebut.setAttribute("max" , dateLimite);
});