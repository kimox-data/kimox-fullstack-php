let currentStep = 1;
const totalSteps = 10;

function showStep(step) {
    document.querySelectorAll('.step').forEach(function(el) {
        el.classList.remove('active');
    });
    document.getElementById('step' + step).classList.add('active');
}

function nextStep() {
    if (currentStep < totalSteps) {
        currentStep++;
        showStep(currentStep);
    }
}

function prevStep() {
    if (currentStep > 1) {
        currentStep--;
        showStep(currentStep);
    }
}

// Show the first step initially
showStep(currentStep);
// Wizard JS ends here


var choose_employment_method = document.getElementById('choose_employment_method');
    choose_employment_method.onchange = function(){
        if(this.value === 'employed'){
            document.getElementById('employer_details').style.display = "unset";
            document.getElementById('self_employed').style.display = "none";
        }else if(this.value === 'own_business'){
            document.getElementById('employer_details').style.display = "none";
            document.getElementById('self_employed').style.display = "unset";
        }else{
            document.getElementById('employer_details').style.display = "none";
            document.getElementById('self_employed').style.display = "none";
        }
    }

var apply_button = document.getElementById('apply_button');
    apply_button.onclick = function (){
        // alert('Button Clicked');
    }


    function submitLoanApplication(){
        var borrower = document.querySelector('borrower_details').onsubmit();
        var next_of_kin = document.querySelector('next_of_kin_details');
        var employer_details = document.querySelector('employer_details');
        var self_employed = document.querySelector('self_employed');
        var other_loan_facilities = document.querySelector('other_loan_facilities');
        var purpose_of_loan = document.querySelector('purpose_of_loan');
        var you_know_us = document.querySelector('you_know_us');


    }

