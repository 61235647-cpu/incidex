import { getSupabaseClient, getCurrentUser, getCurrentProfile } from "./incidencias.js";

const $ = (id) => document.getElementById(id);
const state = { supabase: null, user: null, profile: null, consultants: [], designs: [], incidents: [] };
const canManage = () => ["admin", "supervisor"].includes(state.profile?.roles?.codigo);

function message(id, text, error = false) {
  const el = $(id);
  if (!el) return;
  el.textContent = text || "";
  el.classList.toggle("message-error", error);
  el.classList.toggle("message-success", Boolean(text) && !error);
}
function cell(row, value) {
  const td = document.createElement("td");
  td.textContent = value ?? "—";
  row.appendChild(td);
  return td;
}
function actionButton(label, id, action) {
  const button = document.createElement("button");
  button.type = "button";
  button.className = "table-action";
  button.textContent = label;
  button.dataset.id = id;
  button.dataset.action = action;
  return button;
}
function fullName(person) {
  return [person?.nombres, person?.apellidos].filter(Boolean).join(" ") || "—";
}
function setFormAccess() {
  document.querySelectorAll("[data-manager-only]").forEach((el) => {
    el.hidden = !canManage();
  });
}
async function loadConsultants() {
  const result = await state.supabase.from("consultores").select("*").order("nombres");
  if (result.error) throw result.error;
  state.consultants = result.data || [];
  renderConsultants();
}
function renderConsultants() {
  const body = $("consultantRows");
  const empty = $("consultantEmpty");
  const table = $("consultantTableWrap");
  body.replaceChildren();
  state.consultants.forEach((person) => {
    const tr = document.createElement("tr");
    cell(tr, person.codigo);
    cell(tr, fullName(person));
    cell(tr, person.email);
    cell(tr, person.especialidad);
    cell(tr, person.empresa);
    cell(tr, person.estado);
    const actions = document.createElement("td");
    if (canManage()) actions.appendChild(actionButton("Editar", person.id, "edit-consultant"));
    tr.appendChild(actions);
    body.appendChild(tr);
  });
  empty.hidden = state.consultants.length > 0;
  table.hidden = state.consultants.length === 0;
  const count = $("consultantCount");
  if (count) count.textContent = String(state.consultants.length);
}
function openConsultantForm(person = null) {
  if (!canManage()) return;
  $("consultantForm").reset();
  $("consultantId").value = person?.id || "";
  $("consultantFormTitle").textContent = person ? "Editar consultor" : "Registrar consultor";
  ["codigo","nombres","apellidos","email","telefono","especialidad","empresa","fecha_inicio","fecha_fin","estado"].forEach((key) => {
    const input = $("consultant" + key[0].toUpperCase() + key.slice(1));
    if (input) input.value = person?.[key] ?? (key === "estado" ? "activo" : "");
  });
  $("consultantFormPanel").hidden = false;
  message("consultantFormMessage", "");
  $("consultantFormPanel").scrollIntoView({ behavior: "smooth", block: "start" });
}
async function saveConsultant(event) {
  event.preventDefault();
  if (!canManage()) {
    message("consultantFormMessage", "Tu rol no permite administrar consultores.", true);
    return;
  }
  const id = $("consultantId").value;
  const payload = {
    codigo: $("consultantCodigo").value.trim(),
    nombres: $("consultantNombres").value.trim(),
    apellidos: $("consultantApellidos").value.trim(),
    email: $("consultantEmail").value.trim() || null,
    telefono: $("consultantTelefono").value.trim() || null,
    especialidad: $("consultantEspecialidad").value.trim() || null,
    empresa: $("consultantEmpresa").value.trim() || null,
    fecha_inicio: $("consultantFecha_inicio").value || null,
    fecha_fin: $("consultantFecha_fin").value || null,
    estado: $("consultantEstado").value
  };
  const button = $("saveConsultantButton");
  button.disabled = true;
  message("consultantFormMessage", "Guardando consultor…");
  try {
    const query = id
      ? state.supabase.from("consultores").update(payload).eq("id", id)
      : state.supabase.from("consultores").insert(payload);
    const result = await query;
    if (result.error) throw result.error;
    $("consultantFormPanel").hidden = true;
    await loadConsultants();
    message("consultantFormMessage", "");
    notify("Consultor guardado correctamente.");
  } catch (error) {
    message("consultantFormMessage", error.message || "No se pudo guardar el consultor.", true);
  } finally {
    button.disabled = false;
  }
}
async function loadDesigns() {
  const result = await state.supabase.from("disenos")
    .select("id,titulo,descripcion,estado,url_recurso,fecha_entrega,created_at,created_by")
    .order("created_at", { ascending: false });
  if (result.error) throw result.error;
  state.designs = result.data || [];
  renderDesigns();
}
function renderDesigns() {
  const body = $("designRows");
  body.replaceChildren();
  state.designs.forEach((design) => {
    const tr = document.createElement("tr");
    cell(tr, design.titulo);
    cell(tr, design.descripcion);
    cell(tr, design.estado.replaceAll("_", " "));
    cell(tr, design.fecha_entrega ? new Intl.DateTimeFormat("es-PE", { dateStyle: "medium" }).format(new Date(design.fecha_entrega)) : "—");
    const resource = document.createElement("td");
    if (design.url_recurso) {
      try {
        const url = new URL(design.url_recurso);
        if (["http:", "https:"].includes(url.protocol)) {
          const link = document.createElement("a");
          link.href = url.href; link.target = "_blank"; link.rel = "noopener noreferrer";
          link.textContent = "Abrir recurso"; resource.appendChild(link);
        } else resource.textContent = "—";
      } catch { resource.textContent = "—"; }
    } else resource.textContent = "—";
    tr.appendChild(resource);
    const actions = document.createElement("td");
    if (canManage()) actions.appendChild(actionButton("Editar", design.id, "edit-design"));
    tr.appendChild(actions);
    body.appendChild(tr);
  });
  $("designEmpty").hidden = state.designs.length > 0;
  $("designTableWrap").hidden = state.designs.length === 0;
}
function openDesignForm(design = null) {
  if (!canManage()) return;
  $("designForm").reset();
  $("designId").value = design?.id || "";
  $("designFormTitle").textContent = design ? "Editar diseño" : "Registrar diseño";
  $("designTitle").value = design?.titulo || "";
  $("designDescription").value = design?.descripcion || "";
  $("designStatus").value = design?.estado || "pendiente";
  $("designUrl").value = design?.url_recurso || "";
  $("designDueDate").value = design?.fecha_entrega ? design.fecha_entrega.slice(0,10) : "";
  $("designFormPanel").hidden = false;
  message("designFormMessage", "");
  $("designFormPanel").scrollIntoView({ behavior: "smooth", block: "start" });
}
async function saveDesign(event) {
  event.preventDefault();
  if (!canManage()) {
    message("designFormMessage", "Tu rol no permite administrar diseños.", true);
    return;
  }
  const id = $("designId").value;
  const payload = {
    titulo: $("designTitle").value.trim(),
    descripcion: $("designDescription").value.trim() || null,
    estado: $("designStatus").value,
    url_recurso: $("designUrl").value.trim() || null,
    fecha_entrega: $("designDueDate").value ? new Date($("designDueDate").value + "T12:00:00").toISOString() : null
  };
  if (!id) payload.created_by = state.user.id;
  const button = $("saveDesignButton");
  button.disabled = true;
  message("designFormMessage", "Guardando diseño…");
  try {
    const query = id
      ? state.supabase.from("disenos").update(payload).eq("id", id)
      : state.supabase.from("disenos").insert(payload);
    const result = await query;
    if (result.error) throw result.error;
    $("designFormPanel").hidden = true;
    await loadDesigns();
    notify("Diseño guardado correctamente.");
  } catch (error) {
    message("designFormMessage", error.message || "No se pudo guardar el diseño.", true);
  } finally {
    button.disabled = false;
  }
}
async function loadIncidentsForReports() {
  const result = await state.supabase.from("incidencias")
    .select("id,codigo,titulo,created_at,consultores(nombres,apellidos),categorias(nombre),prioridades(nombre),estados_incidencia(nombre)")
    .order("created_at", { ascending: false });
  if (result.error) throw result.error;
  state.incidents = result.data || [];
  renderDashboard();
  renderReport();
}
function renderDashboard() {
  const rows = state.incidents;
  const status = (name) => rows.filter((item) => item.estados_incidencia?.nombre?.toLocaleLowerCase("es") === name).length;
  const open = rows.filter((item) => ["registrada","asignada"].includes(item.estados_incidencia?.nombre?.toLocaleLowerCase("es")));
  const progress = status("en proceso") + status("en revisión");
  const closed = status("cerrada") + status("resuelta") + status("cancelada");
  $("totalIncidentsValue").textContent = String(rows.length);
  $("openIncidentsValue").textContent = String(open.length);
  $("progressIncidentsValue").textContent = String(progress);
  $("closedIncidentsValue").textContent = String(closed);
  $("dashboardTotalDonut").textContent = String(rows.length);
  $("dashboardOpenLegend").textContent = String(open.length);
  $("dashboardProgressLegend").textContent = String(progress);
  $("dashboardClosedLegend").textContent = String(closed);
  const donut = document.querySelector(".donut-chart");
  if (donut) {
    const total = Math.max(1, rows.length);
    const openPct = open.length / total * 100;
    const progressPct = progress / total * 100;
    const closedPct = closed / total * 100;
    donut.style.background = "conic-gradient(#285b91 0 " + openPct + "%, #527fa8 " + openPct + "% " + (openPct + progressPct) + "%, #91abc4 " + (openPct + progressPct) + "% " + (openPct + progressPct + closedPct) + "%)";
  }
  $("dashboardRecentRows").replaceChildren();
  rows.slice(0,5).forEach((item) => {
    const tr = document.createElement("tr");
    cell(tr, fullName(item.consultores));
    cell(tr, item.titulo);
    cell(tr, item.categorias?.nombre);
    cell(tr, new Intl.DateTimeFormat("es-PE", { dateStyle: "medium" }).format(new Date(item.created_at)));
    cell(tr, item.prioridades?.nombre);
    cell(tr, item.estados_incidencia?.nombre);
    $("dashboardRecentRows").appendChild(tr);
  });
  const ranking = new Map();
  rows.forEach((item) => {
    const name = fullName(item.consultores);
    if (name !== "—") ranking.set(name, (ranking.get(name) || 0) + 1);
  });
  const rankingRoot = $("dashboardRanking");
  rankingRoot.replaceChildren();
  [...ranking.entries()].sort((a,b) => b[1]-a[1]).slice(0,5).forEach(([name,total],index) => {
    const row = document.createElement("div");
    row.className = "ranking-row";
    const rank = document.createElement("span"); rank.className = "rank-number"; rank.textContent = String(index+1).padStart(2,"0");
    const avatar = document.createElement("span"); avatar.className = "consultant-avatar"; avatar.textContent = name.split(/\s+/).slice(0,2).map(x=>x[0]).join("").toUpperCase();
    const person = document.createElement("div"); person.className = "rank-person";
    const strong = document.createElement("strong"); strong.textContent = name;
    const small = document.createElement("span"); small.textContent = "Consultor";
    person.append(strong,small);
    const bar = document.createElement("div"); bar.className = "rank-bar";
    const fill = document.createElement("i"); fill.style.width = (Math.max(8,total/Math.max(1,rows.length)*100)) + "%"; bar.appendChild(fill);
    const count = document.createElement("strong"); count.className = "rank-total"; count.textContent = String(total);
    row.append(rank,avatar,person,bar,count); rankingRoot.appendChild(row);
  });
  if (!rankingRoot.children.length) rankingRoot.textContent = "Aún no hay incidencias asociadas a consultores.";
  $("dashboardEmptyRecent").hidden = rows.length > 0;
}
function reportRows() {
  const search = $("reportSearch").value.trim().toLocaleLowerCase("es");
  const status = $("reportStatus").value;
  const from = $("reportFrom").value;
  const to = $("reportTo").value;
  return state.incidents.filter((item) => {
    const name = fullName(item.consultores).toLocaleLowerCase("es");
    const date = item.created_at.slice(0,10);
    return (!search || name.includes(search) || item.titulo.toLocaleLowerCase("es").includes(search) || item.codigo.toLocaleLowerCase("es").includes(search))
      && (!status || item.estados_incidencia?.nombre === status)
      && (!from || date >= from) && (!to || date <= to);
  });
}
function renderReport() {
  const rows = reportRows();
  const body = $("reportRows");
  body.replaceChildren();
  rows.forEach((item) => {
    const tr = document.createElement("tr");
    cell(tr,item.codigo); cell(tr,item.titulo); cell(tr,fullName(item.consultores));
    cell(tr,item.categorias?.nombre); cell(tr,item.prioridades?.nombre);
    cell(tr,item.estados_incidencia?.nombre);
    cell(tr,new Intl.DateTimeFormat("es-PE",{dateStyle:"medium"}).format(new Date(item.created_at)));
    body.appendChild(tr);
  });
  $("reportEmpty").hidden = rows.length > 0;
  $("reportTableWrap").hidden = rows.length === 0;
  $("reportResultCount").textContent = rows.length + " resultado(s)";
}
function exportCSV() {
  const rows = reportRows();
  const headers = ["Código","Título","Consultor","Categoría","Prioridad","Estado","Fecha"];
  const values = rows.map((item) => [item.codigo,item.titulo,fullName(item.consultores),item.categorias?.nombre,item.prioridades?.nombre,item.estados_incidencia?.nombre,item.created_at]);
  const csv = [headers,...values].map((line) => line.map((value) => '"' + String(value ?? "").replaceAll('"','""') + '"').join(";")).join("\r\n");
  const blob = new Blob(["\uFEFF",csv],{type:"text/csv;charset=utf-8"});
  const url = URL.createObjectURL(blob);
  const link = document.createElement("a"); link.href=url; link.download="incidex-reporte.csv"; link.click();
  URL.revokeObjectURL(url);
}
function notify(text) {
  const toast = $("toast");
  toast.textContent = text; toast.classList.add("show");
  window.setTimeout(() => toast.classList.remove("show"), 2800);
}
function wireEvents() {
  $("newConsultantButton").addEventListener("click", () => openConsultantForm());
  $("consultantForm").addEventListener("submit", saveConsultant);
  $("cancelConsultantButton").addEventListener("click", () => { $("consultantFormPanel").hidden=true; });
  $("consultantRows").addEventListener("click", (event) => {
    const button = event.target.closest("[data-action='edit-consultant']");
    if (button) openConsultantForm(state.consultants.find((item) => item.id === button.dataset.id));
  });
  $("newDesignButton").addEventListener("click", () => openDesignForm());
  $("designForm").addEventListener("submit", saveDesign);
  $("cancelDesignButton").addEventListener("click", () => { $("designFormPanel").hidden=true; });
  $("designRows").addEventListener("click", (event) => {
    const button = event.target.closest("[data-action='edit-design']");
    if (button) openDesignForm(state.designs.find((item) => item.id === button.dataset.id));
  });
  ["reportSearch","reportStatus","reportFrom","reportTo"].forEach((id) => {
    $(id).addEventListener("input", renderReport);
    $(id).addEventListener("change", renderReport);
  });
  $("clearReportFilters").addEventListener("click", () => {
    ["reportSearch","reportStatus","reportFrom","reportTo"].forEach((id) => { $(id).value=""; });
    renderReport();
  });
  $("exportReportButton").addEventListener("click", exportCSV);
}
async function activate() {
  state.supabase = getSupabaseClient();
  state.user = getCurrentUser();
  state.profile = getCurrentProfile();
  if (!state.supabase || !state.user) return;
  setFormAccess();
  try {
    const tasks = [loadIncidentsForReports()];
    if (canManage()) tasks.push(loadConsultants(), loadDesigns());
    await Promise.all(tasks);
  } catch (error) {
    console.error("INCIDEX: no se pudieron cargar los módulos de gestión",error);
    notify("No se pudieron cargar algunos datos. Revisa los permisos y la conexión.");
  }
}
wireEvents();
window.addEventListener("incidex:ready", activate);
window.addEventListener("incidex:data-updated", () => {
  if (state.supabase) loadIncidentsForReports().catch((error) => console.error(error));
});
if (getSupabaseClient() && getCurrentUser()) activate();
