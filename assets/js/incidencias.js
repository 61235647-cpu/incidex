import { createClient } from "https://esm.sh/@supabase/supabase-js@2";

const authGate = document.getElementById("authGate");
const loginForm = document.getElementById("loginForm");
const loginMessage = document.getElementById("loginMessage");
const loginButton = document.getElementById("loginButton");
loginButton.disabled = true;
const incidentFormPanel = document.getElementById("incidentFormPanel");
const incidentForm = document.getElementById("incidentForm");
const incidentFormMessage = document.getElementById("incidentFormMessage");
const incidentRows = document.getElementById("incidentRows");
const incidentEmpty = document.getElementById("incidentEmpty");
const incidentTableWrap = document.getElementById("incidentTableWrap");
const incidentCount = document.getElementById("incidentCount");

let supabase;
let currentUser;
let currentProfile;

export function getSupabaseClient() { return supabase; }
export function getCurrentUser() { return currentUser; }
export function getCurrentProfile() { return currentProfile; }
let currentIncidents = [];
let registeredStatusId;

function showMessage(element, message, isError) {
  element.textContent = message || "";
  element.classList.toggle("message-error", Boolean(isError));
  element.classList.toggle("message-success", Boolean(message) && !isError);
}

function showAuthGate(message, isError) {
  authGate.hidden = false;
  showMessage(loginMessage, message, isError);
}

function addOptions(select, rows, labelField) {
  const placeholder = document.createElement("option");
  placeholder.value = "";
  placeholder.textContent = "Selecciona una opción";
  select.replaceChildren(placeholder);

  rows.forEach((row) => {
    const option = document.createElement("option");
    option.value = row.id;
    option.textContent = labelField(row);
    select.appendChild(option);
  });
}

function updateProfile(profile, user) {
  const fullName = [profile.nombres, profile.apellidos].filter(Boolean).join(" ") || user.email;
  const roleName = profile.roles && profile.roles.nombre ? profile.roles.nombre : "Usuario";
  const initials = fullName.split(/\s+/).slice(0, 2).map((part) => part[0]).join("").toUpperCase();

  const profileName = document.getElementById("profileName");
  const profileRole = document.getElementById("profileRole");
  const profileAvatar = document.getElementById("profileAvatar");
  const topAvatar = document.getElementById("topAvatar");

  if (profileName) profileName.textContent = fullName;
  if (profileRole) profileRole.textContent = roleName;
  if (profileAvatar) profileAvatar.textContent = initials;
  if (topAvatar) topAvatar.textContent = initials;
}

async function loadCatalogs() {
  const isManager = ["admin", "supervisor"].includes(currentProfile?.roles?.codigo);
  const consultantQuery = isManager
    ? supabase.from("consultores").select("id,nombres,apellidos").eq("estado", "activo").order("nombres")
    : Promise.resolve({ data: [], error: null });
  const results = await Promise.all([
    supabase.from("categorias").select("id,nombre").eq("activa", true).order("nombre"),
    supabase.from("prioridades").select("id,nombre,nivel").order("nivel"),
    supabase.from("estados_incidencia").select("id,codigo,nombre").eq("codigo", "registrada").single(),
    consultantQuery
  ]);

  for (const result of results) {
    if (result.error) throw result.error;
  }

  addOptions(document.getElementById("incidentCategory"), results[0].data || [], (row) => row.nombre);
  addOptions(document.getElementById("incidentPriority"), results[1].data || [], (row) => row.nombre);
  registeredStatusId = results[2].data.id;

  const consultantSelect = document.getElementById("incidentConsultant");
  consultantSelect.closest("label").hidden = !isManager;
  const noConsultant = document.createElement("option");
  noConsultant.value = "";
  noConsultant.textContent = "Sin asignar";
  consultantSelect.replaceChildren(noConsultant);
  (results[3].data || []).forEach((consultant) => {
    const option = document.createElement("option");
    option.value = consultant.id;
    option.textContent = consultant.nombres + " " + consultant.apellidos;
    consultantSelect.appendChild(option);
  });
}

function makeCell(value) {
  const cell = document.createElement("td");
  cell.textContent = value || "—";
  return cell;
}

