function checkAdmin() {
    return true;
}

function checkCustomer() {

    let admin = sessionStorage.getItem("sms_admin_logged_in");
    let customer = sessionStorage.getItem("sms_customer_logged_in");

    if (admin !== "true" && customer !== "true") {
        window.location.replace("login.php");
    }

}