# Graph Report - sistem-kontrol-perumahan  (2026-08-03)

## Corpus Check
- 224 files · ~977,446 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 936 nodes · 1574 edges · 101 communities (94 shown, 7 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 23 edges (avg confidence: 0.8)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `754161e7`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- KasKeluar
- LogGudangController.php
- ziggy.js
- User
- Illuminate\Http\Request
- devDependencies
- composer.json
- DeleteUserForm.jsx
- Material
- Illuminate\Foundation\Http\FormRequest
- AkunReferensi
- scripts
- MatrixProgress
- ProgressUnit
- Unit
- LogKeluarHarian
- LogMasukGudang
- AuthenticatedLayout
- static
- ActivityLog
- LogGudangController
- Material/Index.jsx
- LogGudang/Index.jsx
- AuthenticatedLayout.jsx
- HPP/Index.jsx
- UserRole/Index.jsx
- Illuminate\Database\Eloquent\Model
- NeracaService
- AkunReferensi/Index.jsx
- Illuminate\Database\Eloquent\Factories\HasFactory
- compilerOptions
- Progress/Index.jsx
- README.md
- KasMasuk.jsx
- PHPUnit\Framework\TestCase
- AGENTS.md
- Dashboard/Index.jsx
- Copilot instructions
- Dropdown.jsx
- UserMenuOverride
- 2026_07_13_044847_make_tukang_nullable_on_units_table.php
- EditProfileModal.jsx
- KasFlow.jsx
- Illuminate\Foundation\Configuration\Middleware

## God Nodes (most connected - your core abstractions)
1. `User` - 63 edges
2. `Controller` - 43 edges
3. `AkunReferensi` - 37 edges
4. `Material` - 35 edges
5. `LogKeluarHarian` - 31 edges
6. `Unit` - 30 edges
7. `LogMasukGudang` - 27 edges
8. `TestCase` - 24 edges
9. `MatrixProgress` - 22 edges
10. `KasKeluar` - 21 edges

## Surprising Connections (you probably didn't know these)
- `AkunReferensiController` --inherits--> `Controller`  [EXTRACTED]
  sistem_kontrol_perumahan/app/Http/Controllers/AkunReferensiController.php → sistem_kontrol_perumahan/app/Http/Controllers/Controller.php
- `DashboardController` --inherits--> `Controller`  [EXTRACTED]
  sistem_kontrol_perumahan/app/Http/Controllers/DashboardController.php → sistem_kontrol_perumahan/app/Http/Controllers/Controller.php
- `FinanceController` --inherits--> `Controller`  [EXTRACTED]
  sistem_kontrol_perumahan/app/Http/Controllers/FinanceController.php → sistem_kontrol_perumahan/app/Http/Controllers/Controller.php
- `HppController` --inherits--> `Controller`  [EXTRACTED]
  sistem_kontrol_perumahan/app/Http/Controllers/HppController.php → sistem_kontrol_perumahan/app/Http/Controllers/Controller.php
- `KartuMaterialUnitController` --inherits--> `Controller`  [EXTRACTED]
  sistem_kontrol_perumahan/app/Http/Controllers/KartuMaterialController.php → sistem_kontrol_perumahan/app/Http/Controllers/Controller.php

## Import Cycles
- None detected.

## Communities (101 total, 7 thin omitted)

### Community 0 - "KasKeluar"
Cohesion: 0.07
Nodes (12): Illuminate\Http\UploadedFile, FinanceController, HppController, KasKeluarController, KasMasukController, SpjController, StoreKasMasukRequest, KasKeluar (+4 more)

### Community 1 - "LogGudangController.php"
Cohesion: 0.16
Nodes (3): Illuminate\Validation\Validator, StoreLogKeluarRequest, UpdateLogKeluarRequest

### Community 4 - "User"
Cohesion: 0.06
Nodes (18): Illuminate\Database\Eloquent\Relations\HasMany, Illuminate\Foundation\Auth\User, Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, Illuminate\Notifications\Notifiable, User, AkunReferensiTest, AuthenticationTest (+10 more)

### Community 5 - "Illuminate\Http\Request"
Cohesion: 0.08
Nodes (23): Closure, Illuminate\Foundation\Auth\Access\AuthorizesRequests, Illuminate\Foundation\Auth\EmailVerificationRequest, Illuminate\Foundation\Bus\DispatchesJobs, Illuminate\Foundation\Validation\ValidatesRequests, Illuminate\Http\RedirectResponse, Illuminate\Http\Request, Illuminate\Routing\Controller (+15 more)

### Community 6 - "devDependencies"
Cohesion: 0.04
Nodes (44): autoprefixer, concurrently, @headlessui/react, @heroicons/react, Illuminate\Support\ServiceProvider, @inertiajs/react, laravel-vite-plugin, lucide-react (+36 more)

### Community 7 - "composer.json"
Cohesion: 0.04
Nodes (48): framework, laravel, pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4 (+40 more)

### Community 8 - "DeleteUserForm.jsx"
Cohesion: 0.12
Nodes (12): DangerButton(), InputError(), InputLabel(), Modal(), PrimaryButton(), UpdatePasswordModal(), UpdateProfileModal(), SecondaryButton() (+4 more)

### Community 9 - "Material"
Cohesion: 0.09
Nodes (14): Illuminate\Database\Seeder, Material, BalancedLogGudangSeeder, DatabaseSeeder, LogGudangSeeder, MaterialSeeder, MatrixProgressSeeder, RolePermissionSeeder (+6 more)

### Community 10 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.07
Nodes (8): Illuminate\Foundation\Http\FormRequest, MaterialController, Request, LoginRequest, ProfileUpdateRequest, StoreKasKeluarRequest, StoreMaterialRequest, UpdateMaterialRequest

### Community 11 - "AkunReferensi"
Cohesion: 0.11
Nodes (5): AkunReferensiController, StoreAkunReferensiRequest, AkunReferensi, AkunReferensiHistory, AkunReferensiSeeder

### Community 12 - "scripts"
Cohesion: 0.08
Nodes (26): Composer\\Config::disableProcessTimeout, composer install, Illuminate\\Foundation\\ComposerScripts::postAutoloadDump, Illuminate\\Foundation\\ComposerScripts::prePackageUninstall, npm install --ignore-scripts, npm run build, npx concurrently -c \"#93c5fd,#c4b5fd,#fb7185,#fdba74\" \"php artisan serve\" \"php artisan queue:listen --tries=1 --timeout=0\" \"php artisan pail --timeout=0\" \"npm run dev\" --names=server,queue,logs,vite --kill-others, @php artisan config:clear --ansi @no_additional_args (+18 more)

### Community 13 - "MatrixProgress"
Cohesion: 0.14
Nodes (4): StandarProgressController, StoreMatrixDetailRequest, StoreMatrixProgressRequest, MatrixProgress

### Community 14 - "ProgressUnit"
Cohesion: 0.14
Nodes (6): App\Traits\LogsActivity, ProgressController, StoreProgressUnitRequest, ProgressUnit, MaterialConsumptionService, ProgressUnitSeeder

### Community 15 - "Unit"
Cohesion: 0.15
Nodes (3): UnitController, StoreUnitRequest, Unit

### Community 16 - "LogKeluarHarian"
Cohesion: 0.16
Nodes (4): DashboardController, KartuMaterialUnitController, KartuMaterialUnitController, LogKeluarHarian

### Community 17 - "LogMasukGudang"
Cohesion: 0.19
Nodes (3): Illuminate\Support\Collection, LogMasukGudang, StokGudangService

### Community 18 - "AuthenticatedLayout"
Cohesion: 0.14
Nodes (8): AuthenticatedLayout(), formatRupiah(), KasKeluar(), formatRupiah(), Neraca(), PAGE_SIZE_OPTIONS, formatRange(), StandarProgressIndex()

### Community 19 - "static"
Cohesion: 0.21
Nodes (4): Illuminate\Database\Eloquent\Factories\Factory, LogGudangHistory, UserFactory, static

### Community 20 - "ActivityLog"
Cohesion: 0.19
Nodes (5): Inertia\Middleware, NotificationController, HandleInertiaRequests, ActivityLog, logActivity()

### Community 22 - "Material/Index.jsx"
Cohesion: 0.22
Nodes (10): AlertDialog(), formatRupiah(), highlightMatch(), MaterialIndex(), PAGE_SIZE_OPTIONS, TABLE_COLUMNS, formatDateString(), highlightText() (+2 more)

### Community 23 - "LogGudang/Index.jsx"
Cohesion: 0.20
Nodes (7): MaterialSelect(), SearchBar(), SectionHeader(), TableCard(), formatRupiah(), LogGudangIndex(), SATUAN_OPTIONS

### Community 24 - "AuthenticatedLayout.jsx"
Cohesion: 0.23
Nodes (7): ConfirmDialog(), ICONS, RoleBadge(), STYLES, Sidebar(), NotificationDropdown(), timeAgo()

### Community 25 - "HPP/Index.jsx"
Cohesion: 0.50
Nodes (3): Index(), PAGE_SIZE_OPTIONS, rupiah()

### Community 26 - "UserRole/Index.jsx"
Cohesion: 0.25
Nodes (6): ALL_MENUS, buildInitialState(), MenuOverrideModal(), UserFormModal(), Index(), initials()

### Community 27 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.31
Nodes (3): Illuminate\Database\Eloquent\Model, Illuminate\Database\Eloquent\SoftDeletes, MasterAkun

### Community 28 - "NeracaService"
Cohesion: 0.24
Nodes (3): NeracaController, JournalEntry, NeracaService

### Community 29 - "AkunReferensi/Index.jsx"
Cohesion: 0.24
Nodes (6): AkunModal(), JenisBadge(), KATEGORI_OPTIONS, TIPE_NERACA_LABELS, TIPE_NERACA_MASUK, TIPE_NERACA_OPTIONS

### Community 31 - "compilerOptions"
Cohesion: 0.22
Nodes (8): node_modules, public, ./vendor/tightenco/ziggy, compilerOptions, baseUrl, paths, exclude, ziggy-js

### Community 32 - "Progress/Index.jsx"
Cohesion: 0.28
Nodes (5): computeUnitStatus(), getOverallStatus(), ProgressIndex(), STATUS_COLOR, STATUS_PRIORITY

### Community 33 - "README.md"
Cohesion: 0.25
Nodes (7): About Laravel, Agentic Development, Code of Conduct, Contributing, Learning Laravel, License, Security Vulnerabilities

### Community 34 - "KasMasuk.jsx"
Cohesion: 0.36
Nodes (6): formatRibuan(), formatRupiah(), KasMasuk(), parseRibuan(), TIPE_NERACA_LABELS, TIPE_NERACA_STYLES

### Community 35 - "PHPUnit\Framework\TestCase"
Cohesion: 0.38
Nodes (3): PHPUnit\Framework\TestCase, ExampleTest, UnitModelTest

### Community 36 - "AGENTS.md"
Cohesion: 0.29
Nodes (5): Catatan untuk AI lain, Konvensi kerja yang disarankan, Perintah umum, Ringkasan project, Struktur penting

### Community 37 - "Dashboard/Index.jsx"
Cohesion: 0.38
Nodes (4): formatRupiah(), KeuanganContent(), OperasionalContent(), progressBarColor()

### Community 38 - "Copilot instructions"
Cohesion: 0.33
Nodes (5): Copilot instructions, Konteks domain, Pedoman saat bekerja, Prioritas, Validasi yang disarankan

### Community 41 - "2026_07_13_044847_make_tukang_nullable_on_units_table.php"
Cohesion: 0.80
Nodes (4): createVMonitoringProgressSql(), createVStokGudangSql(), down(), up()

### Community 43 - "KasFlow.jsx"
Cohesion: 0.83
Nodes (3): formatRupiah(), formatTanggal(), KasFlow()

## Knowledge Gaps
- **111 isolated node(s):** `$schema`, `name`, `type`, `description`, `laravel` (+106 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **7 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `User` connect `User` to `Illuminate\Http\Request`, `Material`, `Illuminate\Foundation\Http\FormRequest`, `ProgressUnit`, `static`, `Illuminate\Database\Eloquent\Factories\HasFactory`?**
  _High betweenness centrality (0.060) - this node is a cross-community bridge._
- **Why does `Controller` connect `Illuminate\Http\Request` to `KasKeluar`, `Illuminate\Foundation\Http\FormRequest`, `AkunReferensi`, `MatrixProgress`, `ProgressUnit`, `Unit`, `LogKeluarHarian`, `ActivityLog`, `LogGudangController`, `NeracaService`?**
  _High betweenness centrality (0.035) - this node is a cross-community bridge._
- **Why does `Material` connect `Material` to `KasKeluar`, `LogGudangController.php`, `User`, `Illuminate\Foundation\Http\FormRequest`, `MatrixProgress`, `LogKeluarHarian`, `LogMasukGudang`, `LogGudangController`, `Illuminate\Database\Eloquent\Model`?**
  _High betweenness centrality (0.029) - this node is a cross-community bridge._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _111 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `KasKeluar` be split into smaller, more focused modules?**
  _Cohesion score 0.06565656565656566 - nodes in this community are weakly interconnected._
- **Should `User` be split into smaller, more focused modules?**
  _Cohesion score 0.05874125874125874 - nodes in this community are weakly interconnected._
- **Should `Illuminate\Http\Request` be split into smaller, more focused modules?**
  _Cohesion score 0.07667900581702802 - nodes in this community are weakly interconnected._