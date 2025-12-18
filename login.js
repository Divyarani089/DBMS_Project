function login() {
  // Clear previous error
  document.getElementById("errorMsg").innerText = "";

  const username = document.getElementById("username").value.trim();
  const password = document.getElementById("password").value.trim();
  const role = document.getElementById("role").value.trim();

  if (!username || !password || !role) {
      document.getElementById("errorMsg").innerText = "Please fill all fields.";
      return;
  }

  console.log("Sending:", username, password, role);

  fetch("login.php", {
      method: "POST",
      headers: {
          "Content-Type": "application/x-www-form-urlencoded",
      },
      body: `username=${encodeURIComponent(username)}&password=${encodeURIComponent(password)}&role=${encodeURIComponent(role)}`
  })
  .then(response => response.text())
  .then(result => {
      const trimmed = result.trim();
      console.log("Received:", trimmed);

      if (trimmed === "admin") {
          window.location.href = "Admin_Panel.html";
      } else if (trimmed === "student") {
          window.location.href = "bonafide.html";
      } else if (trimmed === "info_form") {
          window.location.href = "student_info_form.html";
      } else if (trimmed === "Incorrect password!") {
          document.getElementById("errorMsg").innerText = "Incorrect password!";
      } else if (trimmed === "User not found or role mismatch!") {
          document.getElementById("errorMsg").innerText = "User not found or role mismatch!";
      } else if (trimmed === "Missing required fields.") {
          document.getElementById("errorMsg").innerText = "Please fill all fields.";
      } else {
          document.getElementById("errorMsg").innerText = "Invalid credentials!";
      }
  })
  .catch(error => {
      console.error("Error:", error);
      document.getElementById("errorMsg").innerText = "Something went wrong. Try again.";
  });
}
