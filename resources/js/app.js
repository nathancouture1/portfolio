import.meta.glob(['../images/**', '../videos/**']);
let liens = document.querySelectorAll(".lien");
let burger = document.getElementById("burger");
let menu = document.querySelector("header nav");

liens.forEach(lien => {
    if (lien.href === window.location.href) {
        lien.classList.add("active");
    }

    lien.addEventListener("click", () => {
        liens.forEach(l => l.classList.remove("active"));
        lien.classList.add("active");
    });
}); 

burger.addEventListener("click", () => {
    menu.classList.toggle("ouvert");
});

menu.addEventListener("click", () => {
    menu.classList.remove("ouvert"); 
});