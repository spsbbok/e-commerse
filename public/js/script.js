// Active navigation highlight
document.addEventListener("DOMContentLoaded", () => {
  const currentPage = new URLSearchParams(window.location.search).get("page") || "home"

  // Highlight active nav item
  document.querySelectorAll(".nav-link, .bottom-nav-item").forEach((link) => {
    const href = link.getAttribute("href")
    if (href && href.includes("page=" + currentPage)) {
      link.classList.add("active")
    }
  })
})

// Confirm delete
function confirmDelete(message) {
  return confirm(message || "Apakah Anda yakin ingin menghapus?")
}

// Format currency
function formatRupiah(amount) {
  return "Rp " + Number.parseInt(amount).toLocaleString("id-ID")
}

// Image preview
function previewImage(input, previewId) {
  if (input.files && input.files[0]) {
    const reader = new FileReader()
    reader.onload = (e) => {
      document.getElementById(previewId).src = e.target.result
    }
    reader.readAsDataURL(input.files[0])
  }
}
