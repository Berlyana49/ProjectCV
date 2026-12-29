<script>
    window.__CV_AUTH_USER_ID__ = {{ \Illuminate\Support\Js::from(auth()->id()) }};
    window.CvStorage = (function () {
        const OWNER_ID = window.__CV_AUTH_USER_ID__ != null ? String(window.__CV_AUTH_USER_ID__) : null;
        const LIST_KEY = 'cv_builder_saved_list';
        const ACTIVE_DRAFT_KEY = 'cv_builder_active_draft';
        const HIDDEN_DUMMY_KEY = 'cv_builder_hidden_dummies';
        const DUMMY_OVERRIDES_KEY = 'cv_builder_dummy_overrides';

        const TEMPLATE_LABELS = {
            'ats-friendly': 'ATS Friendly',
            corporate: 'Corporate',
            modern: 'Modern',
            academic: 'Academic',
            executive: 'Executive',
            minimalist: 'Minimalist',
            'crimson-editorial': 'Crimson Editorial',
            'slate-pill': 'Slate Pill',
            'gold-ribbon': 'Gold Ribbon',
            'espresso-grid': 'Espresso Grid',
        };

        const MONTHS_ID = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        function clone(value) {
            try {
                return JSON.parse(JSON.stringify(value));
            } catch (e) {
                return value;
            }
        }

        function generateId(prefix = 'cv') {
            return `${prefix}_${Date.now()}_${Math.random().toString(36).slice(2, 8)}`;
        }

        function slugify(text) {
            const cleaned = String(text || '')
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
            return cleaned || 'draft-cv';
        }

        function templateLabel(slug) {
            return TEMPLATE_LABELS[slug] || 'Corporate';
        }

        function formatDateTime(iso) {
            if (!iso) return '-';
            const date = new Date(iso);
            if (Number.isNaN(date.getTime())) return String(iso);
            const day = String(date.getDate()).padStart(2, '0');
            const month = MONTHS_ID[date.getMonth()] || '';
            const year = date.getFullYear();
            const hh = String(date.getHours()).padStart(2, '0');
            const mm = String(date.getMinutes()).padStart(2, '0');
            return `${day} ${month} ${year}, ${hh}:${mm}`;
        }

        function parseVersion(version) {
            const match = String(version || '').match(/^v?(\d+)\.(\d+)$/i);
            if (!match) return { major: 0, minor: 1 };
            return { major: parseInt(match[1], 10), minor: parseInt(match[2], 10) };
        }

        function bumpMinorVersion(version) {
            const parsed = parseVersion(version);
            return `v${parsed.major}.${parsed.minor + 1}`;
        }

        function nextPublishVersion(version, hasPublishedBefore) {
            const parsed = parseVersion(version);
            if (!hasPublishedBefore && parsed.major < 1) {
                return 'v1.0';
            }
            if (parsed.major < 1) {
                return 'v1.0';
            }
            return `v${parsed.major}.${parsed.minor + 1}`;
        }

        function sanitizeSections(sections) {
            return (Array.isArray(sections) ? sections : []).map((sec) => {
                const items = (Array.isArray(sec?.items) ? sec.items : []).map((item) => ({
                    id: item.id,
                    portofolio_item_id: item.portofolio_item_id ?? null,
                    title: item.title ?? '',
                    organization: item.organization ?? null,
                    year: item.year ?? '',
                    role: item.role ?? null,
                    description: item.description ?? '',
                    tag: item.tag ?? '',
                    tags: Array.isArray(item.tags) ? item.tags : (item.tag ? [item.tag] : []),
                    selected: Boolean(item.selected),
                    override_title: item.override_title ?? null,
                    override_description: item.override_description ?? null,
                    featured: Boolean(item.featured),
                    sort_year: Number(item.sort_year || 0),
                }));

                return {
                    key: sec.key,
                    master_slug: sec.master_slug ?? null,
                    master_url: sec.master_url ?? null,
                    label: sec.label ?? '',
                    preview_title: sec.preview_title ?? sec.label ?? '',
                    type: sec.type ?? 'records',
                    display: sec.display ?? 'list',
                    enabled: sec.enabled !== false,
                    helper: sec.helper ?? '',
                    items,
                };
            });
        }

        function buildDraftPayload(state) {
            const meta = state?.meta || {};
            const style = state?.style || {};
            const personal = state?.personal || {};

            return clone({
                step: Number(state?.step || 1),
                template: state?.template || 'ats-friendly',
                active_section: state?.active_section || 'work',
                meta: {
                    id: meta.id ?? null,
                    title: String(meta.title ?? ''),
                    purpose: String(meta.purpose ?? ''),
                    language: meta.language || 'Indonesia',
                    publicSlug: String(meta.publicSlug ?? ''),
                    slugManual: Boolean(meta.slugManual),
                    version: meta.version || 'v0.1',
                    status: meta.status || 'Draft',
                    statusLabel: meta.statusLabel || meta.status || 'Draft',
                    isNew: Boolean(meta.isNew),
                },
                style: {
                    accent: style.accent || '#4f46e5',
                    customAccent: Boolean(style.customAccent),
                    font: style.font || '',
                    margin: style.margin || 'normal',
                    paperSize: style.paperSize === 'letter' ? 'letter' : 'a4',
                },
                personal: {
                    full_name: String(personal.full_name ?? ''),
                    initials: String(personal.initials ?? ''),
                    avatar_url: String(personal.avatar_url ?? ''),
                    headline: String(personal.headline ?? ''),
                    email: String(personal.email ?? ''),
                    phone: String(personal.phone ?? ''),
                    location: String(personal.location ?? ''),
                    portfolio_url: String(personal.portfolio_url ?? ''),
                },
                summary: String(state?.summary ?? ''),
                sections: sanitizeSections(state?.sections),
            });
        }

        function comparablePayload(data) {
            if (!data || typeof data !== 'object') return '';
            const meta = data.meta || {};
            const style = data.style || {};
            const personal = data.personal || {};
            const sections = sanitizeSections(data.sections);

            return JSON.stringify({
                template: data.template || 'ats-friendly',
                meta: {
                    title: String(meta.title ?? '').trim(),
                    purpose: String(meta.purpose ?? '').trim(),
                    language: meta.language || 'Indonesia',
                    publicSlug: String(meta.publicSlug ?? '').trim(),
                },
                style: {
                    accent: style.accent || '#4f46e5',
                    font: style.font || '',
                    margin: style.margin || 'normal',
                    paperSize: style.paperSize === 'letter' ? 'letter' : 'a4',
                },
                personal: {
                    full_name: String(personal.full_name ?? '').trim(),
                    headline: String(personal.headline ?? '').trim(),
                    email: String(personal.email ?? '').trim(),
                    phone: String(personal.phone ?? '').trim(),
                    location: String(personal.location ?? '').trim(),
                    portfolio_url: String(personal.portfolio_url ?? '').trim(),
                },
                summary: String(data.summary ?? '').trim(),
                sections,
            });
        }

        function normalizeStatus(status) {
            const raw = String(status || 'Draft').toLowerCase();
            if (raw === 'published') return 'Published';
            if (raw === 'archived' || raw === 'arsip') return 'Archived';
            return 'Draft';
        }

        function hasUnpublishedChanges(item) {
            if (!item) return false;
            if (normalizeStatus(item.status) !== 'Published') return false;
            if (!item.published_data) return false;
            return comparablePayload(item.draft_data) !== comparablePayload(item.published_data);
        }

        function hasMeaningfulContent(state) {
            if (!state) return false;
            const meta = state.meta || {};
            const personal = state.personal || {};
            if (String(meta.title || '').trim() !== '') return true;
            if (String(meta.purpose || '').trim() !== '') return true;
            if (String(state.summary || '').trim() !== '') return true;
            const personalKeys = ['full_name', 'headline', 'email', 'phone', 'location', 'portfolio_url'];
            if (personalKeys.some((k) => String(personal[k] || '').trim() !== '')) return true;
            return (state.sections || []).some((sec) =>
                (sec.items || []).some((item) => item.selected || item.override_title || item.override_description)
            );
        }

        function readJson(key, fallback) {
            try {
                const raw = localStorage.getItem(key);
                if (!raw) return fallback;
                const parsed = JSON.parse(raw);
                return parsed ?? fallback;
            } catch (e) {
                return fallback;
            }
        }

        function writeJson(key, value) {
            try {
                localStorage.setItem(key, JSON.stringify(value));
                return true;
            } catch (e) {
                return false;
            }
        }

        function readRawList() {
            const raw = readJson(LIST_KEY, []);
            if (!Array.isArray(raw)) return [];
            return raw.filter((item) => item && typeof item === 'object' && item.id);
        }

        function isOwnedByCurrentUser(item) {
            if (OWNER_ID === null) return true;
            if (item.owner_id == null) return false;
            return String(item.owner_id) === OWNER_ID;
        }

        function readList() {
            return readRawList()
                .filter(isOwnedByCurrentUser)
                .map((item) => ({
                    ...item,
                    id: String(item.id),
                    owner_id: item.owner_id != null ? String(item.owner_id) : OWNER_ID,
                    status: normalizeStatus(item.status),
                    version: item.version || 'v0.1',
                    snapshots: Array.isArray(item.snapshots) ? item.snapshots : [],
                    published_data: item.published_data ?? null,
                    published_at: item.published_at ?? null,
                }));
        }

        function writeList(list) {
            const normalizedCurrent = (Array.isArray(list) ? list : []).map((item) => ({
                ...item,
                owner_id: OWNER_ID ?? (item.owner_id != null ? String(item.owner_id) : null),
            }));
            if (OWNER_ID === null) {
                return writeJson(LIST_KEY, normalizedCurrent);
            }
            const otherUsersItems = readRawList().filter((item) => !isOwnedByCurrentUser(item));
            return writeJson(LIST_KEY, [...normalizedCurrent, ...otherUsersItems]);
        }

        function findById(id) {
            if (!id) return null;
            const target = String(id);
            return readList().find((item) => String(item.id) === target) || null;
        }

        function removeById(id) {
            const target = String(id);
            const list = readList().filter((item) => String(item.id) !== target);
            writeList(list);
            return list;
        }

        function readHiddenDummies() {
            const raw = readJson(HIDDEN_DUMMY_KEY, []);
            return Array.isArray(raw) ? raw.map(String) : [];
        }

        function hideDummy(dummyId) {
            const target = String(dummyId);
            const hidden = readHiddenDummies();
            if (!hidden.includes(target)) {
                hidden.push(target);
                writeJson(HIDDEN_DUMMY_KEY, hidden);
            }
        }

        function readDummyOverrides() {
            const raw = readJson(DUMMY_OVERRIDES_KEY, {});
            return raw && typeof raw === 'object' && !Array.isArray(raw) ? raw : {};
        }

        function writeDummyOverride(dummyId, patch) {
            const target = String(dummyId);
            const overrides = readDummyOverrides();
            overrides[target] = { ...(overrides[target] || {}), ...patch };
            writeJson(DUMMY_OVERRIDES_KEY, overrides);
        }

        function ensureUniqueSlug(baseSlug, list, excludeId = null) {
            const base = slugify(baseSlug);
            const used = new Set(
                list
                    .filter((item) => !excludeId || String(item.id) !== String(excludeId))
                    .map((item) => String(item.slug || '').toLowerCase())
            );
            if (!used.has(base)) return base;
            let idx = 2;
            while (used.has(`${base}-${idx}`)) {
                idx++;
            }
            return `${base}-${idx}`;
        }

        function upsertFromBuilder(state, options = {}) {
            const mode = options.mode || 'autosave';
            const note = options.note || '';
            const list = readList();

            if (!state.meta) state.meta = {};
            if (!state.meta.id) {
                state.meta.id = generateId('cv');
            }

            const itemId = String(state.meta.id);
            const existingIndex = list.findIndex((item) => String(item.id) === itemId);
            const existing = existingIndex !== -1 ? list[existingIndex] : null;

            if (mode === 'autosave' && !existing && !hasMeaningfulContent(state)) {
                return null;
            }

            const nowIso = new Date().toISOString();
            const title = String(state.meta.title || '').trim() || existing?.title || 'CV Tanpa Judul';
            const headline = String(state.personal?.headline || '').trim()
                || String(state.meta.purpose || '').trim()
                || existing?.headline
                || 'Draft CV';
            const template = state.template || existing?.template || 'ats-friendly';
            const slug = slugify(state.meta.publicSlug || title || existing?.slug);

            let status = existing ? normalizeStatus(existing.status) : 'Draft';
            let version = existing?.version || state.meta.version || 'v0.1';
            let publishedAt = existing?.published_at ?? null;
            let publishedData = existing?.published_data ? clone(existing.published_data) : null;
            let snapshots = Array.isArray(existing?.snapshots) ? clone(existing.snapshots) : [];

            const draftData = buildDraftPayload(state);
            draftData.meta.id = itemId;
            draftData.meta.title = title === 'CV Tanpa Judul' && !String(state.meta.title || '').trim() ? '' : String(state.meta.title || title);
            draftData.meta.publicSlug = String(state.meta.publicSlug || slug);
            draftData.template = template;

            if (mode === 'snapshot') {
                version = bumpMinorVersion(version);
                draftData.meta.version = version;
                draftData.meta.status = status;
                draftData.meta.statusLabel = status;
                snapshots.unshift({
                    snapshot_id: generateId('snap'),
                    version,
                    note: note || `Snapshot manual (${title})`,
                    created_at: nowIso,
                    data: clone(draftData),
                });
            } else if (mode === 'publish') {
                status = 'Published';
                version = nextPublishVersion(version, Boolean(publishedAt));
                publishedAt = nowIso;
                draftData.meta.version = version;
                draftData.meta.status = 'Published';
                draftData.meta.statusLabel = 'Published';
                draftData.meta.isNew = false;
                publishedData = clone(draftData);
            } else {
                draftData.meta.version = version;
                draftData.meta.status = status;
                draftData.meta.statusLabel = status;
            }

            const record = {
                id: itemId,
                title,
                headline,
                template,
                slug,
                status,
                version,
                updated_at: nowIso,
                published_at: publishedAt,
                draft_data: draftData,
                published_data: publishedData,
                snapshots,
            };

            if (existingIndex !== -1) {
                list.splice(existingIndex, 1);
            }
            list.unshift(record);
            writeList(list);
            return record;
        }

        function duplicateItem(sourceItem) {
            const list = readList();
            const newId = generateId('cv');
            const newTitle = `${String(sourceItem.title || 'CV').trim()} (Copy)`;
            const baseSlug = `${slugify(sourceItem.slug || sourceItem.title)}-copy`;
            const newSlug = ensureUniqueSlug(baseSlug, list);
            const nowIso = new Date().toISOString();

            const clonedDraft = sourceItem.draft_data
                ? clone(sourceItem.draft_data)
                : {
                    step: 1,
                    template: sourceItem.template || 'corporate',
                    active_section: 'work',
                    meta: {},
                    style: { accent: '#4f46e5', font: '', margin: 'normal', paperSize: 'a4' },
                    personal: { full_name: '', initials: '', headline: sourceItem.headline || '', email: '', phone: '', location: '', portfolio_url: '' },
                    summary: '',
                    sections: [],
                };

            clonedDraft.meta = {
                ...(clonedDraft.meta || {}),
                id: newId,
                title: newTitle,
                publicSlug: newSlug,
                slugManual: true,
                status: 'Draft',
                statusLabel: 'Draft',
                version: 'v0.1',
                isNew: false,
            };

            const copy = {
                id: newId,
                title: newTitle,
                headline: sourceItem.headline || clonedDraft.personal?.headline || 'Draft CV',
                template: sourceItem.template || clonedDraft.template || 'corporate',
                slug: newSlug,
                status: 'Draft',
                version: 'v0.1',
                updated_at: nowIso,
                published_at: null,
                draft_data: clonedDraft,
                published_data: null,
                snapshots: [],
            };

            list.unshift(copy);
            writeList(list);
            return copy;
        }

        function renameItem(id, newTitle) {
            const trimmed = String(newTitle || '').trim();
            if (!trimmed) return null;
            const list = readList();
            const item = list.find((entry) => String(entry.id) === String(id));
            if (!item) return null;

            item.title = trimmed;
            item.updated_at = new Date().toISOString();
            if (item.draft_data && typeof item.draft_data === 'object') {
                item.draft_data.meta = { ...(item.draft_data.meta || {}), title: trimmed };
            }
            writeList(list);
            return item;
        }

        function publishItem(id) {
            const list = readList();
            const item = list.find((entry) => String(entry.id) === String(id));
            if (!item) return null;

            const nowIso = new Date().toISOString();
            item.status = 'Published';
            item.version = nextPublishVersion(item.version, Boolean(item.published_at));
            item.published_at = nowIso;
            item.updated_at = nowIso;
            if (item.draft_data && typeof item.draft_data === 'object') {
                item.draft_data.meta = {
                    ...(item.draft_data.meta || {}),
                    status: 'Published',
                    statusLabel: 'Published',
                    version: item.version,
                    isNew: false,
                };
            }
            item.published_data = clone(item.draft_data);
            writeList(list);
            return item;
        }

        function unpublishItem(id) {
            const list = readList();
            const item = list.find((entry) => String(entry.id) === String(id));
            if (!item) return null;

            item.status = 'Draft';
            item.updated_at = new Date().toISOString();
            if (item.draft_data && typeof item.draft_data === 'object') {
                item.draft_data.meta = {
                    ...(item.draft_data.meta || {}),
                    status: 'Draft',
                    statusLabel: 'Draft',
                };
            }
            writeList(list);
            return item;
        }

        function restoreSnapshot(id, snapshotId) {
            const list = readList();
            const item = list.find((entry) => String(entry.id) === String(id));
            if (!item) return null;
            const snap = (item.snapshots || []).find((entry) => String(entry.snapshot_id) === String(snapshotId));
            if (!snap || !snap.data) return null;

            const restored = clone(snap.data);
            restored.meta = {
                ...(restored.meta || {}),
                id: item.id,
                status: item.status,
                statusLabel: item.status,
                version: item.version,
                isNew: false,
            };

            item.draft_data = restored;
            item.title = String(restored.meta?.title || '').trim() || item.title;
            item.headline = String(restored.personal?.headline || '').trim() || String(restored.meta?.purpose || '').trim() || item.headline;
            item.template = restored.template || item.template;
            item.slug = slugify(restored.meta?.publicSlug || item.slug || item.title);
            item.updated_at = new Date().toISOString();
            writeList(list);
            return { item, snapshot: snap };
        }

        function archiveItem(id) {
            const list = readList();
            const item = list.find((entry) => String(entry.id) === String(id));
            if (!item) return null;

            item.status = 'Archived';
            item.updated_at = new Date().toISOString();
            if (item.draft_data && typeof item.draft_data === 'object') {
                item.draft_data.meta = {
                    ...(item.draft_data.meta || {}),
                    status: 'Archived',
                    statusLabel: 'Arsip',
                };
            }
            writeList(list);
            return item;
        }

        function restoreArchivedItem(id) {
            const list = readList();
            const item = list.find((entry) => String(entry.id) === String(id));
            if (!item) return null;

            item.status = 'Draft';
            item.updated_at = new Date().toISOString();
            if (item.draft_data && typeof item.draft_data === 'object') {
                item.draft_data.meta = {
                    ...(item.draft_data.meta || {}),
                    status: 'Draft',
                    statusLabel: 'Draft',
                };
            }
            writeList(list);
            return item;
        }

        function setActiveDraft(draftData) {
            if (!draftData) return false;
            return writeJson(ACTIVE_DRAFT_KEY, clone(draftData));
        }

        function clearActiveDraft() {
            try {
                localStorage.removeItem(ACTIVE_DRAFT_KEY);
            } catch (e) {
                // Abaikan jika localStorage dibatasi
            }
        }

        return {
            LIST_KEY,
            ACTIVE_DRAFT_KEY,
            HIDDEN_DUMMY_KEY,
            DUMMY_OVERRIDES_KEY,
            clone,
            generateId,
            slugify,
            templateLabel,
            formatDateTime,
            bumpMinorVersion,
            nextPublishVersion,
            normalizeStatus,
            buildDraftPayload,
            comparablePayload,
            hasUnpublishedChanges,
            hasMeaningfulContent,
            readList,
            writeList,
            findById,
            removeById,
            readHiddenDummies,
            hideDummy,
            readDummyOverrides,
            writeDummyOverride,
            upsertFromBuilder,
            duplicateItem,
            renameItem,
            publishItem,
            unpublishItem,
            restoreSnapshot,
            archiveItem,
            restoreArchivedItem,
            setActiveDraft,
            clearActiveDraft,
        };
    })();
</script>
