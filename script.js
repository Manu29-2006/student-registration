
$(document).ready(function() {

    $("#regForm").submit(function(event) {

        var mobile = $("#mobile").val();
        var pin = $("#pin").val();

        if (!/^[0-9]{10}$/.test(mobile)) {
            alert("Enter a valid 10-digit mobile number");
            event.preventDefault();
            return;
        }

        if (!/^[0-9]{6}$/.test(pin)) {
            alert("Enter a valid 6-digit PIN code");
            event.preventDefault();
            return;
        }

    });

});
