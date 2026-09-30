(() => {
  const side = document.querySelector("[data-admin-side]");
  const toggle = document.querySelector("[data-admin-toggle]");
  if (toggle && side) toggle.addEventListener("click", () => side.classList.toggle("open"));

  const name = document.querySelector('meta[name="csrf-token-name"]')?.content;
  const hash = document.querySelector('meta[name="csrf-token"]')?.content;

  document.querySelectorAll("[data-sortable][data-reorder]").forEach((list) => {
    let drag;
    list.querySelectorAll("[data-id]").forEach((row) => {
      row.draggable = true;
      row.addEventListener("dragstart", () => { drag = row; });
      row.addEventListener("dragover", (e) => e.preventDefault());
      row.addEventListener("drop", async (e) => {
        e.preventDefault();
        if (!drag || drag === row) return;
        row.parentNode.insertBefore(drag, row);
        const ids = [...list.querySelectorAll("[data-id]")].map((el) => el.dataset.id);
        const body = new FormData();
        ids.forEach((id) => body.append("ids[]", id));
        if (name) body.append(name, hash);
        await fetch(list.dataset.reorder, { method: "POST", body });
      });
    });
  });
})();
