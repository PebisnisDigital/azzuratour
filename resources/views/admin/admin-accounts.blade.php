<style>
.admin-create .grid{grid-template-columns:minmax(0,1fr) minmax(0,1.35fr) minmax(0,1fr) auto;gap:12px;align-items:end}
.admin-create .grid>.full{grid-column:auto}
.admin-create .grid button,.admin-edit-save{background:var(--brown);color:white;min-height:44px}
.admin-list{margin-top:16px;padding:0!important;min-width:0}
.admin-list-title{display:flex;align-items:center;justify-content:space-between;padding:18px 20px;gap:12px}
.admin-list-title h2{margin:0}
.admin-list-head,.admin-account-row{display:grid;grid-template-columns:minmax(0,1.7fr) minmax(0,1fr) minmax(0,.9fr) 104px;align-items:center;gap:16px;padding:12px 20px}
.admin-list-head{background:var(--cream);border-block:1px solid var(--beige);font-size:12px;font-weight:700;color:var(--brown)}
.admin-account-row{min-height:74px;border-bottom:1px solid #eee6d9;background:#fffdf8}
.admin-account-row:hover{background:#fffaf1}
.admin-account-identity{display:flex;align-items:center;gap:11px;min-width:0}
.admin-account-avatar{width:36px;height:36px;border-radius:50%;background:var(--cream);color:var(--brown);display:grid;place-items:center;flex:none;font-weight:750}
.admin-account-name{min-width:0;overflow-wrap:anywhere}
.admin-account-name strong{display:block;font-size:14px;line-height:1.35}
.admin-account-name small{display:block;font-size:12px;color:var(--brown);line-height:1.4;margin-top:3px;overflow-wrap:anywhere}
.admin-role-text{font-size:13px;font-weight:550;overflow-wrap:anywhere}
.admin-status .pill{white-space:normal;font-size:11px;line-height:1.4}
.admin-account-menu{position:relative;justify-self:end;min-width:0}
.admin-account-menu summary{list-style:none;display:flex;align-items:center;justify-content:center;gap:6px;min-height:44px;padding:8px 11px;border:1px solid var(--beige);background:#fff;color:var(--brown);border-radius:7px;font-weight:650;font-size:12px;cursor:pointer}
.admin-account-menu summary::-webkit-details-marker{display:none}
.admin-account-menu summary:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
.admin-account-menu[open] summary{background:var(--cream)}
.admin-menu-items{position:absolute;right:0;top:calc(100% + 5px);z-index:20;width:208px;max-width:calc(100vw - 48px);background:#fff;border:1px solid var(--beige);border-radius:9px;padding:5px;box-shadow:0 8px 24px #2e2a2420}
.admin-menu-items form{margin:0}
.admin-menu-items button{display:block;width:100%;text-align:left;background:transparent;color:var(--ink);min-height:44px;padding:9px 10px;font-size:13px;font-weight:550}
.admin-menu-items button:hover{background:var(--cream)}
.admin-menu-items .admin-delete{color:#a1362b;border-top:1px solid #eee6d9;border-radius:0}
.admin-edit-dialog{width:min(420px,calc(100% - 24px));max-height:90dvh;border:1px solid var(--beige);border-radius:12px;padding:20px;background:#fffdf8;color:var(--ink);overflow:auto}
.admin-edit-dialog::backdrop{background:#21181088}
.admin-edit-dialog:not([open]){display:none}
.admin-edit-dialog h2{margin:0 0 5px}
.admin-edit-dialog .field{margin-top:14px}
.admin-edit-footer{display:flex;justify-content:flex-end;gap:8px;margin-top:20px}
.admin-edit-footer button{min-height:44px}
.admin-recovery{padding:12px 20px;font-size:12px;color:var(--brown)}
.admin-recovery summary{cursor:pointer;font-weight:650}
.admin-recovery p{margin:8px 0 0}
@media(max-width:1000px){.admin-create .grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:650px){.admin-create .grid{grid-template-columns:1fr}.admin-create .grid button{width:100%}.admin-list-title{padding:14px}.admin-list-head{display:none}.admin-account-row{grid-template-columns:minmax(0,1fr) minmax(0,1fr) auto;gap:8px 10px;padding:12px 14px}.admin-account-identity{grid-column:1/3;grid-row:1}.admin-account-menu{grid-column:3;grid-row:1}.admin-role-text{grid-column:1/3;grid-row:2;padding-left:47px}.admin-status{grid-column:3;grid-row:2;justify-self:end}.admin-account-menu summary{padding:8px}.admin-account-avatar{width:36px}.admin-recovery{padding:12px 14px}}
@media(max-width:350px){.admin-role-text{padding-left:0}.admin-account-avatar{display:none}.admin-account-identity{gap:0}}
</style>
<section class="box admin-create"><h2>Tambah Admin</h2>
<form class="grid" method="POST" action="/admin/admins">@csrf
<div class="field"><label for="admin-name">Nama</label><input id="admin-name" name="name" required maxlength="100" value="{{ old('name') }}"></div>
<div class="field"><label for="admin-email">Email</label><input id="admin-email" name="email" type="email" required maxlength="150" value="{{ old('email') }}"></div>
<div class="field"><label for="admin-role">Role</label><select id="admin-role" name="role">@foreach(AzzuraAdminRoles::ROLES as $k=>$label)<option value="{{ $k }}" @selected(old('role','editor')===$k)>{{ $label }}</option>@endforeach</select></div><div class="full"><button>Tambah Admin</button></div>
</form>
@if(session('admin_invite'))<div class="admin-note"><strong>Undangan pribadi baru</strong><p>Salin dan kirim hanya kepada pemilik email. Jangan bagikan di grup.</p><input id="admin-invite" readonly value="{{ session('admin_invite') }}" onclick="this.select()"><button type="button" style="margin-top:8px" onclick="var i=document.getElementById('admin-invite');i.select();if(navigator.clipboard)navigator.clipboard.writeText(i.value).then(()=>this.textContent='Tersalin');">Salin Undangan</button></div>@endif
</section>
<section class="box admin-list">
<div class="admin-list-title"><h2>Daftar Admin</h2><span class="pill">{{ $adminRows->count() }} akun</span></div>
<div class="admin-list-head" aria-hidden="true"><span>Nama / Email</span><span>Role</span><span>Status</span><span style="text-align:right">Tindakan</span></div>
@php $activeSuperCount=$adminRows->filter(fn($row)=>$row->role==='superadmin' && $row->enabled)->count(); @endphp
@forelse($adminRows as $a)
@php $isSelf=(int)session('azzura_admin_id')===(int)$a->id; $canDelete=!$isSelf && !($a->role==='superadmin' && $a->enabled && $activeSuperCount<=1); @endphp
<div class="admin-account-row">
<div class="admin-account-identity"><span class="admin-account-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($a->name,0,1)) }}</span><div class="admin-account-name"><strong>{{ $a->name }} @if($isSelf)<span class="pill">Anda</span>@endif</strong><small>{{ $a->email??'Email belum ditetapkan' }}</small></div></div>
<div class="admin-role-text">{{ AzzuraAdminRoles::ROLES[$a->role]??$a->role }}</div>
<div class="admin-status"><span class="pill {{ $a->enabled?'ok':'' }}">{{ $a->enabled?'Aktif':($a->activated?'Nonaktif':'Belum aktivasi') }}</span></div>
<details class="admin-account-menu"><summary aria-label="Tindakan untuk {{ $a->name }}">Kelola <span aria-hidden="true">⋯</span></summary>
<div class="admin-menu-items">
<button type="button" class="admin-edit-open" onclick="this.closest('details').open=false;this.closest('.admin-account-row').querySelector('dialog').showModal()">Edit hak akses</button>
@if(!$a->activated)
<form method="POST" action="/admin/admins/{{ $a->id }}/invite" onsubmit="return confirm('Buat undangan baru dan batalkan undangan sebelumnya?')">@csrf<button type="submit">Buat Undangan Baru</button></form>
<form method="POST" action="/admin/admins/{{ $a->id }}/cancel" onsubmit="return confirm('Batalkan undangan ini?')">@csrf<button type="submit">Batalkan Undangan</button></form>
@endif
@if($canDelete)
<form method="POST" action="/admin/admins/{{ $a->id }}/delete" onsubmit="return confirm('Hapus admin permanen? Akun, password, dan undangan lama tidak dapat dipulihkan. Email dapat didaftarkan ulang. Data operasional dan riwayat audit tetap tersimpan.')">@csrf<button type="submit" class="admin-delete">Hapus Admin Permanen</button></form>
@endif
</div></details>
<dialog class="admin-edit-dialog" aria-labelledby="edit-title-{{ $a->id }}">
<h2 id="edit-title-{{ $a->id }}">Edit hak akses</h2><strong>{{ $a->name }}</strong>
<form method="POST" action="/admin/admins/{{ $a->id }}">@csrf
<div class="field"><label for="role-{{ $a->id }}">Role</label><select id="role-{{ $a->id }}" name="role">@foreach(AzzuraAdminRoles::ROLES as $k=>$label)<option value="{{ $k }}" @selected($a->role===$k)>{{ $label }}</option>@endforeach</select></div>
<div class="field"><label for="status-{{ $a->id }}">Status</label><select id="status-{{ $a->id }}" name="enabled"><option value="0" @selected(!$a->enabled)>{{ $a->activated?'Nonaktif':'Belum aktivasi' }}</option><option value="1" @selected($a->enabled) @disabled(!$a->activated)>Aktif</option></select></div>
<div class="admin-edit-footer"><button type="button" class="secondary admin-edit-close" onclick="this.closest('dialog').close()">Batal</button><button type="submit" class="admin-edit-save">Simpan Hak Akses</button></div>
</form></dialog>
</div>
@empty
<p class="muted" style="padding:12px 20px">Belum ada akun admin tambahan.</p>
@endforelse
<details class="admin-recovery"><summary>Akun pemulihan server</summary><p>Akun cadangan Superadmin dikelola melalui konfigurasi hosting. Akun sendiri dan Superadmin aktif terakhir dilindungi.</p></details>
</section>
<script>
document.querySelectorAll('.admin-account-menu').forEach(menu=>{
 menu.addEventListener('toggle',()=>{if(menu.open)document.querySelectorAll('.admin-account-menu[open]').forEach(other=>{if(other!==menu)other.open=false})});
});
document.addEventListener('click',event=>{document.querySelectorAll('.admin-account-menu[open]').forEach(menu=>{if(!menu.contains(event.target))menu.open=false})});
document.addEventListener('keydown',event=>{if(event.key==='Escape')document.querySelectorAll('.admin-account-menu[open]').forEach(menu=>{menu.open=false;menu.querySelector('summary').focus()})});
document.querySelectorAll('.admin-edit-dialog').forEach(dialog=>dialog.addEventListener('close',()=>dialog.closest('.admin-account-row').querySelector('summary').focus()));
</script>
<section class="box" style="margin-top:16px"><h2>Hak Akses Role</h2><div class="table-wrap"><table><thead><tr><th>Role</th><th>Akses</th></tr></thead><tbody><tr><td>Superadmin</td><td>Seluruh fitur, termasuk pengelolaan admin.</td></tr><tr><td>Admin</td><td>Seluruh operasional, tanpa pengelolaan admin.</td></tr><tr><td>Editor Artikel</td><td>Tulis, edit, terbitkan, hapus artikel.</td></tr><tr><td>Marketing</td><td>Lihat Live Analytics; tidak mengubah tracking.</td></tr><tr><td>Keuangan</td><td>Data jamaah, checkout, pembayaran dan pencairan.</td></tr><tr><td>Pengelola Affiliate</td><td>Data Duta, magic link dan program affiliate.</td></tr></tbody></table></div></section>
<section class="box" style="margin-top:16px"><h2>Riwayat Perubahan Akses</h2><div class="table-wrap"><table><thead><tr><th>Waktu</th><th>Oleh</th><th>Akun</th><th>Perubahan</th></tr></thead><tbody>@forelse($adminAudit as $entry)<tr><td>{{ $entry->created_at }}</td><td>{{ $entry->actor??($entry->actor_id?'Admin #'.$entry->actor_id.' (dihapus)':'Admin cadangan') }}</td><td>{{ $entry->target??('Admin #'.$entry->target_id.' (dihapus)') }}</td><td>{{ $entry->action }} · {{ $entry->detail }}</td></tr>@empty<tr><td colspan="4">Belum ada perubahan.</td></tr>@endforelse</tbody></table></div></section>