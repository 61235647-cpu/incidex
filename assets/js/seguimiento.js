import { getSupabaseClient, getCurrentUser, getCurrentProfile } from "./incidencias.js";

const $ = (id) => document.getElementById(id);
let supabase, user, profile, selectedIncident;
let statusCatalog = [];

function canManage() {
  return ["admin", "supervisor"].includes(profile?.roles?.codigo);
}
function showMessage(text, error = false) {
  const el = $("followupMessage");
  el.textContent = text || "";
  el.classList.toggle("message-error", error);
  el.classList.toggle("message-success", Boolean(text) && !error);
}
function formatDate(value) {
  return new Intl.DateTimeFormat("es-PE", { dateStyle: "medium", timeStyle: "short" }).format(new Date(value));
}
function renderTimeline(entries, names) {
  const root = $("followupTimeline");
  root.replaceChildren();
  if (!entries.length) {
    const empty = document.createElement("p");
    empty.className = "muted-note";
    empty.textContent = "Esta incidencia todavía no tiene comentarios ni cambios registrados.";
    root.appendChild(empty);
    return;
  }
  entries.forEach((entry) => {
    const item = document.createElement("article");
    item.className = "followup-entry";
    const meta = document.createElement("div");
    meta.className = "followup-meta";
    const author = names.get(entry.usuario_id) || "Usuario";
    meta.textContent = author + " · " + formatDate(entry.created_at) + " · " + (entry.tipo === "cambio_estado" ? "Cambio de estado" : "Comentario");
    const title = document.createElement("strong");
    title.textContent = entry.tipo === "cambio_estado" ? "Actualización de estado" : "Seguimiento";
    const body = document.createElement("p");
    body.textContent = entry.comentario;
    item.append(meta, title, body);
    root.appendChild(item);
  });
}
async function loadStatuses() {
  const result = await supabase.from("estados_incidencia").select("id,codigo,nombre,orden").order("orden");
  if (result.error) throw result.error;
  statusCatalog = result.data || [];
  const select = $("followupStatus");
  select.replaceChildren(new Option("Mantener estado actual", ""));
  statusCatalog.forEach((status) => select.add(new Option(status.nombre, String(status.id))));
}
async function openFollowup(incidentId) {
  selectedIncident = null;
  const result = await supabase.from("incidencias")
    .select("id,codigo,titulo,estado_id,estados_incidencia(nombre)")
    .eq("id", incidentId).single();
  if (result.error) {
    showMessage(result.error.message, true);
    return;
  }
  selectedIncident = result.data;
  $("followupTitle").textContent = "Seguimiento · " + selectedIncident.codigo;
  $("followupSubtitle").textContent = selectedIncident.titulo + " · Estado actual: " + (selectedIncident.estados_incidencia?.nombre || "Sin estado");
  $("followupPanel").hidden = false;
  $("followupForm").reset();
  showMessage("");
  $("followupStatusField").hidden = !canManage();
  $("followupPanel").scrollIntoView({ behavior: "smooth", block: "start" });
  await loadTimeline();
}
async function loadTimeline() {
  $("followupTimeline").textContent = "Cargando historial…";
  const result = await supabase.from("seguimientos")
    .select("id,usuario_id,comentario,tipo,created_at")
    .eq("incidencia_id", selectedIncident.id)
    .order("created_at", { ascending: false });
  if (result.error) throw result.error;
  const entries = result.data || [];
  const userIds = [...new Set(entries.map((entry) => entry.usuario_id))];
  let names = new Map();
  if (userIds.length) {
    const profiles = await supabase.from("perfiles").select("id,nombres,apellidos").in("id", userIds);
    if (!profiles.error) names = new Map((profiles.data || []).map((p) => [p.id, [p.nombres,p.apellidos].filter(Boolean).join(" ")]));
  }
  renderTimeline(entries, names);
}
async function saveFollowup(event) {
  event.preventDefault();
  if (!selectedIncident || !user) return;
  const button = $("saveFollowupButton");
  button.disabled = true;
  showMessage("Guardando seguimiento…");
  try {
    const comment = $("followupComment").value.trim();
    const chosenStatus = canManage() ? $("followupStatus").value : "";
    if (!comment && !chosenStatus) throw new Error("Escribe un comentario o selecciona un nuevo estado.");
    if (chosenStatus && Number(chosenStatus) !== selectedIncident.estado_id) {
      const nextStatus = statusCatalog.find((item) => item.id === Number(chosenStatus));
      const update = await supabase.from("incidencias").update({ estado_id: Number(chosenStatus), updated_at: new Date().toISOString() }).eq("id", selectedIncident.id);
      if (update.error) throw update.error;
      const audit = await supabase.from("seguimientos").insert({
        incidencia_id: selectedIncident.id, usuario_id: user.id,
        estado_anterior_id: selectedIncident.estado_id, estado_nuevo_id: Number(chosenStatus),
        comentario: "Estado cambiado a: " + nextStatus.nombre + (comment ? ". " + comment : ""),
        tipo: "cambio_estado"
      });
      if (audit.error) throw new Error("El estado se actualizó, pero no se pudo guardar su historial: " + audit.error.message);
      selectedIncident.estado_id = Number(chosenStatus);
      selectedIncident.estados_incidencia = { nombre: nextStatus.nombre };
    } else if (comment) {
      const insert = await supabase.from("seguimientos").insert({
        incidencia_id: selectedIncident.id, usuario_id: user.id, comentario: comment, tipo: "comentario"
      });
      if (insert.error) throw insert.error;
    }
    $("followupForm").reset();
    $("followupSubtitle").textContent = selectedIncident.titulo + " · Estado actual: " + (selectedIncident.estados_incidencia?.nombre || "Sin estado");
    await loadTimeline();
    window.dispatchEvent(new CustomEvent("incidex:data-updated"));
    showMessage("Seguimiento guardado correctamente.");
  } catch (error) {
    showMessage(error.message || "No se pudo guardar el seguimiento.", true);
  } finally {
    button.disabled = false;
  }
}
function init() {
  supabase = getSupabaseClient();
  user = getCurrentUser();
  profile = getCurrentProfile();
  if (!supabase || !user) return;
  loadStatuses().catch((error) => showMessage("No se pudieron cargar los estados: " + error.message, true));
}
$("incidentRows").addEventListener("click", (event) => {
  const button = event.target.closest("[data-followup-id]");
  if (button) openFollowup(button.dataset.followupId).catch((error) => showMessage(error.message, true));
});
$("followupForm").addEventListener("submit", saveFollowup);
$("closeFollowupButton").addEventListener("click", () => { $("followupPanel").hidden = true; selectedIncident = null; });
window.addEventListener("incidex:ready", init);
if (getSupabaseClient() && getCurrentUser()) init();
