// banner_live_preview.js
document.addEventListener("DOMContentLoaded", () => {
  const chk = document.getElementById("preview_enabled");
  const controls = document.getElementById("cropControls");
  const preview = document.getElementById("bannerPreview");
  const img = document.getElementById("previewImg");

  const urlInput = document.getElementById("banner_home_url");
  const posX = document.getElementById("pos_x");
  const posY = document.getElementById("pos_y");
  const zoom = document.getElementById("zoom");

  function apply() {
    if (!img) return;
    if (posX) img.style.setProperty("--pos-x", posX.value + "%");
    if (posY) img.style.setProperty("--pos-y", posY.value + "%");
    if (zoom) img.style.setProperty("--zoom", zoom.value + "%");
  }

  if (posX) posX.addEventListener("input", apply);
  if (posY) posY.addEventListener("input", apply);
  if (zoom) zoom.addEventListener("input", apply);

  if (urlInput) {
    urlInput.addEventListener("input", () => {
      if (img) img.src = urlInput.value;
    });
  }

  if (chk) {
    chk.addEventListener("change", () => {
      controls.style.display = chk.checked ? "grid" : "none";
      preview.style.display = chk.checked ? "block" : "none";
    });
  }

  apply();
});
