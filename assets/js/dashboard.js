// js/dashboard.js

document.addEventListener("DOMContentLoaded", () => {
  // Load header chung
  fetch("includes/header.html")
    .then(res => res.text())
    .then(html => document.getElementById("header-placeholder").innerHTML = html)
    .then(() => loadDashboardData())
    .catch(err => console.error("Không thể tải header:", err));
});

// 🔹 Hàm lấy dữ liệu thật từ MySQL thông qua PHP API
function loadDashboardData() {
  fetch("api/get_dashboard_data.php")
    .then(res => res.json())
    .then(students => {
      if (!Array.isArray(students)) {
        console.error("Lỗi dữ liệu:", students);
        return;
      }

      // Cập nhật chỉ số
      document.getElementById("totalStudents").textContent = students.length;
      document.getElementById("activeStudents").textContent = students.filter(s => s.status === "active").length;
      document.getElementById("averageScore").textContent = (
        students.reduce((sum, s) => sum + parseFloat(s.score || 0), 0) / students.length
      ).toFixed(1);
      document.getElementById("totalClasses").textContent = new Set(students.map(s => s.class)).size;

      // Hiển thị bảng
      const tbody = document.getElementById("studentsTableBody");
      tbody.innerHTML = students.map(s => `
        <tr>
          <td>${s.name}</td>
          <td>${s.class}</td>
          <td>${s.score}</td>
          <td>
            <span class="status-badge ${s.status === "active" ? "status-active" : "status-inactive"}">
              ${s.status === "active" ? "Đang học" : "Tạm nghỉ"}
            </span>
          </td>
          <td>
            <div class="action-buttons">
              <button class="btn btn-primary btn-sm" onclick="viewStudent(${s.id})">Xem</button>
              <button class="btn btn-secondary btn-sm" onclick="editStudent(${s.id})">Sửa</button>
              <button class="btn btn-danger btn-sm" onclick="deleteStudent(${s.id})">Xóa</button>
            </div>
          </td>
        </tr>
      `).join("");
    })
    .catch(err => {
      console.error("Lỗi khi tải dữ liệu:", err);
    });
}

// 🔹 Các hàm thao tác
function viewStudent(id) {
  alert(`Xem chi tiết học sinh ID: ${id}`);
}

function editStudent(id) {
  alert(`Chỉnh sửa học sinh ID: ${id}`);
}

function deleteStudent(id) {
  if (confirm("Bạn có chắc muốn xóa học sinh này?")) {
    alert(`Đã xóa học sinh ID: ${id}`);
    loadDashboardData();
  }
}
