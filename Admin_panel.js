document.addEventListener("DOMContentLoaded", () => {
  // Initially, clear the table and display the stats
  const tbody = document.getElementById("requests-body");
  tbody.innerHTML = ""; // Ensure the table is empty on load

  // Set stats to zero on load
  updateStats([]);

  // Fetch all requests initially, but no data will be displayed until the user selects a category
  fetchRequests();
});

// Fetch all requests from the server
function fetchRequests() {
  fetch("fetch_requests.php")
    .then(res => res.json())
    .then(data => {
      console.log("Fetched all requests:", data); // Debugging line
      // Store the fetched data globally
      window.allRequestsData = data;

      // Initially, no data is displayed until a filter is applied
      updateStats(data);
    })
    .catch(error => {
      console.error("Error fetching requests:", error);
    });
}

// Function to populate the table with requests (Pending, Approved, or Rejected)
function populateTable(requests) {
  const tbody = document.getElementById("requests-body");
  tbody.innerHTML = ""; // Clear the table before adding rows

  requests.forEach(request => {
    const row = document.createElement("tr");

    // Create the HTML for the row
    row.innerHTML = `
      <td>${request.name}</td>
      <td>${request.student_username}</td>
      <td>${request.course}</td>
      <td>${request.year}</td>
      <td>${request.reason}</td>
      <td class="status">${request.status}</td>
      <td>
        ${request.status === "Pending" ? `
          <button class="btn approve" onclick="changeStatus(${request.request_id}, 'Approved', this)">Approve</button>
          <button class="btn reject" onclick="changeStatus(${request.request_id}, 'Rejected', this)">Reject</button>
        ` : ''}
      </td>
    `;

    // Append the row to the table body
    tbody.appendChild(row);
  });
}

// Function to update stats based on the data
function updateStats(data) {
  let total = data.length;
  let approved = 0;
  let pending = 0;
  let rejected = 0;

  data.forEach(request => {
    if (request.status === "Approved") approved++;
    else if (request.status === "Pending") pending++;
    else if (request.status === "Rejected") rejected++;
  });

  document.getElementById("total-requests").textContent = total;
  document.getElementById("approved-requests").textContent = approved;
  document.getElementById("pending-requests").textContent = pending;
  document.getElementById("rejected-requests").textContent = rejected;
}

// Function to change the status of a request
function changeStatus(id, newStatus, button) {
  const formData = new URLSearchParams();
  formData.append("id", id);
  formData.append("status", newStatus);

  fetch("update_status.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: formData.toString()
  })
  .then(res => res.text())
  .then(msg => {
    console.log("Server says:", msg);

    if (msg.includes("Status Updated Successfully")) {
      const row = button.closest("tr");
      row.remove(); // Remove the row from the table after status change

      // Recalculate stats visually
      updateStatsAfterStatusChange(newStatus);
      alert(msg); // Optional: show the success message
    } 
  })
  .catch(err => {
    alert("Fetch error: " + err);
  });
}

// Function to update the stats after a status change
function updateStatsAfterStatusChange(newStatus) {
  const total = document.getElementById("total-requests");
  const pending = document.getElementById("pending-requests");
  const approved = document.getElementById("approved-requests");
  const rejected = document.getElementById("rejected-requests");

  total.textContent = parseInt(total.textContent) || 0;
  pending.textContent = Math.max(0, parseInt(pending.textContent) - 1);

  if (newStatus === "Approved") {
    approved.textContent = parseInt(approved.textContent) + 1;
  } else {
    rejected.textContent = parseInt(rejected.textContent) + 1;
  }
}

// Function to log out the user
function logout() {
  sessionStorage.clear();
  localStorage.clear();
  window.location.href = "home.html";
}

// Sidebar Functions for Viewing Different Requests
function showAllRequests() {
  const pendingRequests = window.allRequestsData.filter(request => request.status === "Pending");
  populateTable(pendingRequests);
  updateStats(window.allRequestsData); // Update the stats based on all data
}

function showApproved() {
  const approvedRequests = window.allRequestsData.filter(request => request.status === "Approved");
  populateTable(approvedRequests);
  updateStats(window.allRequestsData); // Update the stats based on all data
}

function showRejected() {
  const rejectedRequests = window.allRequestsData.filter(request => request.status === "Rejected");
  populateTable(rejectedRequests);
  updateStats(window.allRequestsData); // Update the stats based on all data
}

// Function to download all requests as a CSV file
function downloadCSV() {
  const data = window.allRequestsData;
  const csvData = convertToCSV(data);
  const blob = new Blob([csvData], { type: 'text/csv' });
  const link = document.createElement('a');
  link.href = URL.createObjectURL(blob);
  link.download = 'requests_report.csv';
  link.click();
}

// Function to convert JSON data to CSV format
function convertToCSV(data) {
  const header = ["Student Name", "Enroll No", "Course", "Year of Study", "Reason", "Status"];
  const rows = data.map(request => [
    request.name,
    request.student_username,
    request.course,
    request.year,
    request.reason,
    request.status
  ]);

  const csvContent = [header, ...rows];
  return csvContent.map(row => row.join(',')).join('\n');
}
