<script>
const examDepartments = {{ \Illuminate\Support\Js::from($departemens->map(fn($d) => ['id'=>$d->id,'name'=>$d->nama_departemen,'jobs'=>$d->jabatans->map(fn($j)=>['id'=>$j->id,'name'=>$j->nama_jabatan,'crew'=>$j->isCrew(),'type'=>$j->tipe_jabatan,'level'=>(int)$j->level_jabatan,'order'=>(int)$j->urutan_struktural,'base'=>$j->namaDasar()])->values()])->values()) }};
function setupExamFields(root, init = {}) {
    if (!root) return;
    const dep = root.querySelector('[data-dep]'), origin = root.querySelector('[data-origin]'), kind = root.querySelector('[data-kind]'), target = root.querySelector('[data-target]');
    const norm = v => String(v ?? '').trim().replace(/\s+/g, ' ').toLowerCase();
    const operational = j => !j.crew && j.type === 'operasional' && j.level >= 1 && j.level <= 5;
    function fill(el, arr, old) {
        el.replaceChildren(new Option('Pilih', ''));
        arr.forEach(x => el.add(new Option(x.name, String(x.id))));
        el.value = String(old ?? '');
        if (el.selectedIndex < 0) el.value = '';
    }
    const jobs = () => examDepartments.find(d => String(d.id) === dep.value)?.jobs || [];
    function allowed(a, b, type) {
        if (!a || !b || String(a.id) === String(b.id)) return false;
        const same = norm(a.base) === norm(b.base);
        if (type === 'pemindahan_jabatan') {
            return operational(b) && (a.crew ? b.level === 1 : operational(a) && !same && (b.level === a.level || b.level === 1));
        }
        if (type === 'peningkatan_skill') return operational(a) && operational(b) && same && b.level === a.level + 1;
        if (type === 'kenaikan_jabatan') return !a.crew && b.type === 'struktural' && b.order >= 1 && b.order <= 6 && ((a.type === 'operasional' && b.order === 1) || (a.type === 'struktural' && a.order >= 1 && a.order < 6 && b.order === a.order + 1));
        return false;
    }
    function targets(old = target.value) {
        const a = jobs().find(j => String(j.id) === origin.value);
        const list = jobs().filter(b => allowed(a, b, kind.value));
        fill(target, list, old);
        target.disabled = kind.value === 'tanpa_assessment';
        target.required = !target.disabled;
        if (!target.value && list.length === 1) target.value = String(list[0].id);
    }
    function origins(old = origin.value, t = target.value) { fill(origin, jobs(), old); targets(t); }
    fill(dep, examDepartments, init.departemen_id);
    if (init.jenis_assessment && [...kind.options].some(o => o.value === init.jenis_assessment)) kind.value = init.jenis_assessment;
    origins(init.jabatan_id, init.jabatan_tujuan_id);
    dep.addEventListener('change', () => origins('', ''));
    origin.addEventListener('change', () => targets(''));
    kind.addEventListener('change', () => targets(''));
    return {
        read: () => ({departemen_id: dep.value, jabatan_id: origin.value, jenis_assessment: kind.value, jabatan_tujuan_id: target.disabled ? null : target.value}),
        apply: d => { dep.value = String(d.departemen_id ?? ''); kind.value = d.jenis_assessment; origins(d.jabatan_id, d.jabatan_tujuan_id); }
    };
}
</script>
