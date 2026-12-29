<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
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

    /* ===== T7–T10 Template Canva Baru (tidak mengubah gaya T1–T6) ===== */
    .pv-avatar-img { width: 100%; height: 100%; object-fit: cover; display: block; border-radius: inherit; }

    /* T7 Crimson Editorial */
    .pv-t-crimson-editorial { --pv-canva-accent: #8a2432; background: #faf6f2; color: #2c2626; }
    .pv-ce-table { display: table; width: 100%; height: 100%; table-layout: fixed; border-collapse: collapse; flex: 1 0 auto; }
    .pv-ce-side { display: table-cell; width: 39%; vertical-align: top; background: var(--pv-canva-accent); color: #fdf2f3; position: relative; overflow: hidden; }
    .pv-ce-diag { position: absolute; top: 0; right: -1px; width: calc(100% + 1px); height: 13em; pointer-events: none; z-index: 0; }
    .pv-ce-side-inner { position: relative; z-index: 1; padding: 2.3em 1.5em 2.5em 1.7em; }
    .pv-ce-avatar { width: 7.4em; height: 7.4em; margin: 0 auto; border-radius: 9999px; border: .34em solid #faf6f2; background: #d8c8c0; overflow: hidden; display: flex; align-items: center; justify-content: center; font-family: 'Playfair Display', Georgia, serif; font-size: 1.7em; font-weight: 700; color: var(--pv-canva-accent); }
    .pv-ce-name { margin: 1.15em 0 .25em; font-family: 'Playfair Display', Georgia, serif; font-size: 2.15em; line-height: 1.06; text-transform: uppercase; letter-spacing: .04em; color: #ffffff; }
    .pv-ce-name .pv-ce-first { display: block; font-weight: 400; }
    .pv-ce-name .pv-ce-rest { display: block; font-weight: 700; }
    .pv-ce-headline { margin: 0; font-size: .95em; color: #f8e8ea; }
    .pv-ce-side-sec { margin-top: 1.55em; }
    .pv-ce-side-h { margin: 0 0 .35em; font-family: 'Playfair Display', Georgia, serif; font-size: .98em; font-weight: 700; letter-spacing: .09em; text-transform: uppercase; color: #ffffff; }
    .pv-ce-side-bar { width: 2.2em; height: .14em; background: #f3d5d9; margin-bottom: .55em; }
    .pv-ce-contact { font-size: .78em; line-height: 1.5; color: #fdf2f3; overflow-wrap: anywhere; }
    .pv-ce-contact div + div { margin-top: .28em; }
    .pv-ce-side-list { margin: 0; padding-left: 1.1em; list-style: disc; font-size: .82em; line-height: 1.5; color: #fdf2f3; }
    .pv-ce-side-list li + li { margin-top: .2em; }
    .pv-ce-main { display: table-cell; width: 61%; vertical-align: top; background: #faf6f2; padding: 2.8em 2em 2.2em; }
    .pv-ce-main-sec + .pv-ce-main-sec { margin-top: 1.45em; }
    .pv-ce-main-h { margin: 0 0 .6em; padding-bottom: .3em; border-bottom: 1px solid #d6b4b8; font-family: 'Playfair Display', Georgia, serif; font-size: 1.12em; font-weight: 700; letter-spacing: .09em; text-transform: uppercase; color: var(--pv-canva-accent); }
    .pv-ce-p { margin: 0; font-size: .88em; line-height: 1.58; color: #362f2f; }
    .pv-ce-entry { margin-bottom: .8em; }
    .pv-ce-entry:last-child { margin-bottom: 0; }
    .pv-ce-row { display: flex; justify-content: space-between; align-items: baseline; gap: .6em; }
    .pv-ce-entry-title { font-size: .92em; font-weight: 700; color: #211c1c; }
    .pv-ce-entry-year { font-size: .78em; color: #4f4646; white-space: nowrap; }
    .pv-ce-entry-sub { margin: .12em 0 0; font-size: .84em; color: #544747; }
    .pv-ce-refs { display: table; width: 100%; table-layout: fixed; }
    .pv-ce-ref-cell { display: table-cell; width: 50%; vertical-align: top; padding-right: .6em; font-size: .76em; line-height: 1.4; color: #362f2f; }
    .pv-ce-ref-name { font-weight: 700; font-size: 1.1em; color: #211c1c; }

    /* T8 Slate Pill */
    .pv-t-slate-pill { --pv-canva-accent: #3b4754; background: #dfe3e8; padding: 1em; color: #2f3a47; }
    .pv-sp-card { flex: 1 0 auto; background: #ffffff; border-radius: 1.8em; padding: .4em; overflow: hidden; display: flex; }
    .pv-sp-table { display: table; width: 100%; height: 100%; table-layout: fixed; border-collapse: collapse; }
    .pv-sp-side-cell { display: table-cell; width: 34%; vertical-align: top; }
    .pv-sp-capsule { background: var(--pv-canva-accent); color: #f1f5f9; border-radius: 6.5em; height: 100%; min-height: 55em; padding: 1.3em 0 2.5em; overflow: hidden; }
    .pv-sp-ring { width: 8.2em; height: 8.2em; border-radius: 9999px; border: 1.5px solid #cbd5e1; padding: .35em; margin: 0 auto 1.1em; }
    .pv-sp-avatar { width: 100%; height: 100%; border-radius: 9999px; border: .28em solid #ffffff; background: #e2e8f0; overflow: hidden; display: flex; align-items: center; justify-content: center; font-size: 1.7em; font-weight: 800; color: var(--pv-canva-accent); }
    .pv-sp-ribbon { background: #ffffff; color: #2f3a47; font-size: .82em; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; text-align: center; padding: .34em .5em; margin: 1em 0 .6em; }
    .pv-sp-side-body { padding: 0 1em; font-size: .74em; line-height: 1.44; color: #e2e8f0; overflow-wrap: anywhere; }
    .pv-sp-detail { margin-bottom: .45em; }
    .pv-sp-detail strong { display: block; color: #ffffff; }
    .pv-sp-main { display: table-cell; width: 66%; vertical-align: top; padding: 2.2em 1.7em 1.8em; }
    .pv-sp-name { margin: 0; font-size: 2.35em; line-height: 1.06; font-weight: 800; text-transform: uppercase; color: #2f3a47; }
    .pv-sp-headline { margin: .2em 0 1.2em; font-size: 1.15em; font-style: italic; color: #4a5568; }
    .pv-sp-sec { margin-top: 1.1em; }
    .pv-sp-pill { display: block; width: 84%; background: var(--pv-canva-accent); color: #ffffff; border-radius: 9999px; padding: .34em .85em; margin: 0 0 .55em; font-size: .86em; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
    .pv-sp-dot { display: inline-block; width: .44em; height: .44em; border-radius: 9999px; background: #ffffff; margin-right: .55em; vertical-align: middle; }
    .pv-sp-text { margin: 0; font-size: .84em; line-height: 1.54; color: #364152; }
    .pv-sp-row { display: flex; justify-content: space-between; align-items: baseline; gap: .5em; font-size: .84em; padding: .18em 0; }
    .pv-sp-bullets { margin: 0; padding-left: 1.2em; list-style: disc; font-size: .84em; line-height: 1.48; color: #364152; }
    .pv-sp-bullets li + li { margin-top: .18em; }

    /* T9 Gold Ribbon */
    .pv-t-gold-ribbon { --pv-canva-accent: #c9ac68; --pv-gr-navy: #2f3542; background: #ffffff; color: #2d3748; position: relative; }
    .pv-gr-top { position: absolute; top: 0; right: 0; width: 58%; height: 15%; pointer-events: none; z-index: 0; }
    .pv-gr-bottom { position: absolute; bottom: 0; left: 0; width: 100%; height: 12%; pointer-events: none; z-index: 0; }
    .pv-gr-body { position: relative; z-index: 1; padding: 3.4em 3.1em 6.5em; }
    .pv-gr-head { display: table; width: 100%; margin-bottom: 1.6em; }
    .pv-gr-avatar-cell { display: table-cell; width: 7.4em; vertical-align: middle; }
    .pv-gr-avatar { width: 6.4em; height: 6.4em; border-radius: .9em; border: .28em solid var(--pv-canva-accent); background: #e5e7eb; overflow: hidden; display: flex; align-items: center; justify-content: center; font-size: 1.6em; font-weight: 800; color: var(--pv-gr-navy); }
    .pv-gr-info { display: table-cell; vertical-align: middle; padding-left: 1em; }
    .pv-gr-name { margin: 0; font-size: 2.2em; line-height: 1.1; font-weight: 800; color: #373e4c; }
    .pv-gr-headline { margin: .2em 0 .45em; font-size: 1.12em; color: #525b6b; }
    .pv-gr-contact { margin: .12em 0; font-size: .82em; color: #3f4858; overflow-wrap: anywhere; }
    .pv-gr-sec { margin-top: 1.25em; }
    .pv-gr-pill { display: inline-block; min-width: 58%; padding: .34em 1em; border-radius: .5em; background: #3c4352; color: #ffffff; font-size: 1.02em; font-weight: 700; margin: 0 0 .55em; }
    .pv-gr-bio { width: 100%; border-collapse: collapse; font-size: .86em; line-height: 1.5; }
    .pv-gr-bio td { padding: .15em 0; vertical-align: top; }
    .pv-gr-bio td:first-child { width: 34%; white-space: nowrap; }
    .pv-gr-list { margin: 0; padding-left: 1.2em; list-style: disc; font-size: .86em; line-height: 1.52; color: #2d3748; }
    .pv-gr-list li + li { margin-top: .22em; }

    /* T10 Espresso Grid */
    .pv-t-espresso-grid { --pv-canva-accent: #46372f; background: #ffffff; color: #1f1d1b; position: relative; }
    .pv-eg-top { position: absolute; top: 0; right: 0; width: 52%; height: 2em; pointer-events: none; z-index: 0; }
    .pv-eg-head { position: relative; z-index: 1; padding: 2.8em 2.7em 1.5em; display: table; width: 100%; }
    .pv-eg-avatar-cell { display: table-cell; width: 8.6em; vertical-align: middle; }
    .pv-eg-avatar { width: 7.8em; height: 8.2em; background: #e8e5e1; overflow: hidden; display: flex; align-items: center; justify-content: center; font-family: 'Montserrat', 'Plus Jakarta Sans', sans-serif; font-size: 1.85em; font-weight: 900; color: var(--pv-canva-accent); }
    .pv-eg-name-cell { display: table-cell; vertical-align: middle; padding-left: 1.3em; }
    .pv-eg-name { margin: 0; font-family: 'Montserrat', 'Plus Jakarta Sans', sans-serif; font-size: 2.45em; line-height: 1.03; font-weight: 800; text-transform: uppercase; color: #111111; }
    .pv-eg-name span { display: block; }
    .pv-eg-badge { display: inline-block; margin-top: .65em; padding: .34em .9em; background: var(--pv-canva-accent); color: #ffffff; font-family: 'Montserrat', 'Plus Jakarta Sans', sans-serif; font-size: .82em; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
    .pv-eg-rule { height: 1px; background: #c8c3be; margin: 0 2.7em; }
    .pv-eg-pad { padding: 1.25em 2.7em; }
    .pv-eg-h { margin: 0 0 .55em; font-family: 'Montserrat', 'Plus Jakarta Sans', sans-serif; font-size: 1.05em; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; color: var(--pv-canva-accent); }
    .pv-eg-p { margin: 0; font-size: .84em; line-height: 1.56; color: #2b2724; }
    .pv-eg-contact { display: table; width: 100%; table-layout: fixed; font-size: .8em; color: #2b2724; }
    .pv-eg-contact > div { display: table-cell; width: 50%; vertical-align: middle; overflow-wrap: anywhere; }
    .pv-eg-band-stone { background: #efede9; padding: 1.65em 2.7em; }
    .pv-eg-band-white { background: #ffffff; padding: 1.65em 2.7em 2.2em; flex: 1 0 auto; }
    .pv-eg-cols { display: table; width: 100%; table-layout: fixed; }
    .pv-eg-col-l { display: table-cell; width: 50%; vertical-align: top; padding-right: 1.3em; border-right: 1px solid #8a817a; }
    .pv-eg-col-r { display: table-cell; width: 50%; vertical-align: top; padding-left: 1.3em; }
    .pv-eg-item { margin-bottom: .75em; }
    .pv-eg-item:last-child { margin-bottom: 0; }
    .pv-eg-item-title { margin: 0; font-size: .88em; font-weight: 700; color: var(--pv-canva-accent); }
    .pv-eg-item-sub { margin: .1em 0; font-size: .8em; color: #2b2724; }
    .pv-eg-item-year { margin: .1em 0 0; font-size: .74em; font-weight: 700; color: #2b2724; }
    .pv-eg-skills { margin: 0; padding: 0; list-style: none; font-size: .84em; line-height: 1.75; color: #2b2724; }
    .pv-eg-dot { display: inline-block; width: .42em; height: .42em; border-radius: 9999px; background: var(--pv-canva-accent); margin-right: .55em; vertical-align: middle; }
    .pv-eg-tl { position: relative; padding-left: 1.05em; padding-bottom: .75em; border-left: 1px solid #8a817a; margin-left: .25em; }
    .pv-eg-tl:last-child { padding-bottom: 0; }
    .pv-eg-tl-dot { position: absolute; top: .2em; left: -.32em; width: .55em; height: .55em; border-radius: 9999px; background: var(--pv-canva-accent); }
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
            if (template === 'crimson-editorial') {
                html = renderCrimsonEditorial({ sections, findSec, personal, initials, summary: state.summary, extra: state.extra || {}, showPersonal, emptyRecordsHint });
            } else if (template === 'slate-pill') {
                html = renderSlatePill({ sections, findSec, personal, initials, summary: state.summary, extra: state.extra || {}, showPersonal, emptyRecordsHint });
            } else if (template === 'gold-ribbon') {
                html = renderGoldRibbon({ sections, findSec, personal, initials, summary: state.summary, extra: state.extra || {}, showPersonal, emptyRecordsHint });
            } else if (template === 'espresso-grid') {
                html = renderEspressoGrid({ sections, findSec, personal, initials, summary: state.summary, extra: state.extra || {}, showPersonal, emptyRecordsHint });
            } else if (template === 'modern' || template === 'executive') {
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
            const isCanvaTpl = ['crimson-editorial', 'slate-pill', 'gold-ribbon', 'espresso-grid'].includes(template);
            if (isCanvaTpl) {
                const useCustom = Boolean(style.customAccent) || (style.accent && style.accent !== '#4f46e5');
                if (useCustom && style.accent) {
                    sheetEl.style.setProperty('--pv-canva-accent', style.accent);
                } else {
                    sheetEl.style.removeProperty('--pv-canva-accent');
                }
            }
            sheetEl.style.setProperty('--pv-accent', style.accent || '#4f46e5');
            if (style.font) {
                sheetEl.style.setProperty('--pv-font', style.font);
            } else {
                sheetEl.style.removeProperty('--pv-font');
            }
            sheetEl.innerHTML = `<div class="pv-inner">${html}</div>`;
        }

        function pvAvatarContent(personal, initials) {
            const url = String(personal?.avatar_url || '').trim();
            if (url) {
                return `<img class="pv-avatar-img" src="${esc(url)}" alt="${esc(personal?.full_name || 'Foto')}">`;
            }
            return `<span>${esc(initials)}</span>`;
        }

        function pvSplitName(fullName) {
            const trimmed = String(fullName || '').trim();
            if (!trimmed) return { first: 'Nama Lengkap', rest: '', isEmpty: true };
            const parts = trimmed.split(/\s+/);
            return { first: parts[0], rest: parts.slice(1).join(' '), isEmpty: false };
        }

        function pvRecordSec(sections, keys) {
            return sections.find((s) => keys.includes(s.key) && s.enabled !== false && selectedItems(s).length > 0);
        }

        function pvOtherRecordSecs(sections, excludedKeys) {
            return sections.filter((s) => s.type === 'records' && !excludedKeys.includes(s.key) && s.enabled !== false && selectedItems(s).length > 0);
        }

        function renderCrimsonEditorial({ sections, findSec, personal, initials, summary, extra, showPersonal, emptyRecordsHint }) {
            const skillSec = pvRecordSec(sections, ['skills', 'skills-competencies']);
            const certSec = pvRecordSec(sections, ['certifications']);
            const workSec = pvRecordSec(sections, ['work', 'work-experience']);
            const eduSec = pvRecordSec(sections, ['education']);
            const otherSecs = pvOtherRecordSecs(sections, ['skills', 'skills-competencies', 'certifications', 'work', 'work-experience', 'education']);
            const nameParts = pvSplitName(personal.full_name);

            const contactRows = [personal.phone, personal.email, personal.location, personal.portfolio_url]
                .filter((v) => String(v || '').trim() !== '')
                .map((v) => `<div>${esc(v)}</div>`).join('');

            const langList = Array.isArray(extra.languages) && extra.languages.length > 0
                ? `<section class="pv-ce-side-sec"><h4 class="pv-ce-side-h">Language</h4><div class="pv-ce-side-bar"></div><ul class="pv-ce-side-list">${extra.languages.map((l) => `<li>${esc(l)}</li>`).join('')}</ul></section>`
                : (certSec ? `<section class="pv-ce-side-sec"><h4 class="pv-ce-side-h">Sertifikasi</h4><div class="pv-ce-side-bar"></div><ul class="pv-ce-side-list">${selectedItems(certSec).map((i) => `<li>${esc(itemTitle(i))}${i.year ? ` (${esc(i.year)})` : ''}</li>`).join('')}</ul></section>` : '');

            const skillBlock = skillSec
                ? `<section class="pv-ce-side-sec"><h4 class="pv-ce-side-h">Skills</h4><div class="pv-ce-side-bar"></div><ul class="pv-ce-side-list">${selectedItems(skillSec).map((i) => `<li>${esc(itemTitle(i))}</li>`).join('')}</ul></section>`
                : '';

            const summarySec = findSec('summary');
            const summaryHtml = summarySec && summarySec.enabled !== false && String(summary || '').trim()
                ? `<section class="pv-ce-main-sec"><h4 class="pv-ce-main-h">About Me</h4><p class="pv-ce-p">${esc(summary)}</p></section>`
                : '';

            const workHtml = workSec
                ? `<section class="pv-ce-main-sec"><h4 class="pv-ce-main-h">Work Experience</h4>${selectedItems(workSec).map((i) => `
                    <div class="pv-ce-entry">
                        <div class="pv-ce-row"><span class="pv-ce-entry-title">${esc(itemTitle(i))}</span>${i.year ? `<span class="pv-ce-entry-year">${esc(i.year)}</span>` : ''}</div>
                        ${i.organization ? `<p class="pv-ce-entry-sub">${esc(i.organization)}</p>` : ''}
                        ${(i.override_description || i.description) ? `<p class="pv-ce-p">${esc(i.override_description || i.description)}</p>` : ''}
                    </div>`).join('')}</section>`
                : '';

            const eduHtml = eduSec
                ? `<section class="pv-ce-main-sec"><h4 class="pv-ce-main-h">Education</h4>${selectedItems(eduSec).map((i) => `
                    <div class="pv-ce-entry">
                        <div class="pv-ce-row"><span class="pv-ce-entry-title">${esc(i.organization || itemTitle(i))}</span>${i.year ? `<span class="pv-ce-entry-year">${esc(i.year)}</span>` : ''}</div>
                        <p class="pv-ce-entry-sub">${esc(itemTitle(i))}</p>
                    </div>`).join('')}</section>`
                : '';

            const refsHtml = Array.isArray(extra.references) && extra.references.length > 0
                ? `<section class="pv-ce-main-sec"><h4 class="pv-ce-main-h">References</h4><div class="pv-ce-refs">${extra.references.slice(0, 2).map((r) => `
                    <div class="pv-ce-ref-cell"><div class="pv-ce-ref-name">${esc(r.name || '')}</div>${r.role ? `<div>${esc(r.role)}</div>` : ''}${r.phone ? `<div><strong>Phone:</strong> ${esc(r.phone)}</div>` : ''}${r.email ? `<div><strong>Email:</strong> ${esc(r.email)}</div>` : ''}</div>`).join('')}</div></section>`
                : otherSecs.map((s) => `<section class="pv-ce-main-sec"><h4 class="pv-ce-main-h">${esc(s.preview_title || s.label)}</h4><ul class="pv-list pv-ce-p">${selectedItems(s).map((i) => `<li>${esc(itemLabel(i, 'list'))}</li>`).join('')}</ul></section>`).join('');

            return `<div class="pv-ce-table">
                <aside class="pv-ce-side">
                    <svg class="pv-ce-diag" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><polygon points="0,0 100,0 100,100" fill="#faf6f2" /></svg>
                    <div class="pv-ce-side-inner">
                        <div class="pv-ce-avatar">${pvAvatarContent(personal, initials)}</div>
                        ${showPersonal ? `<h3 class="pv-ce-name${nameParts.isEmpty ? ' pv-empty' : ''}"><span class="pv-ce-first">${esc(nameParts.first)}</span>${nameParts.rest ? `<span class="pv-ce-rest">${esc(nameParts.rest)}</span>` : ''}</h3>${personal.headline ? `<p class="pv-ce-headline">${esc(personal.headline)}</p>` : ''}` : ''}
                        ${showPersonal && contactRows ? `<section class="pv-ce-side-sec"><h4 class="pv-ce-side-h">Contact</h4><div class="pv-ce-side-bar"></div><div class="pv-ce-contact">${contactRows}</div></section>` : ''}
                        ${skillBlock}${langList}
                    </div>
                </aside>
                <div class="pv-ce-main">${summaryHtml}${workHtml}${eduHtml}${refsHtml}${emptyRecordsHint}</div>
            </div>`;
        }

        function renderSlatePill({ sections, findSec, personal, initials, summary, extra, showPersonal, emptyRecordsHint }) {
            const eduSec = pvRecordSec(sections, ['education']);
            const workSec = pvRecordSec(sections, ['work', 'work-experience']);
            const skillSec = pvRecordSec(sections, ['skills', 'skills-competencies']);
            const certSec = pvRecordSec(sections, ['certifications']);
            const otherSecs = pvOtherRecordSecs(sections, ['education', 'work', 'work-experience', 'skills', 'skills-competencies', 'certifications']);
            const details = Array.isArray(extra.personal_details) && extra.personal_details.length > 0
                ? extra.personal_details
                : [personal.location ? { label: 'Domisili', value: personal.location } : null, personal.headline ? { label: 'Profesi', value: personal.headline } : null].filter(Boolean);
            const socials = Array.isArray(extra.social_media) && extra.social_media.length > 0
                ? extra.social_media
                : (personal.portfolio_url ? [personal.portfolio_url] : []);
            const contactLines = [personal.phone, personal.email, personal.location].filter((v) => String(v || '').trim() !== '');
            const summarySec = findSec('summary');

            const nameTrimmed = String(personal.full_name || '').trim();
            return `<div class="pv-sp-card"><div class="pv-sp-table">
                <aside class="pv-sp-side-cell"><div class="pv-sp-capsule">
                    <div class="pv-sp-ring"><div class="pv-sp-avatar">${pvAvatarContent(personal, initials)}</div></div>
                    ${showPersonal && details.length ? `<h4 class="pv-sp-ribbon">Data Diri</h4><div class="pv-sp-side-body">${details.map((d) => `<div class="pv-sp-detail"><strong>${esc(d.label)}</strong>${esc(d.value)}</div>`).join('')}</div>` : ''}
                    ${showPersonal && contactLines.length ? `<h4 class="pv-sp-ribbon">Kontak</h4><div class="pv-sp-side-body">${contactLines.map((c) => `<div class="pv-sp-detail">${esc(c)}</div>`).join('')}</div>` : ''}
                    ${socials.length ? `<h4 class="pv-sp-ribbon">Sosial Media</h4><div class="pv-sp-side-body">${socials.map((s) => `<div class="pv-sp-detail">${esc(s)}</div>`).join('')}</div>` : ''}
                    ${certSec ? `<h4 class="pv-sp-ribbon">Sertifikasi</h4><div class="pv-sp-side-body">${selectedItems(certSec).map((i) => `<div class="pv-sp-detail">• ${esc(itemTitle(i))}</div>`).join('')}</div>` : ''}
                </div></aside>
                <div class="pv-sp-main">
                    ${showPersonal ? `<h3 class="pv-sp-name${nameTrimmed ? '' : ' pv-empty'}">${esc(nameTrimmed || 'Nama Lengkap Anda')}</h3>${personal.headline ? `<p class="pv-sp-headline">${esc(personal.headline)}</p>` : ''}` : ''}
                    ${summarySec && summarySec.enabled !== false && String(summary || '').trim() ? `<section class="pv-sp-sec"><h4 class="pv-sp-pill"><span class="pv-sp-dot"></span>Tentang Saya</h4><p class="pv-sp-text">${esc(summary)}</p></section>` : ''}
                    ${eduSec ? `<section class="pv-sp-sec"><h4 class="pv-sp-pill"><span class="pv-sp-dot"></span>Pendidikan</h4>${selectedItems(eduSec).map((i) => `<div class="pv-sp-row"><span><strong>${esc(itemTitle(i))}</strong>${i.organization ? ` — ${esc(i.organization)}` : ''}</span><span>${esc(i.year || '')}</span></div>`).join('')}</section>` : ''}
                    ${workSec ? `<section class="pv-sp-sec"><h4 class="pv-sp-pill"><span class="pv-sp-dot"></span>Pengalaman Kerja</h4>${selectedItems(workSec).map((i) => `<div class="pv-ce-entry"><p class="pv-sp-text"><strong>${esc(i.organization || itemTitle(i))}</strong></p><p class="pv-sp-text" style="color:#64748b;font-size:.78em;">${esc(itemTitle(i))}${i.year ? ` · ${esc(i.year)}` : ''}</p>${(i.override_description || i.description) ? `<p class="pv-sp-text">${esc(i.override_description || i.description)}</p>` : ''}</div>`).join('')}</section>` : ''}
                    ${skillSec ? `<section class="pv-sp-sec"><h4 class="pv-sp-pill"><span class="pv-sp-dot"></span>Kemampuan</h4><ul class="pv-sp-bullets">${selectedItems(skillSec).map((i) => `<li>${esc(itemTitle(i))}</li>`).join('')}</ul></section>` : ''}
                    ${otherSecs.map((s) => `<section class="pv-sp-sec"><h4 class="pv-sp-pill"><span class="pv-sp-dot"></span>${esc(s.preview_title || s.label)}</h4><ul class="pv-sp-bullets">${selectedItems(s).map((i) => `<li>${esc(itemLabel(i, 'list'))}</li>`).join('')}</ul></section>`).join('')}
                    ${emptyRecordsHint}
                </div>
            </div></div>`;
        }

        function renderGoldRibbon({ sections, findSec, personal, initials, summary, extra, showPersonal, emptyRecordsHint }) {
            const eduSec = pvRecordSec(sections, ['education']);
            const workSec = pvRecordSec(sections, ['work', 'work-experience']);
            const skillSec = pvRecordSec(sections, ['skills', 'skills-competencies']);
            const otherSecs = pvOtherRecordSecs(sections, ['education', 'work', 'work-experience', 'skills', 'skills-competencies']);
            const bioRows = [];
            if (String(personal.full_name || '').trim()) bioRows.push({ label: 'Nama', value: personal.full_name });
            if (Array.isArray(extra.personal_details) && extra.personal_details.length > 0) {
                extra.personal_details.forEach((d) => { if (d.label && d.value) bioRows.push(d); });
            } else {
                if (personal.location) bioRows.push({ label: 'Alamat', value: personal.location });
                if (personal.email) bioRows.push({ label: 'Email', value: personal.email });
                if (personal.phone) bioRows.push({ label: 'Telepon', value: personal.phone });
            }
            const summarySec = findSec('summary');
            const nameTrimmed = String(personal.full_name || '').trim();

            return `<svg class="pv-gr-top" viewBox="0 0 420 150" preserveAspectRatio="none" aria-hidden="true"><polygon points="0,0 420,0 420,76" fill="#c9ac68" /><polygon points="150,0 420,0 420,126" fill="#2f3542" /></svg>
                <svg class="pv-gr-bottom" viewBox="0 0 794 140" preserveAspectRatio="none" aria-hidden="true"><polygon points="0,28 310,140 0,140" fill="#2f3542" /><polygon points="130,68 410,140 165,140" fill="#c9ac68" /><polygon points="270,140 794,4 794,140" fill="#2f3542" /><polygon points="365,140 794,34 794,56 445,140" fill="#c9ac68" /></svg>
                <div class="pv-gr-body">
                    ${showPersonal ? `<div class="pv-gr-head"><div class="pv-gr-avatar-cell"><div class="pv-gr-avatar">${pvAvatarContent(personal, initials)}</div></div><div class="pv-gr-info"><h3 class="pv-gr-name${nameTrimmed ? '' : ' pv-empty'}">${esc(nameTrimmed || 'Nama Lengkap Anda')}</h3>${personal.headline ? `<p class="pv-gr-headline">${esc(personal.headline)}</p>` : ''}${personal.phone ? `<p class="pv-gr-contact">${esc(personal.phone)}</p>` : ''}${personal.email ? `<p class="pv-gr-contact">${esc(personal.email)}</p>` : ''}${personal.portfolio_url ? `<p class="pv-gr-contact">${esc(personal.portfolio_url)}</p>` : ''}</div></div>` : ''}
                    ${(bioRows.length || (summarySec && summarySec.enabled !== false && String(summary || '').trim())) ? `<section class="pv-gr-sec"><h4 class="pv-gr-pill">Data Pribadi</h4>${bioRows.length ? `<table class="pv-gr-bio">${bioRows.map((r) => `<tr><td>• ${esc(r.label)}</td><td>: ${esc(r.value)}</td></tr>`).join('')}</table>` : ''}${(summarySec && summarySec.enabled !== false && String(summary || '').trim()) ? `<p class="pv-sp-text" style="margin-top:.55em;">${esc(summary)}</p>` : ''}</section>` : ''}
                    ${eduSec ? `<section class="pv-gr-sec"><h4 class="pv-gr-pill">Pendidikan</h4><ul class="pv-gr-list">${selectedItems(eduSec).map((i) => `<li>${esc(itemLabel(i, 'list'))}</li>`).join('')}</ul></section>` : ''}
                    ${workSec ? `<section class="pv-gr-sec"><h4 class="pv-gr-pill">Pengalaman</h4><ul class="pv-gr-list">${selectedItems(workSec).map((i) => `<li>${esc(itemLabel(i, 'list'))}</li>`).join('')}</ul></section>` : ''}
                    ${skillSec ? `<section class="pv-gr-sec"><h4 class="pv-gr-pill">Keterampilan</h4><ul class="pv-gr-list">${selectedItems(skillSec).map((i) => `<li>${esc(itemTitle(i))}</li>`).join('')}</ul></section>` : ''}
                    ${otherSecs.map((s) => `<section class="pv-gr-sec"><h4 class="pv-gr-pill">${esc(s.preview_title || s.label)}</h4><ul class="pv-gr-list">${selectedItems(s).map((i) => `<li>${esc(itemLabel(i, 'list'))}</li>`).join('')}</ul></section>`).join('')}
                    ${emptyRecordsHint}
                </div>`;
        }

        function renderEspressoGrid({ sections, findSec, personal, initials, summary, showPersonal, emptyRecordsHint }) {
            const eduSec = pvRecordSec(sections, ['education']);
            const skillSec = pvRecordSec(sections, ['skills', 'skills-competencies']);
            const workSec = pvRecordSec(sections, ['work', 'work-experience']);
            const certSec = pvRecordSec(sections, ['certifications']);
            const otherSecs = pvOtherRecordSecs(sections, ['education', 'skills', 'skills-competencies', 'work', 'work-experience', 'certifications']);
            const nameParts = pvSplitName(personal.full_name);
            const summarySec = findSec('summary');
            const leftContact = personal.location || personal.phone || '';
            const rightContact = personal.email || personal.portfolio_url || '';

            return `<svg class="pv-eg-top" viewBox="0 0 380 40" preserveAspectRatio="none" aria-hidden="true"><polygon points="0,0 380,0 380,40 14,40" fill="#46372f" /></svg>
                ${showPersonal ? `<div class="pv-eg-head"><div class="pv-eg-avatar-cell"><div class="pv-eg-avatar">${pvAvatarContent(personal, initials)}</div></div><div class="pv-eg-name-cell"><h3 class="pv-eg-name${nameParts.isEmpty ? ' pv-empty' : ''}"><span>${esc(nameParts.first)}</span>${nameParts.rest ? `<span>${esc(nameParts.rest)}</span>` : ''}</h3>${personal.headline ? `<span class="pv-eg-badge">${esc(personal.headline)}</span>` : ''}</div></div><div class="pv-eg-rule"></div>` : ''}
                ${summarySec && summarySec.enabled !== false && String(summary || '').trim() ? `<section class="pv-eg-pad"><h4 class="pv-eg-h">Profil Pribadi</h4><p class="pv-eg-p">${esc(summary)}</p></section><div class="pv-eg-rule"></div>` : ''}
                ${showPersonal && (leftContact || rightContact) ? `<section style="padding: .95em 2.7em;"><div class="pv-eg-contact"><div>${leftContact ? `<span class="pv-eg-dot"></span>${esc(leftContact)}` : ''}</div><div>${rightContact ? `<span class="pv-eg-dot"></span>${esc(rightContact)}` : ''}</div></div></section>` : ''}
                ${(eduSec || skillSec) ? `<section class="pv-eg-band-stone"><div class="pv-eg-cols">
                    <div class="pv-eg-col-l">${eduSec ? `<h4 class="pv-eg-h">Pendidikan</h4>${selectedItems(eduSec).map((i) => `<div class="pv-eg-item"><p class="pv-eg-item-title">${esc(i.organization || itemTitle(i))}</p><p class="pv-eg-item-sub">${esc(itemTitle(i))}</p>${i.year ? `<p class="pv-eg-item-year">${esc(i.year)}</p>` : ''}</div>`).join('')}` : ''}</div>
                    <div class="pv-eg-col-r">${skillSec ? `<h4 class="pv-eg-h">Keahlian</h4><ul class="pv-eg-skills">${selectedItems(skillSec).map((i) => `<li><span class="pv-eg-dot"></span>${esc(itemTitle(i))}</li>`).join('')}</ul>` : ''}</div>
                </div></section>` : ''}
                <section class="pv-eg-band-white"><div class="pv-eg-cols">
                    <div class="pv-eg-col-l">${workSec ? `<h4 class="pv-eg-h">Pengalaman</h4>${selectedItems(workSec).map((i) => `<div class="pv-eg-tl"><span class="pv-eg-tl-dot"></span><p class="pv-eg-item-title">${esc(itemTitle(i))}</p>${i.organization ? `<p class="pv-eg-item-sub">${esc(i.organization)}</p>` : ''}${i.year ? `<p class="pv-eg-item-year">${esc(i.year)}</p>` : ''}</div>`).join('')}` : ''}</div>
                    <div class="pv-eg-col-r">${certSec ? `<h4 class="pv-eg-h">Sertifikasi</h4>${selectedItems(certSec).map((i) => `<div class="pv-eg-item"><div class="pv-ce-row"><span class="pv-eg-item-title">${esc(itemTitle(i))}</span>${i.year ? `<span class="pv-eg-item-year">${esc(i.year)}</span>` : ''}</div>${(i.override_description || i.description) ? `<p class="pv-eg-item-sub">${esc(i.override_description || i.description)}</p>` : ''}</div>`).join('')}` : ''}${otherSecs.map((s) => `<div style="margin-top:.8em;"><h4 class="pv-eg-h">${esc(s.preview_title || s.label)}</h4><p class="pv-eg-p">${selectedItems(s).map((i) => esc(itemTitle(i))).join(' · ')}</p></div>`).join('')}</div>
                </div>${emptyRecordsHint}</section>`;
        }

        return { renderInto };
    })();
</script>
