document.addEventListener("DOMContentLoaded", () => {
  const reasonSelect = document.getElementById("reason");
  const customReasonDiv = document.getElementById("customReasonDiv");
  const customReasonInput = document.getElementById("customReason");

  reasonSelect.addEventListener("change", function () {
    if (this.value === "Other") {
      customReasonDiv.style.display = "block";
    } else {
      customReasonDiv.style.display = "none";
      customReasonInput.value = "";
    }
  });

  document.getElementById("bonafideForm").addEventListener("submit", function (e) {
    e.preventDefault();

    let selectedReason = reasonSelect.value;
    if (selectedReason === "Other") {
      selectedReason = customReasonInput.value.trim();
    }

    if (!selectedReason) {
      alert("Please specify a valid reason.");
      return;
    }

    fetch("bonafide.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: `reason=${encodeURIComponent(selectedReason)}`
    })
    .then(res => res.text())
    .then(data => {
      alert(data);
      location.reload();
    })
    .catch(err => {
      console.error("Submission failed:", err);
      alert("Error submitting request.");
    });
  });
});

function logout() {
  window.location.href = "Home.html";
}

function showProfile() {
  const formContainer = document.getElementById("applyContainer");
  const profileContainer = document.getElementById("profileContainer");
  const historyContainer = document.getElementById("historyContainer");

  formContainer.style.display = "none";
  historyContainer.style.display = "none";
  profileContainer.style.display = "block";
  profileContainer.innerHTML = "<p>Loading profile...</p>";

  fetch("get_profile.php")
    .then(response => response.json())
    .then(data => {
      if (data.error) {
        profileContainer.innerHTML = `<p>Error: ${data.error}</p>`;
      } else {
        const profileImgSrc = data.profile_photo
          ? data.profile_photo
          : "Images/Icon.jpg";

        profileContainer.innerHTML = `
          <div class="profile-wrapper">
            <div class="profile-pic-container">
              <img src="${profileImgSrc}" alt="Profile Picture" class="profile-pic" />
            </div>
            <div class="profile-info">
              <h2>Your Profile</h2>
              <p><strong>Name:</strong> ${data.full_name}</p>
              <p><strong>Username (PRN):</strong> ${data.username}</p>
              <p><strong>Course:</strong> ${data.course}</p>
              <p><strong>Class:</strong> ${data.class}</p>
              <p><strong>Year:</strong> ${data.year}</p>
              <p><strong>Email:</strong> ${data.email}</p>
              <p><strong>Phone:</strong> ${data.phone}</p>
              <br>
              <button id="updateBtn" class="update-btn">Update Info</button>
            </div>
          </div>
        `;

        document.getElementById("updateBtn").addEventListener("click", () => {
          profileContainer.innerHTML = `
            <h2>Update Your Information</h2>
            <form id="updateForm" enctype="multipart/form-data" style="max-width: 500px;">
              <div style="margin-bottom: 10px;">
                <label>Full Name:</label>
                <input type="text" name="full_name" value="${data.full_name}" required>
              </div>
              <div style="margin-bottom: 10px;">
                <label>Course:</label>
                <input type="text" name="course" value="${data.course}" required>
              </div>
              <div style="margin-bottom: 10px;">
                <label>Class:</label>
                <input type="text" name="class" value="${data.class}" required>
              </div>
              <div style="margin-bottom: 10px;">
                <label>Year:</label>
                <input type="number" name="year" value="${data.year}" required>
              </div>
              <div style="margin-bottom: 10px;">
                <label>Email:</label>
                <input type="email" name="email" value="${data.email}" required>
              </div>
              <div style="margin-bottom: 10px;">
                <label>Phone:</label>
                <input type="text" name="phone" value="${data.phone}" required>
              </div>
              <div style="margin-bottom: 10px;">
                <label>Update Profile Photo:</label>
                <input type="file" name="profile_photo" accept="image/*">
              </div>
              <input type="hidden" name="username" value="${data.username}">
              <button type="submit" class="update-btn">Save Changes</button>
            </form>
            <br>
            <button onclick="showProfile()" class="update-btn" style="background-color: gray;">Cancel</button>
          `;

          document.getElementById("updateForm").addEventListener("submit", function (e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch("update_profile.php", {
              method: "POST",
              body: formData
            })
              .then(response => response.text())
              .then(result => {
                alert(result);
                showProfile(); // Refresh
              })
              .catch(error => {
                console.error("Update error:", error);
                alert("Failed to update profile.");
              });
          });
        });
      }
    })
    .catch(err => {
      console.error("Error fetching profile:", err);
      profileContainer.innerHTML = "<p>Failed to load profile.</p>";
    });
}

function showHistory() {
  const formContainer = document.getElementById("applyContainer");
  const profileContainer = document.getElementById("profileContainer");
  const historyContainer = document.getElementById("historyContainer");

  formContainer.style.display = "none";
  profileContainer.style.display = "none";
  historyContainer.style.display = "block";
  historyContainer.innerHTML = "<p>Loading application history...</p>";

  fetch("get_history.php")
    .then(response => response.json())
    .then(data => {
      if (data.error) {
        historyContainer.innerHTML = `<p>Error: ${data.error}</p>`;
      } else if (data.length === 0) {
        historyContainer.innerHTML = "<p>No applications found.</p>";
      } else {
        let tableHTML = `
          <h2>Application History</h2>
          <table border="1" cellspacing="2" cellpadding="10" style="width: 90%; margin: auto; text-align: center;">
            <tr>
              <th>ID</th>
              <th>Reason</th>
              <th>Status</th>
              <th>Date Applied</th>
            </tr>
        `;

        data.forEach(request => {
          tableHTML += `
            <tr>
              <td>${request.request_id}</td>
              <td>${request.reason}</td>
              <td>${request.status}</td>
              <td>${request.applied_on}</td>
            </tr>
          `;
        });

        tableHTML += "</table>";
        historyContainer.innerHTML = tableHTML;
      }
    })
    .catch(err => {
      console.error("Error fetching history:", err);
      historyContainer.innerHTML = "<p>Failed to load application history.</p>";
    });
}


