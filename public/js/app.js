// Sample data for MI (Kelas 1–6)
const names = ["Fajar","Ahmad","Citra","Dewi","Eka","Fajar","Gita","Hendra","Ika","Joko"];
const classes = ["Kelas 1","Kelas 2","Kelas 3","Kelas 4","Kelas 5","Kelas 6"];

const students = [];
for(let i = 0; i < 30; i++){
  students.push({
    id: i+1,
    name: `${names[i % names.length]} ${i+1}`,
    nis: `2025${100 + i}`,
    class: classes[i % classes.length],   // kelas otomatis Kelas 1–6
    status: (i % 6 === 0) ? 'Alfa' 
         : (i % 5 === 0) ? 'Sakit' 
         : (i % 4 === 0) ? 'Izin' 
         : 'Hadir'
  });
}

// Default kelas yang aktif saat halaman dibuka
let currentClass = "Kelas 1";

const tbody = document.getElementById('tbody-students');
const classListEl = document.getElementById('class-list');
const pageTitle = document.getElementById('page-title');
const searchInput = document.getElementById('search');

function init(){
  // render class pills
  classes.forEach(c=>{
    const btn = document.createElement('div');
    btn.className = 'class-pill' + (c===currentClass ? ' active' : '');
    btn.textContent = c;
    btn.dataset.class = c;
    btn.addEventListener('click', ()=> {
      document.querySelectorAll('.class-pill').forEach(x=>x.classList.remove('active'));
      btn.classList.add('active');
      currentClass = c;
      pageTitle.textContent = `Ambil Absensi — ${currentClass}`;
      render();
    });
    classListEl.appendChild(btn);
  });

  document.getElementById('mark-all').addEventListener('click', ()=> {
    students.filter(s=>s.class===currentClass).forEach(s=> s.status = 'Hadir');
    render();
  });

  searchInput.addEventListener('input', render);

  render();
}

function render(){
  tbody.innerHTML = '';
  const q = searchInput.value.trim().toLowerCase();
  const filtered = students.filter(s => s.class === currentClass && (s.name.toLowerCase().includes(q) || s.nis.includes(q)));
  filtered.forEach((s, idx)=>{
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${idx+1}</td>
      <td>${s.name}</td>
      <td class="muted">${s.nis}</td>
      <td class="muted">${s.class}</td>
      <td>
        <select class="status-select" data-id="${s.id}">
          <option value="Hadir">Hadir</option>
          <option value="Izin">Izin</option>
          <option value="Sakit">Sakit</option>
          <option value="Alfa">Alfa</option>
        </select>
      </td>
    `;
    tbody.appendChild(tr);
    const sel = tr.querySelector('select');
    sel.value = s.status;
    sel.addEventListener('change', (e)=>{
      const id = Number(e.target.dataset.id);
      const st = e.target.value;
      const obj = students.find(x=>x.id===id);
      if(obj) obj.status = st;
    });
  });
}

// initialize
init();
