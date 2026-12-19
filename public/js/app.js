/* UI only. No CRUD, database, data persistence, validation or form submission. */
const sidebar = document.querySelector('.sidebar');
const toggleButton = document.querySelector('.menu-toggle');
const overlay = document.querySelector('.mobile-overlay');
const mobile = matchMedia('(max-width: 991px)');
function syncSidebar() {
  const open = mobile.matches ? sidebar.classList.contains('open') : !document.body.classList.contains('sidebar-collapsed');
  toggleButton.setAttribute('aria-expanded', String(open));
  sidebar.inert = !open;
}
function closeMobile() { sidebar.classList.remove('open'); overlay.classList.remove('open'); syncSidebar(); }
toggleButton.addEventListener('click', () => {
  if (mobile.matches) { const open = sidebar.classList.toggle('open'); overlay.classList.toggle('open', open); }
  else document.body.classList.toggle('sidebar-collapsed');
  syncSidebar();
});
overlay.addEventListener('click', closeMobile);
mobile.addEventListener('change', closeMobile);
document.addEventListener('keydown', e => { if(e.key === 'Escape' && mobile.matches) closeMobile(); });
syncSidebar();
// Populate presentation-only modal content from static row attributes.
document.querySelector('#deleteModal')?.addEventListener('show.bs.modal', e => {
  document.querySelector('#delete-name').textContent = e.relatedTarget?.dataset.recordName || '';
  document.querySelector('#confirm-delete').dataset.recordId = e.relatedTarget?.dataset.recordId || '';
});
document.querySelector('#viewModal')?.addEventListener('show.bs.modal', e => {
  document.querySelector('#view-name').textContent = e.relatedTarget?.dataset.recordName || '';
  document.querySelector('#view-details').textContent = e.relatedTarget?.dataset.recordDetails || '';
});
