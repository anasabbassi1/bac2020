function alpha(ch) {
    for (i=0;i<ch.length;i++){
        c=ch.charAt(i).toUpperCase();
        if (c < "A" || c > "Z"){
            return false;
        }
    }
    return true;

}
function verif1() {
    var permis=document.getElementById("permis").value;
    var nom=document.getElementById("nom").value;
    var prenom=document.getElementById("prenom").value;
    var hommme = document.getElementById("homme").value;
    var femme = document.getElementById("femme").value;
    if( permis=="" || nom=="" || prenom=="" || (hommme=="" && femme=="") ){
        alert("Veuillez remplir tous les champs");
        return false;
    }
    if (permis.length != 8){
        alert("Le numéro de permis doit comporter 8 caractères");
        return false;
    }
    if (permis.charAt(2) !== '/') {
        alert("Le troisième caractère doit être un '/'");
        return false;
    }
    if(nom.length < 3 || nom.length > 20 || prenom.length < 3 || prenom.length > 20){
        alert("Les champs Nom et Prénom doivent comporter entre 3 et 20 caractères");
        return false;
    }
    if(alpha(nom) || alpha(prenom)){
        alert("Les champs Nom et Prénom doivent contenir uniquement des lettres");
        return false;
    }
    if(!femme.checked && !hommme.checked){
        alert("Veuillez sélectionner un genre");
        return false;
    }
    
}
function verif2() {
    var permis=document.getElementById("permis").value;
    var s=document.getElementById("s").selectedIndex;
    var securite=document.getElementById("securite").value;
    var conduite=document.getElementById("conduite").value;
    var confort=document.getElementById("confort").value;
    var robot=document.getElementById("robot").value;
    if( permis=="" || s==0){
        alert("Veuillez remplir tous les champs");
        return false;
    }
    if (permis.length != 8){
        alert("Le numéro de permis doit comporter 8 caractères");
        return false;
    }
    if (permis.charAt(2) !== '/') {
        alert("Le troisième caractère doit être un '/'");
        return false;
    }    
    if (Number(securite) < 1 || Number(securite) > 5 || Number(conduite) < 1 || Number(conduite) > 5 || Number(confort) < 1 || Number(confort) > 5){
        alert("Les notes doivent être comprises entre 1 et 5");
        return false;
    }
    if(!robot.checked){
        alert("Veuillez cocher la case robot");
        return false;
    }

}