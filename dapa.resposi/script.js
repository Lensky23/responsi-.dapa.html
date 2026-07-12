const form = document.getElementById("formReservasi");

form.addEventListener("submit", function(e){

    let valid = true;

    document.getElementById("errPemilik").innerHTML="";
    document.getElementById("errHewan").innerHTML="";
    document.getElementById("errTanggal").innerHTML="";

    const pemilik = document.getElementById("pemilik").value.trim();
    const hewan = document.getElementById("hewan").value.trim();
    const tanggal = document.getElementById("tanggal").value;

    if(pemilik==""){
        document.getElementById("errPemilik").innerHTML="Nama pemilik wajib diisi";
        valid=false;
    }

    if(hewan==""){
        document.getElementById("errHewan").innerHTML="Nama hewan wajib diisi";
        valid=false;
    }

    if(tanggal==""){
        document.getElementById("errTanggal").innerHTML="Tanggal booking wajib diisi";
        valid=false;
    }

    if(!valid){
        e.preventDefault();
    }

});