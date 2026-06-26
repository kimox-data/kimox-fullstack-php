// JavaScript to handle modal functionality
// Get the modal
var modal = document.getElementById("bookAppointmentModal");
// var modalE = document.getElementById("be_employer");
var modalP = document.getElementById("be_partner");

// Get the button that opens the modal
var btn = document.getElementById("bookAppointmentBtn");
// var emp = document.getElementById("beEmployer");
var ptn = document.getElementById("bePartner");

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];
// var spanE = document.getElementsByClassName("closeE")[0];
var spanP = document.getElementsByClassName("closeP")[0];

// When the user clicks the button, open the modal 
btn.onclick = function() {
    modal.style.display = "block";
    modalE.style.display = "none";
    modalP.style.display = "none";
}
emp.onclick = function() {
    modal.style.display = "none";
    modalE.style.display = "block";
    modalP.style.display = "none";
}
ptn.onclick = function() {
    modal.style.display = "none";
    modalE.style.display = "none";
    modalP.style.display = "block";
}

// When the user clicks on <span> (x), close the modal
span.onclick = function() {
    modal.style.display = "none";
}
spanE.onclick = function() {
    modalE.style.display = "none";
}
spanP.onclick = function() {
    modalP.style.display = "none";
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }else if(event.target == modalE){
    modalE.style.display = "none";
  }else if(event.target == modalP){
    modalP.style.display = "none";
  }
}

// Handle form submission
document.getElementById("appointmentForm").addEventListener("submit", function(event) {
  // Prevent default form submission
  event.preventDefault();
  
  // Perform form validation and submission here
  // For simplicity, let's just close the modal for now
  modal.style.display = "none";
  modalE.style.display = "none";
  modalP.style.display = "none";
});