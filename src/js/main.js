// ==========================
// JQUERY
// ==========================
import $ from "jquery";
window.$ = window.jQuery = $;

// ==========================
// BOOTSTRAP
// ==========================
import "bootstrap/dist/css/bootstrap.min.css";
import "bootstrap/dist/js/bootstrap.bundle.min.js";

// ==========================
// DATATABLES
// ==========================
import "datatables.net-bs5";
import "datatables.net-bs5/css/dataTables.bootstrap5.min.css";
import "datatables.net-responsive-bs5";
import "datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css";

// ==========================
// SWEETALERT2
// ==========================
import Swal from "sweetalert2";
window.Swal = Swal;

// ==========================
// FONTAWESOME
// ==========================
import "@fortawesome/fontawesome-free/css/all.min.css";

// ==========================
// CHARTJS
// ==========================
import Chart from "chart.js/auto";
window.Chart = Chart;

// ==========================
// SELECT2
// ==========================
import "select2/dist/css/select2.min.css";
import select2 from "select2";
select2();

// ==========================
// AXIOS
// ==========================
import axios from "axios";
window.axios = axios;

// ==========================
// UTILS
// ==========================
import "./utils/dt-helper.js";

// ==========================
// FULLCALENDAR
// ==========================
import "./fullcalendar.js";

// ==========================
// CSS PROPIO
// ==========================
import "../css/main.css";

console.log("Sistema cargado correctamente");
