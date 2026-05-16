let rows = document.querySelectorAll("table tr");

for(let i = 1; i <= 4; i++){

    let dev = rows[i].querySelector(".dev");
    let acc = rows[i].querySelector(".acc");

    dev.addEventListener("input", function(){

        if(dev.value !== ""){
            acc.disabled = true;
        }
        else{
            acc.disabled = false;
        }

        calculateTotal();
    });

    acc.addEventListener("input", function(){

        if(acc.value !== ""){
            dev.disabled = true;
        }
        else{
            dev.disabled = false;
        }

        calculateTotal();
    });
}

function calculateTotal(){

    let total = 0;

    let numbers =
    document.querySelectorAll("input[type='number']");

    numbers.forEach(function(input){

        if(input.value !== ""){

            total += Number(input.value);
        }

    });

    document.getElementById("total").value = total;
}