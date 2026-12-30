
let tous = document.getElementById("tous");
let sites = document.getElementById("sites");
let designs = document.getElementById("designs");
let audiovisuel = document.getElementById("av");
let communication = document.getElementById("com");
let graphisme = document.getElementById("gra");

let web = document.querySelectorAll(".web");
let fig = document.querySelectorAll(".fig");
let adv = document.querySelectorAll(".adv");
let com = document.querySelectorAll(".comm");
let graph = document.querySelectorAll(".graph");


tous.addEventListener("click", e => {
    e.preventDefault();
    web.forEach(f => f.classList.remove("cache"));
    fig.forEach(f => f.classList.remove("cache"));
    adv.forEach(f => f.classList.remove("cache"));
    graph.forEach(f => f.classList.remove("cache"));
    com.forEach(f => f.classList.remove("cache"));
});

sites.addEventListener("click", e => {
    e.preventDefault();
    web.forEach(f => f.classList.remove("cache"));
    fig.forEach(f => f.classList.add("cache"));
    adv.forEach(f => f.classList.add("cache"));
    graph.forEach(f => f.classList.add("cache"));
    com.forEach(f => f.classList.add("cache"));
});

designs.addEventListener("click", e => {
    e.preventDefault();
    fig.forEach(f => f.classList.remove("cache"));
    web.forEach(f => f.classList.add("cache"));
    adv.forEach(f => f.classList.add("cache"));
    graph.forEach(f => f.classList.add("cache"));
    com.forEach(f => f.classList.add("cache"));
});

audiovisuel.addEventListener("click", e => {
    e.preventDefault();
    adv.forEach(f => f.classList.remove("cache"));
    fig.forEach(f => f.classList.add("cache"));
    web.forEach(f => f.classList.add("cache"));
    graph.forEach(f => f.classList.add("cache"));
    com.forEach(f => f.classList.add("cache"));
});

communication.addEventListener("click", e => {
    e.preventDefault();
    com.forEach(f => f.classList.remove("cache"));
    graph.forEach(f => f.classList.add("cache"));
    adv.forEach(f => f.classList.add("cache"));
    fig.forEach(f => f.classList.add("cache"));
    web.forEach(f => f.classList.add("cache"));
});


graphisme.addEventListener("click", e => {
    e.preventDefault();
    graph.forEach(f => f.classList.remove("cache"));
    adv.forEach(f => f.classList.add("cache"));
    fig.forEach(f => f.classList.add("cache"));
    web.forEach(f => f.classList.add("cache"));
    com.forEach(f => f.classList.add("cache"));
});

