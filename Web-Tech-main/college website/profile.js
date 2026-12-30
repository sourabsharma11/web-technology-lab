
const student = JSON.parse(sessionStorage.getItem("loggedInStudent"));

if (student === null) {
    window.location.href = "studentlogin.html";
} else {
    document.getElementById("topName").textContent = student.name;
    document.getElementById("topRoll").textContent = student.roll;

    document.getElementById("name").textContent = student.name;
    document.getElementById("personalRoll").textContent = student.roll;
    document.getElementById("email").textContent =
        student.email || "Not provided";

    document.getElementById("personalBranch").textContent = student.branch;
    document.getElementById("personalSemester").textContent = student.semester;
}

document.getElementById("logoutLink").addEventListener("click", function(event) {
    event.preventDefault();

    if (confirm("Are you sure you want to logout?")) {
        sessionStorage.removeItem("loggedInStudent");
        window.location.href = "studentlogin.html";
    }
});
