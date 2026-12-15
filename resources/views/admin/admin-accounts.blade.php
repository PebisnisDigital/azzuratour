<style>
.admin-create .grid{grid-template-columns:minmax(0,1fr) minmax(0,1.3fr) minmax(0,1fr) auto;gap:12px;align-items:end}
.admin-create .grid>.full,.admin-account-row>.grid>.full{grid-column:auto}
.admin-create button,.admin-account-row button{min-height:44px;line-height:1.35;font-weight:700;padding:10px 14px}
.admin-create .grid button,.admin-account-row>.grid button{background:var(--brown);color:#fff;width:100%}
.admin-list-title{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px}
.admin-list-title h2{margin:0}
.admin-account-row{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,2fr);gap:12px 18px;align-items:center;border:1px solid var(--beige);border-radius:10px;background:#fff;padding:14px;margin-bottom:10px}
.admin-account-row .admin-account-identity{margin:0;align-items:flex-start;flex-wrap:wrap;min-width:0;gap:6px}
.admin-account-identity>div{min-width:0;overflow-wrap:anywhere}
.admin-account-identity .pill{white-space:normal}
.admin-account-row>.grid{grid-template-columns:repeat(2,minmax(0,1fr)) minmax(0,1.1fr);gap:10px;align-items:end;min-width:0}
.admin-account-row .field{min-width:0}
.admin-account-row .field label,.admin-create .field label{font-size:12px}
.admin-account-tools{grid-column:2;display:flex;justify-content:flex-end;align-items:stretch;gap:8px;flex-wrap:wrap}
.admin-account-tools:empty,.admin-account-tools:not(:has(form)){display:none}
.admin-account-tools>form,.admin-account-tools>.actions,.admin-account-tools>.actions>form{margin:0!important}
.admin-account-tools .actions{gap:8px}
.admin-account-tools button{width:100%;border:1px solid var(--beige);background:var(--cream);color:var(--brown)}
.admin-account-tools .admin-cancel{background:#fff}
.admin-account-tools .admin-delete{background:#fff8f7;border-color:#edcbc6;color:#a1362b}
.admin-recovery{border-top:1px solid var(--beige);padding-top:12px;margin-top:15px;font-size:12px;color:var(--brown)}
.admin-recovery summary{font-weight:650;cursor:pointer}
.admin-recovery p{margin:8px 0 0}
@media(min-width:1251px){.admin-account-row:not(:has(.admin-invite-tools)):has(.admin-delete){grid-template-columns:minmax(0,1fr) minmax(0,2.3fr) auto;align-items:end}.admin-account-row:not(:has(.admin-invite-tools)) .admin-account-tools{grid-column:3}.admin-account-row:not(:has(.admin-invite-tools)) .admin-account-identity{align-self:center}}
@media(max-width:1250px){.admin-account-row{grid-template-columns:minmax(0,1fr);gap:12px}.admin-account-tools{grid-column:1}}
@media(max-width:1000px){.admin-create .grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:600px){.admin-create .grid{grid-template-columns:1fr;gap:10px}.admin-list{padding:13px}.admin-account-row{padding:12px;gap:10px}.admin-account-row>.grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}.admin-account-row>.grid>.full{grid-column:1/-1}.admin-account-tools,.admin-account-tools .actions{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));width:100%}.admin-account-tools>.actions{grid-column:1/-1}.admin-account-tools>form{grid-column:1/-1}.admin-account-tools button{white-space:normal}}
@media(max-width:350px){.admin-account-row>.grid,.admin-account-tools,.admin-account-tools .actions{grid-template-columns:1fr}}
</style>
<section class="box admin-create"><h2>Tambah Admin</h2>
<form class="grid" method="POST" action="/admin/admins">@csrf
<div class="field"><label for="admin-name">Nama</label><input id="admin-name" name="name" required maxlength="100" value="{{ old('name') }}"></div>
<div class="field"><label for="admin-email">Email</label><input id="admin-email" name="email" type="email" required maxlength="150" value="{{ old('email') }}"></div>
<div class="field"><label for="admin-role">Role</label><select id="admin-role" name="role">@foreach(AzzuraAdminRoles::ROLES as $k=>$label)<option value="{{ $k }}" @selected(old('role','editor')===$k)>{{ $label }}</option>@endforeach</select></div><div class="full"><button>Tambah Admin</button></div>
</form>
@if(session('admin_invite'))<div class="admin-note"><strong>Undangan pribadi baru</strong><p>Salin dan kirim hanya kepada pemilik email. Jangan bagikan di grup.</p><input id="admin-invite" readonly value="{{ session('admin_invite') }}" onclick="this.select()"><button type="button" style="margin-top:8px" onclick="var i=document.getElementById('admin-invite');i.select();if(navigator.clipboard)navigator.clipboard.writeText(i.value).then(()=>this.textContent='Tersalin');">Salin Undangan</button></div>@endif
</section>
<section class="box admin-list" style="margin-top:16px"><div class="admin-list-title"><h2>Daftar Admin</h2><span class="pill">{{ $adminRows->count() }} akun</span></div>
@foreach($adminRows as $a)<div class="admin-account-row"><div class="top admin-account-identity"><div><strong>{{ $a->name }}</strong> @if((int)session('azzura_admin_id')===(int)$a->id)<small class="muted">· Anda</small>@endif<br><span class="muted">{{ $a->email??'Email belum ditetapkan' }}</span></div><span class="pill {{ $a->enabled?'ok':'' }}">{{ $a->enabled?'Aktif':($a->activated?'Nonaktif':'Belum aktivasi') }}</span></div>
<form method="POST" action="/admin/admins/{{ $a->id }}" class="grid">@csrf
<div class="field"><label for="role-{{ $a->id }}">Role</label><select id="role-{{ $a->id }}" name="role">@foreach(AzzuraAdminRoles::ROLES as $k=>$label)<option value="{{ $k }}" @selected($a->role===$k)>{{ $label }}</option>@endforeach</select></div>
<div class="field"><label for="status-{{ $a->id }}">Status</label><select id="status-{{ $a->id }}" name="enabled"><option value="0" @selected(!$a->enabled)>Nonaktif / belum aktivasi</option><option value="1" @selected($a->enabled) @disabled(!$a->activated)>Aktif</option></select></div>
<div class="full"><button>Simpan Hak Akses</button></div></form><div class="admin-account-tools">
@if(!$a->activated)<div class="actions admin-invite-tools"><form method="POST" action="/admin/admins/{{ $a->id }}/invite" onsubmit="return confirm('Buat undangan baru dan batalkan undangan sebelumnya?')">@csrf<button type="submit" class="secondary">Buat Undangan Baru</button></form><form method="POST" action="/admin/admins/{{ $a->id }}/cancel" onsubmit="return confirm('Batalkan undangan ini?')">@csrf<button type="submit" class="secondary admin-cancel">Batalkan Undangan</button></form></div>@endif
@if((int)session('azzura_admin_id')!==(int)$a->id && !($a->role==='superadmin' && $a->enabled && $adminRows->filter(fn($row)=>$row->role==='superadmin' && $row->enabled)->count()<=1))
<form method="POST" action="/admin/admins/{{ $a->id }}/delete" style="margin-top:10px" onsubmit="return confirm('Hapus admin permanen? Akun, password, dan undangan lama tidak dapat dipulihkan. Email dapat didaftarkan ulang. Data operasional dan riwayat audit tetap tersimpan.')">@csrf<button type="submit" class="danger admin-delete">Hapus Admin Permanen</button></form>
@endif
</div></div>@endforeach
<details class="admin-recovery"><summary>Akun pemulihan server (Superadmin)</summary><p>Akun lama yang dikonfigurasi di server tetap menjadi akses cadangan. Akun sendiri dan Superadmin aktif terakhir dilindungi.</p></details>
</section>
<section class="box" style="margin-top:16px"><h2>Hak Akses Role</h2><div class="table-wrap"><table><thead><tr><th>Role</th><th>Akses</th></tr></thead><tbody><tr><td>Superadmin</td><td>Seluruh fitur, termasuk pengelolaan admin.</td></tr><tr><td>Admin</td><td>Seluruh operasional, tanpa pengelolaan admin.</td></tr><tr><td>Editor Artikel</td><td>Tulis, edit, terbitkan, hapus artikel.</td></tr><tr><td>Marketing</td><td>Lihat Live Analytics; tidak mengubah tracking.</td></tr><tr><td>Keuangan</td><td>Data jamaah, checkout, pembayaran dan pencairan.</td></tr><tr><td>Pengelola Affiliate</td><td>Data Duta, magic link dan program affiliate.</td></tr></tbody></table></div></section>
<section class="box" style="margin-top:16px"><h2>Riwayat Perubahan Akses</h2><div class="table-wrap"><table><thead><tr><th>Waktu</th><th>Oleh</th><th>Akun</th><th>Perubahan</th></tr></thead><tbody>@forelse($adminAudit as $entry)<tr><td>{{ $entry->created_at }}</td><td>{{ $entry->actor??($entry->actor_id?'Admin #'.$entry->actor_id.' (dihapus)':'Admin cadangan') }}</td><td>{{ $entry->target??('Admin #'.$entry->target_id.' (dihapus)') }}</td><td>{{ $entry->action }} · {{ $entry->detail }}</td></tr>@empty<tr><td colspan="4">Belum ada perubahan.</td></tr>@endforelse</tbody></table></div></section>