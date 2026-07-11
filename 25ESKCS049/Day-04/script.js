
//Dark Mode Toggle Code
const darkBtn = document.querySelector("#darkBtn");

darkBtn.addEventListener("click", function(){

    document.body.classList.toggle("dark");

    if(document.body.classList.contains("dark")){
        darkBtn.textContent = "Light Mode";
    }
    else{
        darkBtn.textContent = "Dark Mode";
    }

});


//CountDown code
const btn=document.querySelector("#clickbtn");
        btn.addEventListener("click",function(){
            let count=parseInt(btn.dataset.count||0);
            count ++;
            btn.dataset.count=count;
            document.querySelector("#display").textContent=`Clicks:${count}`;
        });



// Form Validation
       const form = document.querySelector("#myform");

form.addEventListener("submit", function (event) {

    const name = document.querySelector("#fullName").value;
    const email = document.querySelector("#emailAddress").value;
    const password = document.querySelector("#password").value;
    const confirm = document.querySelector("#confirmPassword").value;

    if (name === "") {
        event.preventDefault();
       alert("Name cannot be empty!");
    }

    else if (!email.includes("@")) {
        event.preventDefault();
       alert("Enter a valid email address!");
    }

    else if (password !== confirm) {
        event.preventDefault();
        alert("Passwords do not match!"); 
    }

    else {
        alert("Form submitted successfully") ;
    }

});