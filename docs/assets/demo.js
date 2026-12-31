"use strict";

// Public interface demo only. No server authentication and no password storage.
const key = "sijill-public-demo-v1";
const initial = {
  name: "friend_demo",
  records: [
    { id: 2, name: "سارة علي", tel: "0000000001", email: "sara@example.com", date: "سجل توضيحي" },
    { id: 1, name: "ياسر حسن", tel: "0000000000", email: "yasser@example.com", date: "سجل توضيحي" }
  ]
};
let state;
try {
  state = JSON.parse(sessionStorage.getItem(key)) || structuredClone(initial);
} catch {
  state = structuredClone(initial);
}
if (!state || typeof state.name !== "string" || !Array.isArray(state.records)) {
  state = structuredClone(initial);
}

function save() {
  try { sessionStorage.setItem(key, JSON.stringify(state)); } catch { /* Memory-only preview still works. */ }
}
function el(tag, className, value) {
  const node = document.createElement(tag);
  if (className) node.className = className;
  if (value !== undefined) node.textContent = value;
  return node;
}
function go(page) { window.location.assign(page); }
function fieldValue(form, name) { return form.elements.namedItem(name)?.value.trim() || ""; }

document.querySelectorAll(".account-panel strong").forEach(node => { node.textContent = state.name; });
document.querySelectorAll(".summary-chip strong").forEach(node => { node.textContent = state.records.length; });

document.querySelectorAll(".logout-form").forEach(form => {
  form.addEventListener("submit", event => {
    event.preventDefault();
    // Clear only this demo's browser-tab data.
    try { sessionStorage.removeItem(key); } catch { /* Storage may be disabled. */ }
    go("index.html");
  });
});

const authForm = document.querySelector(".auth-card .stack");
if (authForm) {
  authForm.addEventListener("submit", event => {
    event.preventDefault();
    if (!authForm.reportValidity()) return;
    state.name = fieldValue(authForm, "username") || "friend_demo";
    save();
    go("send.html");
  });
}

const entryForm = document.querySelector(".entry-form");
if (entryForm) {
  entryForm.addEventListener("submit", event => {
    event.preventDefault();
    if (!entryForm.reportValidity()) return;
    const tel = fieldValue(entryForm, "tel");
    if (!/^\+?[0-9 ()-]{7,25}$/.test(tel) || tel.replace(/\D/g, "").length < 7) {
      const input = entryForm.elements.namedItem("tel");
      input.setCustomValidity("أدخل رقمًا تجريبيًا صحيح التنسيق، مثل 0000000000.");
      input.reportValidity();
      input.addEventListener("input", () => input.setCustomValidity(""), { once: true });
      return;
    }
    state.records.unshift({
      id: Math.max(0, ...state.records.map(row => Number(row.id) || 0)) + 1,
      name: fieldValue(entryForm, "username"),
      tel,
      email: fieldValue(entryForm, "email"),
      date: new Date().toLocaleString("ar")
    });
    // Match the PHP version's page size in this bounded browser-only demo.
    state.records = state.records.slice(0, 20);
    save();
    go("records.html?saved=1");
  });
}

const archive = document.querySelector(".archive");
if (archive) {
  document.querySelector(".receipt")?.remove();
  archive.querySelector(".record-grid")?.remove();
  archive.querySelector(".pagination")?.remove();
  archive.querySelector(".empty-state")?.remove();
  archive.querySelector(".count").textContent = `${state.records.length} سجل`;
  const grid = el("div", "record-grid");
  for (const row of state.records) {
    const card = el("article", "record-card");
    const top = el("div", "record-card-top");
    top.append(el("span", "record-id", `سجل / ${row.id}`), el("span", "record-symbol", "▤"));
    const dl = el("dl");
    for (const [label, value] of [["الهاتف", row.tel], ["البريد الإلكتروني", row.email]]) {
      const line = el("div");
      const dd = el("dd");
      dd.append(el("bdi", "", value));
      line.append(el("dt", "", label), dd);
      dl.append(line);
    }
    const bottom = el("div", "record-card-bottom");
    const show = el("a", "", "عرض ←");
    show.href = "#record-" + row.id;
    show.setAttribute("aria-label", `عرض السجل رقم ${row.id}`);
    show.addEventListener("click", () => {
      document.querySelectorAll(".preview-selected").forEach(node => node.classList.remove("preview-selected"));
      card.classList.add("preview-selected");
    });
    bottom.append(el("time", "", row.date), show);
    card.id = "record-" + row.id;
    card.append(top, el("h3", "", row.name), dl, bottom);
    grid.append(card);
  }
  archive.append(grid);
  if (new URLSearchParams(window.location.search).has("saved")) {
    const notice = el("div", "demo-notice", "تمت إضافة السجل إلى المعاينة داخل هذا التبويب فقط. لم يُرسل إلى خادم أو قاعدة بيانات.");
    notice.setAttribute("role", "status");
    archive.before(notice);
  }
  archive.append(el("p", "auth-footnote", "هذه بيانات تجريبية داخل التبويب الحالي، حتى 20 سجلًا. الخروج يعيد المعاينة إلى حالتها الأولى."));
}
