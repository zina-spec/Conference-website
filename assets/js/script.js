
$(document).ready(function () {

    // Registration button
    $('[data-action="register"]').on('click', function () {

        alert("Registration will be available soon!");

    });

});
$('#contactForm').on('submit', function (e) {
    e.preventDefault();

    alert('Thank you for contacting us! We will get back to you soon.');

    this.reset();
});