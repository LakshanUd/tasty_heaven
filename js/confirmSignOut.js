function confirmSignOut() {
    var userConfirmed = confirm("Are you sure you want to Sign Out?");
    if (userConfirmed) {
        window.location.href = "signout.php";
    }
}