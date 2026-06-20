function copyURL(){

    let copyText = document.getElementById("shortURL");

    copyText.select();

    copyText.setSelectionRange(0, 99999);

    navigator.clipboard.writeText(copyText.value);

    alert("Short URL Copied!");
}