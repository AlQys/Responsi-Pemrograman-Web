function validasiForm(){

    let namaTim = document.getElementById("namaTim").value.trim();
    let kapten = document.getElementById("kapten").value.trim();

    let errorTim = document.getElementById("errorTim");
    let errorKapten = document.getElementById("errorKapten");

    errorTim.innerHTML = "";
    errorKapten.innerHTML = "";

    let regex = /^[a-zA-Z0-9 ]+$/;

    let valid = true;

    if(namaTim == ""){
        errorTim.innerHTML = "Nama tim wajib diisi";
        valid = false;
    }
    else if(!regex.test(namaTim)){
        errorTim.innerHTML = "Nama tim hanya boleh huruf dan angka";
        valid = false;
    }

    if(kapten == ""){
        errorKapten.innerHTML = "Nama kapten wajib diisi";
        valid = false;
    }

    return valid;

}

