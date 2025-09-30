document.getElementById("year").innerText = new Date().getFullYear();
document.getElementById("findOptik").addEventListener("click", () => {
 if (navigator.geolocation) {
 navigator.geolocation.getCurrentPosition(showOptik, showError);
 } else {
 alert("Browser tidak mendukung Geolocation.");
 }
});
function showOptik(position) {
 const lat = position.coords.latitude;
 const lon = position.coords.longitude;
 const mapFrame = document.getElementById("mapFrame");
 const mapDiv = document.getElementById("map");
 mapFrame.src = `https:
 mapDiv.style.display = "block";
 const optikList = document.getElementById("optikList");
 optikList.innerHTML = `
 <li>Optik Sehat - Jl. Merdeka No. 12</li>
 <li>Optik Keluarga - Jl. Raya Sudirman No. 45</li>
 <li>Optik Medika - Jl. Diponegoro No. 7</li>
 `;
}
function showError(error) {
 switch(error.code) {
 case error.PERMISSION_DENIED:
 alert("Izin lokasi ditolak. Aktifkan agar bisa mencari optik terdekat.");
 break;
 case error.POSITION_UNAVAILABLE:
 alert("Lokasi tidak tersedia.");
 break;
 case error.TIMEOUT:
 alert("Permintaan lokasi timeout.");
 break;
 default:
 alert("Terjadi kesalahan saat mengambil lokasi.");
 }
}