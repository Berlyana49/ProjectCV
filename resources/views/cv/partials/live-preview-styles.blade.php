<style>
    /* ===== Live Preview A4 / Letter (skala proporsional berbasis container query width) ===== */
    .pv-wrap { container-type: inline-size; }
    .pv-sheet {
        --pv-accent: #4f46e5;
        --pv-pad-y: 2.5em;
        --pv-pad-x: 2.9em;
        --pv-font: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        position: relative;
        display: flex;
        flex-direction: column;
        width: 100%;
        aspect-ratio: 210 / 297;
        overflow: hidden;
        background: #ffffff;
        color: #1f2937;
        font-size: 1.62cqw;
        line-height: 1.45;
        font-family: var(--pv-font);
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    }
    .pv-sheet.pv-size-letter { aspect-ratio: 215.9 / 279.4; }
    .pv-sheet.pv-margin-compact { --pv-pad-y: 1.8em; --pv-pad-x: 2.1em; }
    .pv-sheet.pv-margin-relaxed { --pv-pad-y: 3.1em; --pv-pad-x: 3.5em; }
    .pv-inner { flex: 1 0 auto; display: flex; flex-direction: column; }
    .pv-body { padding: var(--pv-pad-y) var(--pv-pad-x); }
    .pv-name { font-size: 2em; line-height: 1.15; font-weight: 700; color: #0f172a; }
    .pv-headline { margin-top: .25em; font-size: 1.05em; font-weight: 600; }
    .pv-contact { margin-top: .35em; font-size: .92em; color: #64748b; overflow-wrap: anywhere; }
    .pv-sec { margin-top: 1.25em; }
    .pv-sec:first-child { margin-top: 0; }
    .pv-h { margin-bottom: .45em; font-size: .96em; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: #0f172a; }
    .pv-p { font-size: 1em; }
    .pv-list { list-style: disc; padding-left: 1.2em; }
    .pv-list li + li { margin-top: .25em; }
    .pv-empty { color: #94a3b8; font-style: italic; }
    .pv-name.pv-empty { color: #94a3b8 !important; font-style: italic; }
    .pv-avatar { display: flex; align-items: center; justify-content: center; width: 4.8em; height: 4.8em; margin: 0 auto; border-radius: 9999px; font-size: 1.35em; font-weight: 700; }
    .pv-grid { flex: 1 0 auto; display: grid; }
    .pv-side { padding: var(--pv-pad-y) 1.7em; }
    .pv-side .pv-name { margin-top: .8em; font-size: 1.42em; }
    .pv-side .pv-h { font-size: .88em; }
    .pv-side .pv-sec { margin-top: 1.4em; }
    .pv-side .pv-list, .pv-side .pv-p { font-size: .9em; }
    .pv-main { padding: var(--pv-pad-y) 2.3em; }

    /* T1 ATS Friendly */
    .pv-t-ats-friendly .pv-head { padding-bottom: 1em; margin-bottom: 1.25em; border-bottom: 2px solid #0f172a; }
    .pv-t-ats-friendly .pv-name { text-transform: uppercase; }
    .pv-t-ats-friendly .pv-headline { color: #1e293b; font-weight: 500; }
    .pv-t-ats-friendly .pv-h { padding-bottom: .3em; border-bottom: 1px solid #d4d4d8; }

    /* T2 Corporate */
    .pv-t-corporate .pv-head { background: #0f172a; color: #ffffff; padding: 2.3em var(--pv-pad-x) 1.9em; border-bottom: .3em solid var(--pv-accent); }
    .pv-t-corporate .pv-name { color: #ffffff; text-transform: uppercase; }
    .pv-t-corporate .pv-headline { color: #93c5fd; text-transform: uppercase; letter-spacing: .04em; font-size: .92em; }
    .pv-t-corporate .pv-contact { color: #cbd5e1; }
    .pv-t-corporate .pv-h { color: var(--pv-accent); }
    .pv-t-corporate .pv-sec { padding-bottom: .95em; border-bottom: 1px solid #e2e8f0; }
    .pv-t-corporate .pv-sec:last-child { border-bottom: 0; }

    /* T3 Modern */
    .pv-t-modern .pv-grid { grid-template-columns: 34% 1fr; }
    .pv-t-modern .pv-side { background: #0f172a; color: #e2e8f0; }
    .pv-t-modern .pv-side .pv-name { color: #ffffff; }
    .pv-t-modern .pv-side .pv-headline { color: #94a3b8; font-weight: 400; font-size: .92em; }
    .pv-t-modern .pv-side .pv-h { color: #93c5fd; }
    .pv-t-modern .pv-side .pv-contact { color: #e2e8f0; }
    .pv-t-modern .pv-avatar { background: var(--pv-accent); color: #ffffff; }
    .pv-t-modern .pv-main .pv-h { color: var(--pv-accent); }

    /* T4 Academic */
    .pv-t-academic { --pv-font: Georgia, Cambria, 'Times New Roman', serif; border-top: .45em solid #0f172a; }
    .pv-t-academic .pv-head { padding-bottom: 1em; margin-bottom: 1.25em; border-bottom: 1px solid #cbd5e1; }
    .pv-t-academic .pv-headline { color: var(--pv-accent); }
    .pv-t-academic .pv-h { padding-bottom: .25em; border-bottom: 1px solid #e2e8f0; }

    /* T5 Executive */
    .pv-t-executive .pv-grid { grid-template-columns: 30% 1fr; }
    .pv-t-executive .pv-side { background: #0f172a; color: #e2e8f0; }
    .pv-t-executive .pv-side .pv-h { color: #93c5fd; }
    .pv-t-executive .pv-side .pv-contact { color: #e2e8f0; margin-top: 0; }
    .pv-t-executive .pv-avatar { background: #ffffff; color: #0f172a; }
    .pv-t-executive .pv-main .pv-head { padding-bottom: 1em; margin-bottom: 1.25em; border-bottom: 1px solid #cbd5e1; }
    .pv-t-executive .pv-main .pv-headline { color: var(--pv-accent); text-transform: uppercase; letter-spacing: .04em; font-size: .92em; }

    /* T6 Minimalist */
    .pv-t-minimalist { border-top: .32em solid #475569; }
    .pv-t-minimalist .pv-head { padding-bottom: 1.15em; margin-bottom: 1.4em; border-bottom: 1px solid #e2e8f0; }
    .pv-t-minimalist .pv-name { font-weight: 600; }
    .pv-t-minimalist .pv-headline { color: #64748b; font-weight: 400; }
    .pv-t-minimalist .pv-h { color: #475569; font-weight: 600; letter-spacing: .09em; font-size: .88em; }
    .pv-t-minimalist .pv-sec + .pv-sec { padding-top: 1.1em; border-top: 1px solid #f1f5f9; }
</style>

<script>
    window.CvPreviewRenderer = (function () {
        const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;',
        }[c]));

        function selectedItems(sec) {
            return (sec?.items || []).filter((i) => i.selected);
        }

        function itemTitle(item) {
            return item.override_title || item.title;
        }

        function itemLabel(item, display) {
            if (display === 'inline') return itemTitle(item);
            const head = item.organization ? `${itemTitle(item)} — ${item.organization}` : itemTitle(item);
            const meta = [item.role, item.year].filter(Boolean).join(', ');
            return meta ? `${head} (${meta})` : head;
        }

        function sectionBlock(sec, summaryText) {
            if (!sec || !sec.enabled) return '';
            let content;
            if (sec.type === 'text') {
                content = String(summaryText || '').trim()
                    ? `<p class="pv-p">${esc(summaryText)}</p>`
                    : `<p class="pv-p pv-empty">Belum ada ringkasan.</p>`;
            } else {
                const items = selectedItems(sec);
                if (items.length === 0) {
                    return '';
                } else if (sec.display === 'inline') {
                    content = `<p class="pv-p">${items.map((i) => esc(itemLabel(i, 'inline'))).join(' · ')}</p>`;
                } else {
                    content = `<ul class="pv-list">${items.map((i) => `<li>${esc(itemLabel(i, 'list'))}</li>`).join('')}</ul>`;
                }
            }
            return `<section class="pv-sec"><h4 class="pv-h">${esc(sec.preview_title || sec.label)}</h4>${content}</section>`;
        }

        function renderInto(sheetEl, state) {
            if (!sheetEl || !state) return;

            const sections = state.sections || [];
            const findSec = (key) => sections.find((s) => s.key === key);
            const personal = state.personal || {};
            const style = state.style || {};
            const template = state.template || 'ats-friendly';
            const showPersonal = findSec('personal')?.enabled !== false;

            const contactParts = [personal.email, personal.phone, personal.location, personal.portfolio_url]
                .filter((v) => String(v || '').trim() !== '');
            const contactLine = showPersonal && contactParts.length
                ? `<p class="pv-contact">${contactParts.map(esc).join(' · ')}</p>`
                : '';

            const fromName = String(personal.full_name || '')
                .replace(/^(Ir|Dr|Prof)\.?\s+/i, '')
                .split(/[\s,]+/)
                .filter((w) => /^[A-Za-z]/.test(w))
                .slice(0, 2)
                .map((w) => w[0].toUpperCase())
                .join('');
            const initials = fromName || personal.initials || 'CV';

            const fullNameTrimmed = String(personal.full_name || '').trim();
            const nameHtml = `<h3 class="pv-name${fullNameTrimmed ? '' : ' pv-empty'}">${esc(fullNameTrimmed || 'Nama Lengkap Anda')}</h3>`;
            const headlineHtml = personal.headline ? `<p class="pv-headline">${esc(personal.headline)}</p>` : '';
            const order = sections.map((s) => s.key).filter((k) => k !== 'personal');
            const anyRecordSelected = sections.some((s) => s.type === 'records' && s.enabled !== false && selectedItems(s).length > 0);
            const emptyRecordsHint = !anyRecordSelected
                ? '<p class="pv-p pv-empty" style="margin-top: 1.25em;">Belum ada item portofolio dipilih. Centang riwayat dari Master Portfolio pada Langkah 3.</p>'
                : '';

            let html;
            if (template === 'modern' || template === 'executive') {
                const sideKeys = order.filter((k) => k === 'skills' || k === 'skills-competencies' || k === 'certifications');
                const mainKeys = order.filter((k) => k !== 'skills' && k !== 'skills-competencies' && k !== 'certifications');
                const sideBlocks = sideKeys.map((k) => sectionBlock(findSec(k), state.summary)).join('');
                const mainBlocks = mainKeys.map((k) => sectionBlock(findSec(k), state.summary)).join('');
                const contactSide = contactLine
                    ? `<section class="pv-sec"><h4 class="pv-h">${template === 'executive' ? 'Kontak Eksekutif' : 'Kontak'}</h4>${contactLine}</section>`
                    : '';

                if (template === 'modern') {
                    html = `<div class="pv-grid">
                        <aside class="pv-side"><div class="pv-avatar">${esc(initials)}</div>${showPersonal ? nameHtml + headlineHtml : ''}${contactSide}${sideBlocks}</aside>
                        <div class="pv-main">${mainBlocks}${emptyRecordsHint}</div></div>`;
                } else {
                    html = `<div class="pv-grid">
                        <aside class="pv-side"><div class="pv-avatar">${esc(initials)}</div>${contactSide}${sideBlocks}</aside>
                        <div class="pv-main">${showPersonal ? `<header class="pv-head">${nameHtml}${headlineHtml}</header>` : ''}${mainBlocks}${emptyRecordsHint}</div></div>`;
                }
            } else {
                const blocks = order.map((k) => sectionBlock(findSec(k), state.summary)).join('');
                const header = showPersonal ? `<header class="pv-head">${nameHtml}${headlineHtml}${contactLine}</header>` : '';
                html = template === 'corporate'
                    ? `${header}<div class="pv-body">${blocks}${emptyRecordsHint}</div>`
                    : `<div class="pv-body">${header}${blocks}${emptyRecordsHint}</div>`;
            }

            const paperSize = style.paperSize === 'letter' ? 'letter' : 'a4';
            const margin = style.margin || 'normal';
            sheetEl.className = `pv-sheet pv-t-${template} pv-size-${paperSize} pv-margin-${margin}`;
            sheetEl.style.setProperty('--pv-accent', style.accent || '#4f46e5');
            if (style.font) {
                sheetEl.style.setProperty('--pv-font', style.font);
            } else {
                sheetEl.style.removeProperty('--pv-font');
            }
            sheetEl.innerHTML = `<div class="pv-inner">${html}</div>`;
        }

        return { renderInto };
    })();
</script>
