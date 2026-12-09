$(document).ready(function() {

$("#regForm").submit(function(event) {

event.preventDefault();

let mobile = $("#mobile").val();
let pin = $("#pin").val();

if(!/^[0-9]{10}$/.test(mobile)) {
alert("Enter valid 10 digit mobile number");
$("#mobile").focus();
return;
}

if(!/^[0-9]{6}$/.test(pin)) {
alert("Enter valid 6 digit PIN code");
$("#pin").focus();
return;
}

let output = "";

$(this).serializeArray().forEach(function(item) {

let value = $("<div>").text(item.value).html();

output += `
<div class="row">
<strong>${item.name}</strong>
<span>${value}</span>
</div>
`;

});

$("#output").html(output);

$("#formPage").hide();

$("#result").show();

window.scrollTo(0,0);

});

$("#regForm").on("reset", function() {
$("#result").hide();
$("#formPage").show();
});

});$(document).ready(function() {

$("#regForm").submit(function(event) {

event.preventDefault();

let mobile = $("#mobile").val();
let pin = $("#pin").val();

if(!/^[0-9]{10}$/.test(mobile)) {
alert("Enter valid 10 digit mobile number");
$("#mobile").focus();
return;
}

if(!/^[0-9]{6}$/.test(pin)) {
alert("Enter valid 6 digit PIN code");
$("#pin").focus();
return;
}

let output = "";

$(this).serializeArray().forEach(function(item) {

let value = $("<div>").text(item.value).html();

output += `
<div class="row">
<strong>${item.name}</strong>
<span>${value}</span>
</div>
`;

});

$("#output").html(output);

$("#formPage").hide();

$("#result").show();

window.scrollTo(0,0);

});

$("#regForm").on("reset", function() {
$("#result").hide();
$("#formPage").show();
});

});