function renderIncidents() {
  const search = (document.getElementById("filterConsultor").value || "").trim().toLocaleLowerCase("es");
  const status = document.getElementById("filterEstado").value;
  const fromDate = document.getElementById("filterDesde").value;
  const toDate = document.getElementById("filterHasta").value;

  const filtered = currentIncidents.filter((incident) => {
    const consultant = incident.consultores
      ? (incident.consultores.nombres + " " + incident.consultores.apellidos).toLocaleLowerCase("es")
      : "";
    const createdDate = incident.created_at ? incident.created_at.slice(0, 10) : "";
    const matchesSearch = !search || consultant.includes(search) || incident.titulo.toLocaleLowerCase("es").includes(search);
    const matchesStatus = !status || (incident.estados_incidencia && incident.estados_incidencia.nombre === status);
    const matchesFrom = !fromDate || createdDate >= fromDate;
    const matchesTo = !toDate || createdDate <= toDate;
    return matchesSearch && matchesStatus && matchesFrom && matchesTo;
  });

  incidentRows.replaceChildren();
  filtered.forEach((incident) => {
    const row = document.createElement("tr");
    const consultant = incident.consultores
      ? incident.consultores.nombres + " " + incident.consultores.apellidos
      : "Sin asignar";
    const date = incident.created_at
      ? new Intl.DateTimeFormat("es-PE", { dateStyle: "medium" }).format(new Date(incident.created_at))
      : "—";

    row.append(
      makeCell(incident.codigo),
      makeCell(incident.titulo),
      makeCell(consultant),
      makeCell(incident.categorias && incident.categorias.nombre),
      makeCell(incident.prioridades && incident.prioridades.nombre),
      makeCell(incident.estados_incidencia && incident.estados_incidencia.nombre),
      makeCell(date)
    );
    const actionCell = document.createElement("td");
    const followupButton = document.createElement("button");
    followupButton.type = "button";
    followupButton.className = "table-action";
    followupButton.textContent = "Ver historial";
    followupButton.dataset.followupId = incident.id;
    actionCell.appendChild(followupButton);
    row.appendChild(actionCell);
    incidentRows.appendChild(row);
  });

  incidentEmpty.hidden = filtered.length > 0;
  incidentTableWrap.hidden = filtered.length === 0;
  incidentCount.textContent = String(currentIncidents.length);
}

async function loadIncidents() {
  const result = await supabase
    .from("incidencias")
    .select("id,codigo,titulo,created_at,consultores(nombres,apellidos),categorias(nombre),prioridades(nombre),estados_incidencia(nombre)")
    .order("created_at", { ascending: false });

  if (result.error) throw result.error;
  currentIncidents = result.data || [];
  renderIncidents();
  window.dispatchEvent(new CustomEvent("incidex:data-updated"));
}

async function activateApplication(user) {
  currentUser = user;
  const profileResult = await supabase
    .from("perfiles")
    .select("nombres,apellidos,consultor_id,roles(codigo,nombre)")
    .eq("id", user.id)
    .single();

  if (profileResult.error) {
    throw new Error("La cuenta inició sesión, pero no se pudo leer su perfil de INCIDEX. Verifica que tenga un registro activo en la tabla perfiles.");
  }

  currentProfile = profileResult.data;
  updateProfile(profileResult.data, user);
  authGate.hidden = true;
  await loadCatalogs();
  await loadIncidents();
  window.dispatchEvent(new CustomEvent("incidex:ready", { detail: { user, profile: currentProfile } }));
}

function openIncidentForm() {
  if (!currentUser || !currentProfile) return;
  const isManager = ["admin", "supervisor"].includes(currentProfile.roles?.codigo);
  document.getElementById("incidentConsultant").closest("label").hidden = !isManager;
  incidentFormPanel.hidden = false;
  showMessage(incidentFormMessage, "", false);
  document.getElementById("incidentTitle").focus();
  incidentFormPanel.scrollIntoView({ behavior: "smooth", block: "start" });
}

document.getElementById("newIncidentButton").addEventListener("click", openIncidentForm);
document.getElementById("emptyNewIncident").addEventListener("click", openIncidentForm);
document.getElementById("cancelIncidentButton").addEventListener("click", () => {
  incidentFormPanel.hidden = true;
  incidentForm.reset();
  showMessage(incidentFormMessage, "", false);
});

