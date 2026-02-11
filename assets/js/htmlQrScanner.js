const html5QrCode = new Html5Qrcode("reader");

const qrCodeSuccessCallback = (decodedText, decodedResult) => {
    if (decodedText !== "") { 
        const validPrefix = "https://settribe.com/team/NCMS/sports_details.php?user=";
        
        // Check if the decoded text starts with the valid prefix
        if (decodedText.startsWith(validPrefix)) {
            html5QrCode.stop(); // Stop scanning
            window.location = decodedText; // Redirect to the scanned URL
        } else {
            alert("Invalid QR Code. Please scan a valid code.");
            html5QrCode.start({ facingMode: "environment" }, config, qrCodeSuccessCallback); // Restart scanning
        }
    }
};

const config = { fps: 30, qrbox: { width: 250, height: 250 } };

// Start QR Code scanner
html5QrCode.start({ facingMode: "environment" }, config, qrCodeSuccessCallback);



//const html5QrCode = new Html5Qrcode("reader");
//const qrCodeSuccessCallback = (decodedText, decodedResult) => {
//    // document.getElementById('data').innerHTML = decodedText;
//    
//    if(decodedText != ""){ 
//        html5QrCode.stop();
//        // window.location = "imageCapture?punch="+$("#punch").val();
//        window.location = decodedText;
//    }
//};
//const config = { fps: 30, qrbox: { width: 250, height: 250 } };
//
//html5QrCode.start({ facingMode: "environment" }, config, qrCodeSuccessCallback);
//
//html5QrCode.start({ facingMode: { exact: "environment" } }, config, qrCodeSuccessCallback);