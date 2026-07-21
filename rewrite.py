import re
with open('resources/views/alumni/index.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# 1. Update CSS
content = re.sub(r'\.mobile-card-list \{[\s\S]*?padding-bottom: 80px;\s*\}', 
                 '.card-list-container { display: flex; flex-direction: column; gap: 12px; overflow-y: auto; padding-bottom: 80px; flex: 1; }', content)

content = re.sub(r'/\* hide desktop table, show mobile cards \*/\s*\.table-outer \{ display: none; \}\s*\.mobile-card-list \{ display: flex; \}', '', content)

# 2. Update HTML
html_pattern = r'<!-- ===== DESKTOP/TABLET TABLE ===== -->[\s\S]*?<!-- - MOBILE CARD LIST - -->[\s\S]*?<div class="mobile-card-list" id="mobileCards">[\s\S]*?@endforelse'

new_html = '''<!-- ===== UNIVERSAL CARD LIST ===== -->
            <div class="card-list-container" id="mobileCards">
                @forelse( as  => )
                <div class="alumni-card" id="card-{{ ->id }}" style="animation-delay: {{  * 50 }}ms; position:relative;">
                    <div class="card-avatar" style="background: {{ avatarColor(->nama) }}; overflow: hidden; padding: 0;">
                        @if(->foto_profil)
                        <img src="{{ asset('storage/' . ->foto_profil) }}"
                        alt="{{ ->nama }}"
                        style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                        {{ strtoupper(substr(->nama, 0, 1)) }}
                        @endif
                    </div>
                    <div class="card-info">
                        <div class="card-name">{{ ->nama }}</div>
                        <div class="card-meta" style="color: #03105B; font-weight: 600;">NISN: {{ ->nisn ?? '-' }} &bull; Angkatan: {{ ->angkatan ?? '-' }}</div>
                        <div class="card-meta">Lahir: {{ ->tempat_lahir ?? '-' }}, {{ ->tanggal_lahir ? date('d M Y', strtotime(->tanggal_lahir)) : '-' }}</div>
                        <div class="card-gender">{{ ->jenis_kelamin ?? '-' }}</div>
                    </div>
                    <button class="card-kebab" onclick="toggleKebab('kebab-{{ ->id }}', event)">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <div class="kebab-menu" id="kebab-{{ ->id }}">
                        <button onclick="openAlumniModal('view', {{ ->id }})" class="kebab-item">
                            <i class="bi bi-eye-fill" style="color:#3CE683;"></i> Lihat
                        </button>
                        @if(Auth::user()->isAdmin())
                        <button onclick="openAlumniModal('edit', {{ ->id }})" class="kebab-item">
                            <i class="bi bi-pencil-fill" style="color:#E6B03C;"></i> Edit
                        </button>
                        <button class="kebab-item del"
                                onclick="openDeleteModal({{ ->id }}, '{{ addslashes(->nama) }}')">
                            <i class="bi bi-trash3-fill"></i> Hapus
                        </button>
                        @endif
                    </div>
                </div>
                @empty
                <div style="text-align:center; padding:40px; color:#888;">
                    <i class="bi bi-inbox" style="font-size:32px; display:block; margin-bottom:8px;"></i>
                    Tidak ada data alumni ditemukan.
                </div>
                @endforelse'''

content = re.sub(html_pattern, new_html, content)

# 3. Update JS
# Replace applyResults to only update mobileList
js_apply_results_pattern = r'function applyResults\(data, q\) \{[\s\S]*?\}'
new_apply_results = '''function applyResults(data, q) {
            if (!mobileList) return;

            if (data.length === 0) {
                mobileList.innerHTML = <div class="ls-no-result" style="text-align:center;padding:40px;color:#888;">
                    <i class="bi bi-search" style="font-size:32px;display:block;margin-bottom:8px;"></i>
                    Tidak ada alumni ditemukan untuk "<strong></strong>".
                </div>;
                return;
            }

            mobileList.innerHTML = data.map((a, i) => buildCard(a, i, q)).join('');
        }'''
content = re.sub(js_apply_results_pattern, new_apply_results, content)

# Also remove tbody references
content = content.replace('const origTbody  = tbody ? tbody.innerHTML : \'\';', '')
content = content.replace('if (tbody)      tbody.innerHTML      = origTbody;', '')

# Update buildCard function
js_build_card_pattern = r'function buildCard\(a, idx, q\) \{[\s\S]*?return <div class="alumni-card"[\s\S]*?</div>;\n        \}'
new_build_card = '''function buildCard(a, idx, q) {
            const avatarInner = a.foto_profil
                ? <img src="/storage/" alt=""
                        style="width:100%;height:100%;object-fit:cover;">
                : (a.nama ? a.nama.charAt(0).toUpperCase() : '?');
            const color = avatarColorJs(a.nama ?? '');

            const adminItems = IS_ADMIN ? 
                <button onclick="openAlumniModal('edit',)" class="kebab-item">
                    <i class="bi bi-pencil-fill" style="color:#E6B03C;"></i> Edit
                </button>
                <button class="kebab-item del"
                        onclick="openDeleteModal(,'')">
                    <i class="bi bi-trash3-fill"></i> Hapus
                </button> : '';

            const tanggalLahir = a.tanggal_lahir ? new Date(a.tanggal_lahir).toLocaleDateString('id-ID', {day:'2-digit', month:'short', year:'numeric'}) : '-';

            return <div class="alumni-card" id="card-"
                         style="animation-delay:ms;position:relative;">
                <div class="card-avatar" style="background:;overflow:hidden;padding:0;">
                    
                </div>
                <div class="card-info">
                    <div class="card-name"></div>
                    <div class="card-meta" style="color: #03105B; font-weight: 600;">NISN:  &bull; Angkatan: </div>
                    <div class="card-meta">Lahir: , </div>
                    <div class="card-gender"></div>
                </div>
                <button class="card-kebab" onclick="toggleKebab('ls-kebab-',event)">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>
                <div class="kebab-menu" id="ls-kebab-">
                    <button onclick="openAlumniModal('view',)" class="kebab-item">
                        <i class="bi bi-eye-fill" style="color:#3CE683;"></i> Lihat
                    </button>
                    
                </div>
            </div>;
        }'''
content = re.sub(js_build_card_pattern, new_build_card, content)

with open('resources/views/alumni/index.blade.php', 'w', encoding='utf-8') as f:
    f.write(content)
print('Done!')
