let currentPath = "";

function openLocation(path) {
  currentPath = path;
  updatePathBar();

  fetch("content.php?path=" + encodeURIComponent(path))
    .then((res) => res.text())
    .then((html) => {
      document.getElementById("contentArea").innerHTML = html;
    });
}

function showThisPC() {
  currentPath = "";
  updatePathBar();
  fetch("content.php?path=")
    .then((res) => res.text())
    .then((html) => {
      document.getElementById("contentArea").innerHTML = html;
    });
}

function createFolder() {
  let name = prompt("New folder name");
  if (!name) return;

  fetch("create_folder.php", {
    method: "POST",
    body: new URLSearchParams({
      folder: name,
      path: currentPath,
    }),
  }).then(() => openLocation(currentPath));
}

function goBack() {
  if (currentPath === "") return;

  // forward ke liye current save karo
  forwardPath = currentPath;

  let parts = currentPath.split("/");
  parts.pop();
  currentPath = parts.join("/");

  openLocation(currentPath);
}
function goForward() {
  if (forwardPath === "") return;

  currentPath = forwardPath;
  forwardPath = ""; // ek step ke baad clear

  openLocation(currentPath);
}

function updatePathBar() {
  if (currentPath === "" || currentPath === undefined) {
    document.getElementById("pathBar").value = "This PC";
  } else {
    document.getElementById("pathBar").value =
      "This PC > " + currentPath.replaceAll("/", " > ");
  }
}

function createFile() {
  let name = prompt("File name (example: note.txt)");
  if (!name) return;

  fetch("create_file.php", {
    method: "POST",
    body: new URLSearchParams({ file: name, path: currentPath }),
  }).then(() => openLocation(currentPath));
}

function openFilePicker() {
  document.getElementById("fileInput").click();
}

function uploadFile() {
  let input = document.getElementById("fileInput");
  let file = input.files[0];
  if (!file) return;

  let data = new FormData();
  data.append("file", file);
  data.append("path", currentPath);

  fetch("upload.php", { method: "POST", body: data }).then(() => {
    input.value = "";
    openLocation(currentPath);
  });
}

function renameItem(oldPath) {
  let newName = prompt("New name?");
  if (!newName) return;

  fetch("rename.php", {
    method: "POST",
    body: new URLSearchParams({ old: oldPath, new: newName }),
  }).then(() => openLocation(currentPath));
}

function deleteItem(itemPath) {
  if (!confirm("Delete?")) return;

  fetch("delete.php", {
    method: "POST",
    body: new URLSearchParams({ path: itemPath }),
  }).then(() => openLocation(currentPath));
}

function searchFiles() {
  let query = document.getElementById("searchInput").value.trim();

  fetch(
    "content.php?path=" +
      encodeURIComponent(currentPath) +
      "&search=" +
      encodeURIComponent(query)
  )
    .then((res) => res.text())
    .then((html) => {
      document.getElementById("contentArea").innerHTML = html;
    });
}

function toggleDropdown(id) {
  const content = document.getElementById(id);
  const icon = document.getElementById("icon-" + id);

  if (!content) return;

  if (content.style.display === "none") {
    content.style.display = "block";
    icon.classList.remove("fa-chevron-right");
    icon.classList.add("fa-chevron-down");
  } else {
    content.style.display = "none";
    icon.classList.remove("fa-chevron-down");
    icon.classList.add("fa-chevron-right");
  }
}
const app = document.querySelector(".app");

function minimizeWindow() {
  if (!app) return;

  // already minimized? kuch nahi
  if (app.classList.contains("minimized")) return;

  app.classList.remove("maximized");
  app.classList.add("minimized");
}

function toggleMaximize() {
  if (!app) return;

  // agar minimized hai → restore + maximize
  if (app.classList.contains("minimized")) {
    app.classList.remove("minimized");
    app.classList.add("maximized");
    return;
  }

  // normal ↔ maximize toggle
  app.classList.toggle("maximized");
}

function closeWindow() {
  if (!app) return;

  app.classList.remove("maximized");
  app.classList.add("minimized");
}

function openFile(path) {
  window.open("open_file.php?path=" + encodeURIComponent(path), "_blank");
}
// Page refresh par default view
document.addEventListener("DOMContentLoaded", function () {
  openLocation("");
});
