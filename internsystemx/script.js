// Simple helper to confirm actions
function confirmAction(msg) {
  return confirm(msg || "Are you sure?");
}

// Clock for dashboards
function startClock() {
  const el = document.getElementById("clock");
  if (!el) return;
  setInterval(() => el.textContent = new Date().toLocaleTimeString(), 1000);
}
