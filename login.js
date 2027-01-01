function showSection(sectionId) {

    const sections = [
        "accountSelection",
        "adminLogin",
        "customerLogin",
        "customerRegister",
        "managerLogin"
    ];

    sections.forEach(function(id) {
        document.getElementById(id).style.display = "none";
    });

    document.getElementById(sectionId).style.display = "block";
}