["filterConsultor", "filterEstado", "filterDesde", "filterHasta"].forEach((id) => {
  document.getElementById(id).addEventListener("input", renderIncidents);
  document.getElementById(id).addEventListener("change", renderIncidents);
});

document.getElementById("clearFilters").addEventListener("click", () => {
  ["filterConsultor", "filterEstado", "filterDesde", "filterHasta"].forEach((id) => {
    document.getElementById(id).value = "";
  });
  renderIncidents();
});

incidentForm.addEventListener("submit", async (event) => {
  event.preventDefault();
  if (!currentUser || !registeredStatusId) return;

  const submitButton = document.getElementById("saveIncidentButton");
  submitButton.disabled = true;
  submitButton.textContent = "Guardando…";
  showMessage(incidentFormMessage, "Guardando incidencia…", false);

  const datePart = new Date().toISOString().slice(0, 10).replaceAll("-", "");
  const randomPart = crypto.randomUUID().slice(0, 8).toUpperCase();
  const payload = {
    codigo: "INC-" + datePart + "-" + randomPart,
    titulo: document.getElementById("incidentTitle").value.trim(),
    descripcion: document.getElementById("incidentDescription").value.trim(),
    categoria_id: document.getElementById("incidentCategory").value,
    prioridad_id: Number(document.getElementById("incidentPriority").value),
    estado_id: registeredStatusId,
    consultor_id: ["admin", "supervisor"].includes(currentProfile?.roles?.codigo)
      ? (document.getElementById("incidentConsultant").value || null)
      : (currentProfile?.consultor_id || null),
    reportado_por: currentUser.id
  };

  try {
    const result = await supabase.from("incidencias").insert(payload).select("id").single();
    if (result.error) throw result.error;

    incidentForm.reset();
    incidentFormPanel.hidden = true;
    showMessage(incidentFormMessage, "", false);
    await loadIncidents();
    const toast = document.getElementById("toast");
    toast.textContent = "Incidencia registrada correctamente.";
    toast.classList.add("show");
    window.setTimeout(() => toast.classList.remove("show"), 3000);
  } catch (error) {
    showMessage(incidentFormMessage, error.message || "No se pudo guardar la incidencia.", true);
  } finally {
    submitButton.disabled = false;
    submitButton.textContent = "Guardar incidencia";
  }
});

document.getElementById("logoutButton").addEventListener("click", async () => {
  await supabase.auth.signOut();
  window.location.reload();
});

async function start() {
  showAuthGate("Conectando con Supabase…", false);

  try {
    const configResponse = await fetch("/api/config", { cache: "no-store" });
    const config = await configResponse.json();
    if (!configResponse.ok) throw new Error(config.error || "No se pudo cargar la configuración de Supabase.");

    supabase = createClient(config.url, config.anonKey, {
      auth: { persistSession: true, autoRefreshToken: true, detectSessionInUrl: true }
    });
    loginButton.disabled = false;

    const sessionResult = await supabase.auth.getSession();
    if (sessionResult.error) throw sessionResult.error;

    if (sessionResult.data.session) {
      await activateApplication(sessionResult.data.session.user);
    } else {
      showAuthGate("Ingresa con tu correo y contraseña institucionales.", false);
    }
  } catch (error) {
    showAuthGate("No se pudo conectar con Supabase: " + (error.message || "Error de configuración.") + " Puedes revisar el correo y la contraseña cuando se restablezca la conexión.", true);
    loginForm.hidden = false;
    loginButton.disabled = true;
  }
}

loginForm.addEventListener("submit", async (event) => {
  event.preventDefault();
  const submitButton = document.getElementById("loginButton");
  if (!supabase) {
    showMessage(loginMessage, "La conexión con Supabase todavía no está disponible. Inténtalo nuevamente en unos momentos.", true);
    return;
  }
  submitButton.disabled = true;
  showMessage(loginMessage, "Validando acceso…", false);

  try {
    const email = document.getElementById("loginEmail").value.trim();
    const password = document.getElementById("loginPassword").value;
    const result = await supabase.auth.signInWithPassword({ email, password });
    if (result.error) throw result.error;
    await activateApplication(result.data.user);
  } catch (error) {
    showMessage(loginMessage, error.message || "No se pudo iniciar sesión.", true);
  } finally {
    submitButton.disabled = false;
  }
});

start();
