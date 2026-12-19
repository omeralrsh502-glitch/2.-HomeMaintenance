function showRegister(){

document.getElementById("loginBox").style.display="none";

document.getElementById("registerBox").style.display="block";

document.querySelectorAll(".tab-btn")[0].classList.remove("active");

document.querySelectorAll(".tab-btn")[1].classList.add("active");

}

function showLogin(){

document.getElementById("registerBox").style.display="none";

document.getElementById("loginBox").style.display="block";

document.querySelectorAll(".tab-btn")[1].classList.remove("active");

document.querySelectorAll(".tab-btn")[0].classList.add("active");

}